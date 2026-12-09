SET NAMES utf8mb4;
USE biblioapp;
DELIMITER $$

CREATE FUNCTION fn_dias_atraso(p_fecha DATE) RETURNS INT
NOT DETERMINISTIC NO SQL
BEGIN
    IF p_fecha IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='La fecha de vencimiento es obligatoria';
    END IF;
    RETURN GREATEST(DATEDIFF(CURDATE(),p_fecha),0);
END$$

CREATE PROCEDURE sp_registrar_prestamo(IN p_lector INT, IN p_admin INT, IN p_items JSON)
BEGIN
    DECLARE v_prestamo INT;
    DECLARE v_i INT DEFAULT 0;
    DECLARE v_ejemplar INT;
    DECLARE v_fecha DATE;
    DECLARE v_bloqueo INT;
    DECLARE v_n INT;
    DECLARE v_ocupado INT;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_items IS NULL OR JSON_TYPE(p_items)<>'ARRAY' OR JSON_LENGTH(p_items)=0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Selecciona al menos un ejemplar';
    END IF;

    IF NOT EXISTS(SELECT 1 FROM Admins a JOIN Usuarios u USING(id_usuario) WHERE a.id_admin=p_admin AND u.activo=1 AND u.id_rol=1) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Se requiere un administrador activo';
    END IF;

    START TRANSACTION;
    INSERT INTO Prestamos(id_lector,id_admin) VALUES(p_lector,p_admin);
    SET v_prestamo=LAST_INSERT_ID();
    SET v_n=JSON_LENGTH(p_items);

    WHILE v_i<v_n DO
        SET v_ejemplar=CAST(JSON_UNQUOTE(JSON_EXTRACT(p_items,CONCAT('$[',v_i,'].id_ejemplar'))) AS UNSIGNED);
        SET v_fecha=STR_TO_DATE(JSON_UNQUOTE(JSON_EXTRACT(p_items,CONCAT('$[',v_i,'].fecha_vencimiento'))),'%Y-%m-%d');
        SET v_bloqueo=NULL;
        SELECT id_ejemplar INTO v_bloqueo FROM Ejemplares WHERE id_ejemplar=v_ejemplar FOR UPDATE;
        IF v_bloqueo IS NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El ejemplar seleccionado no existe';
        END IF;
        -- Lectura bloqueante del estado actual, incluso si otra solicitud esperó por el ejemplar.
        SET v_ocupado=NULL;
        SELECT id_detalle INTO v_ocupado FROM Detalle_Prestamo WHERE id_ejemplar=v_ejemplar AND fecha_devolucion IS NULL LIMIT 1 FOR UPDATE;
        IF v_ocupado IS NOT NULL THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El ejemplar ya tiene un préstamo pendiente';
        END IF;
        INSERT INTO Detalle_Prestamo(id_prestamo,id_ejemplar,fecha_vencimiento) VALUES(v_prestamo,v_ejemplar,v_fecha);
        SET v_i=v_i+1;
    END WHILE;

    COMMIT;
END$$

CREATE PROCEDURE sp_registrar_devolucion(IN p_detalle INT, IN p_admin INT, IN p_observaciones TEXT, IN p_estado VARCHAR(20))
BEGIN
    DECLARE v_ejemplar INT;
    DECLARE v_devuelto DATETIME;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    IF p_estado IS NULL OR p_estado NOT IN('habilitado','mantenimiento','baja') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='La condición final del ejemplar no es válida';
    END IF;

    IF NOT EXISTS(SELECT 1 FROM Admins a JOIN Usuarios u USING(id_usuario) WHERE a.id_admin=p_admin AND u.activo=1 AND u.id_rol=1) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Se requiere un administrador activo';
    END IF;

    START TRANSACTION;
    SELECT id_ejemplar,fecha_devolucion INTO v_ejemplar,v_devuelto FROM Detalle_Prestamo WHERE id_detalle=p_detalle FOR UPDATE;
    IF v_ejemplar IS NULL OR v_devuelto IS NOT NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El ejemplar ya fue devuelto o no tiene préstamo activo';
    END IF;
    UPDATE Detalle_Prestamo SET fecha_devolucion=NOW(),id_admin_devolucion=p_admin,observaciones=p_observaciones WHERE id_detalle=p_detalle;
    UPDATE Ejemplares SET estado=p_estado WHERE id_ejemplar=v_ejemplar;
    COMMIT;
END$$

DELIMITER ;