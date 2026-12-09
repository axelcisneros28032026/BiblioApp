USE biblioapp;

INSERT INTO Roles (nombre) VALUES
    ('Administrador'),
    ('Alumno'),
    ('Docente');

INSERT INTO Usuarios (id_rol, nombre, correo_institucional, password_hash, activo) VALUES
    (1, 'Administrador', 'administrador@biblioapp.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Alumno', 'alumno@biblioapp.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (3, 'Docente', 'docente@biblioapp.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (1, 'María de Lourdes Villanueva Chávez', 'direccion@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (1, 'Jessica Ivette Rodríguez Montoya', 'sistemas@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (1, 'Coordinación de Desarrollo de Sistemas', 'cc_desarrollo@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (3, 'Omar Fernando Alvarado Yañez', 'ofalvarado@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (3, 'Cyntia Gutiérrez Corona', 'cgutierrez@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (3, 'Jesse Yammal Hernández Moreno', 'jyhernandez@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Joanna Abigail Aguirre Núñez', 'l24410212@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 0),
    (2, 'Rocío Jaqueline Bordier Flores', 'l24410479@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Adjanny Atzin Chávez Lerma', 'l24410164@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Fabian Chavira Lino', 'l24410207@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Axel Rodrigo Cisneros Cano', 'l24410663@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Joselyn Contreras Bustillos', 'l24410214@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Jenifer Gabriel Guzmán', 'l23410290@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'America Gutiérrez Medina', 'l24410667@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Joel Eduardo Herrera Sánchez', 'l21410488@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Ray Miguel Iñiguez Holguín', 'l23410488@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Omar Ali Loya Reyes', 'l24410173@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Erick Daniel Mares Gutiérrez', 'l23410289@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Jesús Eduardo Molina Polanco', 'l23410485@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Norma Areli Muñiz García', 'l23410294@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Andrés Nevárez García', 'l24410166@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'José Emmanuel Ochoa Cárdenas', 'l24410627@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Bryan Ismael Ocón Arroyos', 'l23410281@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Emmanuel Antonio Ogaz Contreras', 'l24410170@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Yair Quiñónez Herrera', 'l24410175@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Miguel Ángel Ramírez Francisco', 'l24410172@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Jocelyn Ramírez Ramírez', 'l24410171@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Betzy Jimena Ríos Escobedo', 'l23410280@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Estrella Rodríguez Camacho', 'l24410206@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Karen Tatiana Romero Ramírez', 'l24410215@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1),
    (2, 'Cristina Aseret Velazco Cortez', 'l23410282@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', 1);

INSERT INTO Admins (id_usuario) VALUES (1), (4), (5), (6);

INSERT INTO Lectores (id_usuario) VALUES (2), (10), (11), (12), (13), (14), (3), (7), (8), (9);

INSERT INTO Alumnos (id_lector, carrera, semestre) VALUES
    (1, 'Ingeniería en Sistemas Computacionales', 4),
    (2, 'Ingeniería en Sistemas Computacionales', 5),
    (3, 'Ingeniería Industrial', 5),
    (4, 'Arquitectura', 2),
    (5, 'Contaduría Pública', 7),
    (6, 'Ingeniería Mecatrónica', 3);

INSERT INTO Docentes (id_lector, departamento) VALUES
    (7, 'Sistemas y Computación'),
    (8, 'Sistemas y Computación'),
    (9, 'Ciencias Básicas'),
    (10, 'Ciencias Económico-Administrativas');

INSERT INTO Editoriales (nombre) VALUES
    ('Pearson Educación'),
    ('McGraw-Hill'),
    ('Alfaomega'),
    ('Fondo de Cultura Económica'),
    ('Penguin Random House'),
    ('Anagrama');

INSERT INTO Categorias (nombre) VALUES
    ('Programación'),
    ('Bases de datos'),
    ('Matemáticas'),
    ('Literatura'),
    ('Historia'),
    ('Administración');

INSERT INTO Autores (nombre) VALUES
    ('Abraham Silberschatz'),
    ('Henry F. Korth'),
    ('S. Sudarshan'),
    ('Andrew S. Tanenbaum'),
    ('Gabriel García Márquez'),
    ('Juan Rulfo'),
    ('Octavio Paz'),
    ('James Stewart'),
    ('Ramez Elmasri'),
    ('Shamkant B. Navathe'),
    ('Robert C. Martin'),
    ('Carlos Fuentes'),
    ('Daniel Cosío Villegas'),
    ('Harold Koontz');

INSERT INTO Ubicaciones (codigo, descripcion) VALUES
    ('A-01', 'Estante A1 - Computación'),
    ('A-02', 'Estante A2 - Bases de datos y redes'),
    ('B-01', 'Estante B1 - Ciencias exactas'),
    ('C-01', 'Estante C1 - Literatura'),
    ('D-01', 'Estante D1 - Historia y humanidades');

INSERT INTO Libros (id_editorial, id_categoria, titulo, isbn, publicacion, edicion, activo) VALUES
    (2, 2, 'Fundamentos de bases de datos', '978-84-481-9440-8', 2014, '6a edición', 1),
    (1, 1, 'Redes de computadoras', '978-60-751-3032-6', 2012, '5a edición', 1),
    (3, 2, 'Fundamentos de sistemas de bases de datos', '978-84-783-2990-6', 2007, '5a edición', 1),
    (1, 1, 'Código limpio', '978-60-731-6046-3', 2012, '1a edición', 1),
    (5, 4, 'Cien años de soledad', '978-60-731-4094-6', 2017, '1a edición', 1),
    (4, 4, 'Pedro Páramo', '978-96-816-6129-1', 2005, '2a edición', 1),
    (4, 4, 'El laberinto de la soledad', '978-96-816-3231-4', 1999, '3a edición', 1),
    (2, 3, 'Cálculo de una variable', '978-60-748-1990-4', 2012, '7a edición', 1),
    (6, 4, 'La muerte de Artemio Cruz', '978-60-731-5188-1', 2018, '1a edición', 1),
    (4, 5, 'Historia mínima de México', NULL, 2004, '1a edición', 1),
    (1, 6, 'Fundamentos de administración', NULL, 2010, '2a edición', 1),
    (3, 1, 'Programación orientada a objetos (descontinuado)', NULL, 1998, '1a edición', 0);

INSERT INTO Libro_Autor (id_libro, id_autor) VALUES
    (1, 1), (1, 2), (1, 3),
    (2, 4),
    (3, 9), (3, 10),
    (4, 11),
    (5, 5),
    (6, 6),
    (7, 7),
    (8, 8),
    (9, 12),
    (10, 13),
    (11, 14),
    (12, 11);

INSERT INTO Ejemplares (id_libro, id_ubicacion, cod_inventario, estado) VALUES
    (1, 2, 'BIB-0001', 'habilitado'),
    (1, 2, 'BIB-0002', 'habilitado'),
    (2, 2, 'BIB-0003', 'habilitado'),
    (3, 2, 'BIB-0004', 'habilitado'),
    (4, 1, 'BIB-0005', 'habilitado'),
    (4, 1, 'BIB-0006', 'habilitado'),
    (5, 4, 'BIB-0007', 'habilitado'),
    (5, 4, 'BIB-0008', 'habilitado'),
    (6, 4, 'BIB-0009', 'habilitado'),
    (7, 4, 'BIB-0010', 'habilitado'),
    (8, 3, 'BIB-0011', 'habilitado'),
    (8, 3, 'BIB-0012', 'habilitado'),
    (9, 4, 'BIB-0013', 'habilitado'),
    (10, 5, 'BIB-0014', 'habilitado'),
    (11, 5, 'BIB-0015', 'habilitado'),
    (2, 2, 'BIB-0016', 'mantenimiento'),
    (6, 4, 'BIB-0017', 'baja'),
    (12, 1, 'BIB-0018', 'habilitado');

DROP TRIGGER IF EXISTS trg_validar_lector_activo;

INSERT INTO Prestamos (id_lector, id_admin, fecha_prestamo) VALUES
    (1, 1, DATE_SUB(NOW(), INTERVAL 10 DAY)),
    (2, 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (7, 2, DATE_SUB(NOW(), INTERVAL 3 DAY)),
    (3, 2, DATE_SUB(NOW(), INTERVAL 1 DAY)),
    (8, 1, DATE_SUB(NOW(), INTERVAL 2 DAY));

DROP TRIGGER IF EXISTS trg_validar_fecha_vencimiento;

INSERT INTO Detalle_Prestamo (id_prestamo, id_ejemplar, fecha_vencimiento, fecha_devolucion, id_admin_devolucion, observaciones) VALUES
    (1, 1, DATE_SUB(CURDATE(), INTERVAL 5 DAY), NULL, NULL, NULL),
    (1, 5, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_SUB(NOW(), INTERVAL 3 DAY), 2, 'Devuelto en buen estado'),
    (2, 7, DATE_ADD(CURDATE(), INTERVAL 5 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 1, 'Devuelto, página 112 con doblez'),
    (2, 11, DATE_ADD(CURDATE(), INTERVAL 9 DAY), NULL, NULL, NULL),
    (3, 3, DATE_ADD(CURDATE(), INTERVAL 11 DAY), NULL, NULL, NULL),
    (4, 9, DATE_ADD(CURDATE(), INTERVAL 13 DAY), NULL, NULL, NULL),
    (5, 10, DATE_SUB(CURDATE(), INTERVAL 1 DAY), NULL, NULL, NULL),
    (5, 14, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY), 1, NULL);

DELIMITER $$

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

CREATE TRIGGER trg_validar_fecha_vencimiento
BEFORE INSERT ON Detalle_Prestamo
FOR EACH ROW
BEGIN
    IF NEW.fecha_vencimiento IS NULL OR NEW.fecha_vencimiento < (SELECT DATE(fecha_prestamo) FROM Prestamos WHERE id_prestamo=NEW.id_prestamo) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La fecha de vencimiento no puede ser anterior a la fecha actual';
    END IF;
END$$

DELIMITER ;

UPDATE Ejemplares SET estado = 'mantenimiento' WHERE id_ejemplar = 7;
-- Complete every seeded reader account without changing existing identifiers.
INSERT INTO Lectores(id_usuario) SELECT u.id_usuario FROM Usuarios u LEFT JOIN Lectores l USING(id_usuario) WHERE u.id_rol IN(2,3) AND l.id_lector IS NULL;
INSERT INTO Alumnos(id_lector,carrera,semestre) SELECT l.id_lector,'Ingeniería en Sistemas Computacionales',4 FROM Lectores l JOIN Usuarios u USING(id_usuario) LEFT JOIN Alumnos a USING(id_lector) WHERE u.id_rol=2 AND a.id_lector IS NULL;
INSERT INTO Docentes(id_lector,departamento) SELECT l.id_lector,'Docencia' FROM Lectores l JOIN Usuarios u USING(id_usuario) LEFT JOIN Docentes d USING(id_lector) WHERE u.id_rol=3 AND d.id_lector IS NULL;
