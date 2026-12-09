SET NAMES utf8mb4;
USE biblioapp;
SET @actor=1; SET @fallos=0;
DELIMITER $$
DROP PROCEDURE IF EXISTS prueba$$
CREATE PROCEDURE prueba(IN p_nombre VARCHAR(160), IN p_sql TEXT, IN p_rechaza BOOLEAN)
BEGIN
 DECLARE v_error BOOLEAN DEFAULT FALSE; DECLARE v_estado CHAR(5); DECLARE v_msg TEXT DEFAULT '';
 BEGIN
 DECLARE CONTINUE HANDLER FOR SQLEXCEPTION BEGIN GET DIAGNOSTICS CONDITION 1 v_estado=RETURNED_SQLSTATE,v_msg=MESSAGE_TEXT; SET v_error=TRUE; END;
 SET @sentencia=p_sql; PREPARE test_stmt FROM @sentencia; EXECUTE test_stmt; DEALLOCATE PREPARE test_stmt;
 END;
 IF v_error<>p_rechaza OR (p_rechaza AND COALESCE(v_estado,'')<>'45000') THEN SET @fallos=@fallos+1; END IF;
 SELECT p_nombre AS caso,IF(v_error=p_rechaza AND (NOT p_rechaza OR v_estado='45000'),'OK','FALLO') AS resultado,v_estado AS sqlstate_observado,v_msg AS mensaje;
END$$
DELIMITER ;
-- Se espera aceptación: Funcion acepta atraso.
CALL prueba('Funcion acepta atraso', 'SELECT fn_dias_atraso(DATE_SUB(CURDATE(),INTERVAL 5 DAY))', 0);
-- Se espera rechazo con SIGNAL: Funcion rechaza NULL.
CALL prueba('Funcion rechaza NULL', 'SELECT fn_dias_atraso(NULL)', 1);
-- Se espera rechazo con SIGNAL: Lector inactivo rechazado.
CALL prueba('Lector inactivo rechazado', 'CALL sp_registrar_prestamo(2,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',4,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY))))', 1);
-- Se espera rechazo con SIGNAL: Disponibilidad rechaza ocupado.
CALL prueba('Disponibilidad rechaza ocupado', 'CALL sp_registrar_prestamo(1,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',1,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY))))', 1);
-- Se espera rechazo con SIGNAL: Disponibilidad rechaza mantenimiento.
CALL prueba('Disponibilidad rechaza mantenimiento', 'CALL sp_registrar_prestamo(1,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',16,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY))))', 1);
-- Se espera rechazo con SIGNAL: Disponibilidad rechaza libro inactivo.
CALL prueba('Disponibilidad rechaza libro inactivo', 'CALL sp_registrar_prestamo(1,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',18,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY))))', 1);
-- Se espera rechazo con SIGNAL: Fecha vencimiento rechazada.
CALL prueba('Fecha vencimiento rechazada', 'CALL sp_registrar_prestamo(1,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',4,''fecha_vencimiento'',DATE_SUB(CURDATE(),INTERVAL 1 DAY))))', 1);
SET @cabeceras=(SELECT COUNT(*) FROM Prestamos); SET @detalles=(SELECT COUNT(*) FROM Detalle_Prestamo);
-- Se espera rechazo con SIGNAL: Transaccion rechaza todo el conjunto.
CALL prueba('Transaccion rechaza todo el conjunto', 'CALL sp_registrar_prestamo(1,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',2,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY)),JSON_OBJECT(''id_ejemplar'',1,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY))))', 1);
SET @fallos=@fallos+IF(@cabeceras=(SELECT COUNT(*) FROM Prestamos) AND @detalles=(SELECT COUNT(*) FROM Detalle_Prestamo),0,1);
-- Se espera aceptación: Prestamo multiple aceptado y triggers lector,disponibilidad,fecha aceptan.
CALL prueba('Prestamo multiple aceptado y triggers lector,disponibilidad,fecha aceptan', 'CALL sp_registrar_prestamo(1,1,JSON_ARRAY(JSON_OBJECT(''id_ejemplar'',2,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY)),JSON_OBJECT(''id_ejemplar'',4,''fecha_vencimiento'',DATE_ADD(CURDATE(),INTERVAL 7 DAY))))', 0);
SET @detalle=(SELECT MAX(id_detalle) FROM Detalle_Prestamo WHERE id_ejemplar=2 AND fecha_devolucion IS NULL);
-- Se espera rechazo con SIGNAL: Devolucion rechaza condicion invalida.
CALL prueba('Devolucion rechaza condicion invalida', 'CALL sp_registrar_devolucion(@detalle,1,''Prueba'',''invalida'')', 1);
DELIMITER $$
CREATE TRIGGER test_fallo_condicion BEFORE UPDATE ON Ejemplares FOR EACH ROW BEGIN IF @simular_fallo=1 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fallo simulado en segundo paso'; END IF; END$$
DELIMITER ;
SET @simular_fallo=1;
-- Se espera rechazo con SIGNAL: Devolucion atomica rechaza fallo del segundo paso.
CALL prueba('Devolucion atomica rechaza fallo del segundo paso', 'CALL sp_registrar_devolucion(@detalle,1,''Prueba'',''mantenimiento'')', 1);
SET @fallos=@fallos+IF((SELECT fecha_devolucion IS NULL FROM Detalle_Prestamo WHERE id_detalle=@detalle) AND (SELECT estado='habilitado' FROM Ejemplares WHERE id_ejemplar=2),0,1);
SET @simular_fallo=0; DROP TRIGGER test_fallo_condicion;
-- Se espera aceptación: Devolucion aceptada y condicion guardada.
CALL prueba('Devolucion aceptada y condicion guardada', 'CALL sp_registrar_devolucion(@detalle,1,''Prueba'',''mantenimiento'')', 0);
SET @fallos=@fallos+IF((SELECT estado='mantenimiento' FROM Ejemplares WHERE id_ejemplar=2),0,1);
-- Se espera rechazo con SIGNAL: Devolucion duplicada rechazada.
CALL prueba('Devolucion duplicada rechazada', 'CALL sp_registrar_devolucion(@detalle,1,''Prueba'',''habilitado'')', 1);
-- Se espera rechazo con SIGNAL: Desactivar libro ocupado rechazado.
CALL prueba('Desactivar libro ocupado rechazado', 'UPDATE Libros SET activo=0 WHERE id_libro=1', 1);
-- Se espera aceptación: Desactivar libro libre aceptado.
CALL prueba('Desactivar libro libre aceptado', 'UPDATE Libros SET activo=0 WHERE id_libro=5', 0);
-- Se espera rechazo con SIGNAL: Reasignar con historial rechazado.
CALL prueba('Reasignar con historial rechazado', 'UPDATE Ejemplares SET id_libro=2 WHERE id_ejemplar=1', 1);
-- Se espera aceptación: Reasignar sin historial aceptado.
CALL prueba('Reasignar sin historial aceptado', 'UPDATE Ejemplares SET id_libro=2 WHERE id_ejemplar=8', 0);
SET @actor=1;
-- Se espera aceptación: Auditoria acepta actor y registra cambio.
CALL prueba('Auditoria acepta actor y registra cambio', 'UPDATE Usuarios SET nombre=''Alumno auditado'' WHERE id_usuario=2', 0);
SET @fallos=@fallos+IF((SELECT usuario_bd LIKE CONCAT(USER(),' / app:1') FROM Bitacora_Usuarios ORDER BY id_bitacora DESC LIMIT 1),0,1);
SET @actor=999999;
-- Se espera rechazo con SIGNAL: Auditoria rechaza actor inexistente.
CALL prueba('Auditoria rechaza actor inexistente', 'UPDATE Usuarios SET nombre=''No debe guardarse'' WHERE id_usuario=2', 1);
SET @fallos=@fallos+IF((SELECT nombre='Alumno auditado' FROM Usuarios WHERE id_usuario=2),0,1);
SET @actor=1;
-- Se espera rechazo con SIGNAL: Perfil admin rechaza alumno.
CALL prueba('Perfil admin rechaza alumno', 'INSERT INTO Admins(id_usuario) VALUES(2)', 1);
INSERT INTO Usuarios(id_rol,nombre,correo_institucional,password_hash) SELECT 1,'Admin de prueba','prueba-sql@example.test',password_hash FROM Usuarios WHERE id_usuario=1; SET @nuevo_admin=LAST_INSERT_ID();
-- Se espera aceptación: Perfil admin acepta administrador.
CALL prueba('Perfil admin acepta administrador', 'INSERT INTO Admins(id_usuario) VALUES(@nuevo_admin)', 0);
-- Se espera aceptación: Rol coherente acepta nombre.
CALL prueba('Rol coherente acepta nombre', 'UPDATE Usuarios SET nombre=''Alumno'' WHERE id_usuario=2', 0);
-- Se espera rechazo con SIGNAL: Rol coherente rechaza cambio con perfil.
CALL prueba('Rol coherente rechaza cambio con perfil', 'UPDATE Usuarios SET id_rol=1 WHERE id_usuario=2', 1);
SET @actor=NULL;
SELECT @fallos AS fallos_totales;
DROP PROCEDURE prueba;
