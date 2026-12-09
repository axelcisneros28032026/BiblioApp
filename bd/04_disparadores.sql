USE biblioapp;

DELIMITER $$

DROP TRIGGER IF EXISTS trg_validar_lector_activo$$
CREATE TRIGGER trg_validar_lector_activo
BEFORE INSERT ON Prestamos
FOR EACH ROW
BEGIN
    DECLARE v_activo TINYINT(1);

    SELECT u.activo INTO v_activo
    FROM Lectores l
    JOIN Usuarios u ON l.id_usuario = u.id_usuario
    WHERE l.id_lector = NEW.id_lector;

    IF v_activo IS NULL OR v_activo = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El lector no existe o su cuenta se encuentra inactiva';
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_validar_disponibilidad$$
CREATE TRIGGER trg_validar_disponibilidad
BEFORE INSERT ON Detalle_Prestamo
FOR EACH ROW
BEGIN
    DECLARE v_estado VARCHAR(20);
    DECLARE v_libro_activo TINYINT(1);

    IF EXISTS (
        SELECT 1 FROM Detalle_Prestamo
        WHERE id_ejemplar = NEW.id_ejemplar AND fecha_devolucion IS NULL
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El ejemplar ya tiene un préstamo pendiente';
    END IF;

    SELECT e.estado, l.activo INTO v_estado, v_libro_activo
    FROM Ejemplares e
    JOIN Libros l ON e.id_libro = l.id_libro
    WHERE e.id_ejemplar = NEW.id_ejemplar;

    IF v_estado IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El ejemplar seleccionado no existe';
    END IF;

    IF v_estado <> 'habilitado' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El ejemplar no está disponible (en mantenimiento o baja)';
    END IF;

    IF v_libro_activo = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El libro asociado al ejemplar se encuentra inactivo';
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_validar_fecha_vencimiento$$
CREATE TRIGGER trg_validar_fecha_vencimiento
BEFORE INSERT ON Detalle_Prestamo
FOR EACH ROW
BEGIN
    IF NEW.fecha_vencimiento IS NULL OR NEW.fecha_vencimiento < (SELECT DATE(fecha_prestamo) FROM Prestamos WHERE id_prestamo = NEW.id_prestamo) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de vencimiento no puede ser anterior a la fecha actual';
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_auditoria_usuario$$
CREATE TRIGGER trg_auditoria_usuario
AFTER UPDATE ON Usuarios
FOR EACH ROW
BEGIN
    IF @actor IS NOT NULL AND NOT EXISTS (SELECT 1 FROM Usuarios WHERE id_usuario = @actor) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El actor de auditoría no existe';
    END IF;

    INSERT INTO Bitacora_Usuarios (
        tabla_afectada, operacion, id_registro, usuario_bd, fecha_evento, valor_anterior, valor_nuevo
    )
    VALUES (
        'Usuarios', 'UPDATE', OLD.id_usuario, CONCAT(USER(), ' / app:', COALESCE(@actor, 'SQL')), NOW(),
        CONCAT('nombre=', OLD.nombre, ', correo=', OLD.correo_institucional, ', activo=', OLD.activo, ', rol=', OLD.id_rol),
        CONCAT('nombre=', NEW.nombre, ', correo=', NEW.correo_institucional, ', activo=', NEW.activo, ', rol=', NEW.id_rol)
    );
END$$

-- RF-05: Impedir desactivar un libro si tiene ejemplares con préstamos pendientes
DROP TRIGGER IF EXISTS trg_validar_desactivar_libro$$
CREATE TRIGGER trg_validar_desactivar_libro
BEFORE UPDATE ON Libros
FOR EACH ROW
BEGIN
    DECLARE v_pendientes INT DEFAULT 0;

    IF OLD.activo = 1 AND NEW.activo = 0 THEN
        SELECT COUNT(*) INTO v_pendientes
        FROM Detalle_Prestamo dp
        INNER JOIN Ejemplares e ON dp.id_ejemplar = e.id_ejemplar
        WHERE e.id_libro = OLD.id_libro
          AND dp.fecha_devolucion IS NULL;

        IF v_pendientes > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'No se puede desactivar el libro porque tiene ejemplares con préstamos pendientes.';
        END IF;
    END IF;
END$$

-- RF-07: Impedir cambiar el libro asociado a un ejemplar si ya tiene historial de préstamos
DROP TRIGGER IF EXISTS trg_validar_cambio_libro_ejemplar$$
CREATE TRIGGER trg_validar_cambio_libro_ejemplar
BEFORE UPDATE ON Ejemplares
FOR EACH ROW
BEGIN
    DECLARE v_historial INT DEFAULT 0;

    IF NEW.id_libro <> OLD.id_libro THEN
        SELECT COUNT(*) INTO v_historial
        FROM Detalle_Prestamo
        WHERE id_ejemplar = OLD.id_ejemplar;

        IF v_historial > 0 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'No se puede cambiar el libro del ejemplar porque ya cuenta con historial de préstamos.';
        END IF;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_perfil_admin$$
CREATE TRIGGER trg_perfil_admin
BEFORE INSERT ON Admins
FOR EACH ROW
BEGIN
    IF (SELECT id_rol FROM Usuarios WHERE id_usuario = NEW.id_usuario) <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'El perfil administrativo requiere rol Administrador';
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_rol_coherente$$
CREATE TRIGGER trg_rol_coherente
BEFORE UPDATE ON Usuarios
FOR EACH ROW
BEGIN
    IF NEW.id_rol <> OLD.id_rol AND (
        EXISTS (SELECT 1 FROM Admins WHERE id_usuario = OLD.id_usuario)
        OR EXISTS (SELECT 1 FROM Lectores WHERE id_usuario = OLD.id_usuario)
    ) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'No se permite cambiar el rol de una cuenta con perfil';
    END IF;
END$$

DELIMITER ;