INSERT INTO Roles (id_rol, nombre) VALUES
    (1, 'Administrador'),
    (2, 'Alumno'),
    (3, 'Docente');

INSERT INTO Usuarios
    (id_usuario, id_rol, nombre, correo_institucional, password_hash, activo)
VALUES
    (1, 1, 'Administrador', 'administrador@biblioapp.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (2, 2, 'Alumno', 'alumno@biblioapp.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (3, 3, 'Docente', 'docente@biblioapp.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),

    (4, 1, 'María de Lourdes Villanueva Chávez', 'direccion@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (5, 1, 'Jessica Ivette Rodríguez Montoya', 'sistemas@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (6, 1, 'Coordinación de Desarrollo de Sistemas', 'cc_desarrollo@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),

    (7, 3, 'Omar Fernando Alvarado Yañez', 'ofalvarado@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (8, 3, 'Cyntia Gutiérrez Corona','cgutierrez@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (9, 3, 'Jesse Yammal Hernández Moreno','jyhernandez@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    
    (10, 2, 'Joanna Abigail Aguirre Núñez', 'l24410212@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (11, 2, 'Rocío Jaqueline Bordier Flores', 'l24410479@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (12, 2, 'Adjanny Atzin Chávez Lerma', 'l24410164@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (13, 2, 'Fabian Chavira Lino', 'l24410207@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (14, 2, 'Axel Rodrigo Cisneros Cano', 'l24410663@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (15, 2, 'Joselyn Contreras Bustillos', 'l24410214@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (16, 2, 'Jenifer Gabriel Guzmán', 'l23410290@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (17, 2, 'America Gutiérrez Medina', 'l24410667@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (18, 2, 'Joel Eduardo Herrera Sánchez', 'l21410488@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (19, 2, 'Ray Miguel Iñiguez Holguín', 'l23410488@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (20, 2, 'Omar Ali Loya Reyes', 'l24410173@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (21, 2, 'Erick Daniel Mares Gutiérrez', 'l23410289@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (22, 2, 'Jesús Eduardo Molina Polanco', 'l23410485@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (23, 2, 'Norma Areli Muñiz García', 'l23410294@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (24, 2, 'Andrés Nevárez García', 'l24410166@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (25, 2, 'José Emmanuel Ochoa Cárdenas', 'l24410627@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (26, 2, 'Bryan Ismael Ocón Arroyos', 'l23410281@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (27, 2, 'Emmanuel Antonio Ogaz Contreras', 'l24410170@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (28, 2, 'Yair Quiñónez Herrera', 'l24410175@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (29, 2, 'Miguel Ángel Ramírez Francisco', 'l24410172@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (30, 2, 'Jocelyn Ramírez Ramírez', 'l24410171@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (31, 2, 'Betzy Jimena Ríos Escobedo', 'l23410280@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (32, 2, 'Estrella Rodríguez Camacho', 'l24410206@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (33, 2, 'Karen Tatiana Romero Ramírez', 'l24410215@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE),
    (34, 2, 'Cristina Aseret Velazco Cortez', 'l23410282@itparral.edu.mx', '$2y$12$H4xoZ0oab4FhRyyQxSYLX.Ca99sDd8vENC7mYwjX0Yr3CroFkbasq', TRUE);

INSERT INTO Admins (id_admin, id_usuario) VALUES
    (1, 1),
    (2, 2);

INSERT INTO Lectores (id_lector, id_usuario) VALUES
    (1, 3), (2, 4), (3, 5), (4, 6),
    (5, 7), (6, 8);

INSERT INTO Alumnos (id_lector, carrera, semestre) VALUES
    (1, 'Ingeniería en Sistemas Computacionales', 3),
    (2, 'Ingeniería Industrial', 5),
    (3, 'Arquitectura', 1),
    (4, 'Contaduría Pública', 7);

INSERT INTO Docentes (id_lector, departamento) VALUES
    (5, 'Ciencias Básicas'),
    (6, 'Sistemas y Computación');

INSERT INTO Editoriales (id_editorial, nombre) VALUES
    (1, 'Pearson Educación'),
    (2, 'McGraw-Hill'),
    (3, 'Alfaomega'),
    (4, 'Fondo de Cultura Económica'),
    (5, 'Penguin Random House'),
    (6, 'Anagrama');

INSERT INTO Categorias (id_categoria, nombre) VALUES
    (1, 'Programación'),
    (2, 'Bases de datos'),
    (3, 'Matemáticas'),
    (4, 'Literatura'),
    (5, 'Historia'),
    (6, 'Administración');

INSERT INTO Autores (id_autor, nombre) VALUES
    (1, 'Abraham Silberschatz'),
    (2, 'Henry F. Korth'),
    (3, 'S. Sudarshan'),
    (4, 'Andrew S. Tanenbaum'),
    (5, 'Gabriel García Márquez'),
    (6, 'Juan Rulfo'),
    (7, 'Octavio Paz'),
    (8, 'James Stewart'),
    (9, 'Ramez Elmasri'),
    (10, 'Shamkant B. Navathe'),
    (11, 'Robert C. Martin'),
    (12, 'Carlos Fuentes'),
    (13, 'Daniel Cosío Villegas'),
    (14, 'Harold Koontz');

INSERT INTO Ubicaciones (id_ubicacion, codigo, descripcion) VALUES
    (1, 'A-01', 'Estante A1 - Computación'),
    (2, 'A-02', 'Estante A2 - Bases de datos y redes'),
    (3, 'B-01', 'Estante B1 - Ciencias exactas'),
    (4, 'C-01', 'Estante C1 - Literatura'),
    (5, 'D-01', 'Estante D1 - Historia y humanidades');

INSERT INTO Libros (id_libro, id_editorial, id_categoria, titulo, isbn, publicacion, edicion, activo) VALUES
    (1, 2, 2, 'Fundamentos de bases de datos', '978-84-481-9440-8', 2014, '6a edición', TRUE),
    (2, 1, 1, 'Redes de computadoras', '978-60-751-3032-6', 2012, '5a edición', TRUE),
    (3, 3, 2, 'Fundamentos de sistemas de bases de datos', '978-84-783-2990-6', 2007, '5a edición', TRUE),
    (4, 1, 1, 'Código limpio', '978-60-731-6046-3', 2012, '1a edición', TRUE),
    (5, 5, 4, 'Cien años de soledad', '978-60-731-4094-6', 2017, '1a edición', TRUE),
    (6, 4, 4, 'Pedro Páramo', '978-96-816-6129-1', 2005, '2a edición', TRUE),
    (7, 4, 4, 'El laberinto de la soledad', '978-96-816-3231-4', 1999, '3a edición', TRUE),
    (8, 2, 3, 'Cálculo de una variable', '978-60-748-1990-4', 2012, '7a edición', TRUE),
    (9, 6, 4, 'La muerte de Artemio Cruz', '978-60-731-5188-1', 2018, '1a edición', TRUE),
    (10, 4, 5, 'Historia mínima de México', NULL, 2004, '1a edición', TRUE),
    (11, 1, 6, 'Fundamentos de administración', NULL, 2010, '2a edición', TRUE),
    (12, 3, 1, 'Programación orientada a objetos (descontinuado)', NULL, 1998, '1a edición', FALSE);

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

INSERT INTO Ejemplares (id_ejemplar, id_libro, id_ubicacion, cod_inventario, estado) VALUES
    (1, 1, 2, 'BIB-0001', 'habilitado'),
    (2, 1, 2, 'BIB-0002', 'habilitado'),
    (3, 2, 2, 'BIB-0003', 'habilitado'),
    (4, 3, 2, 'BIB-0004', 'habilitado'),
    (5, 4, 1, 'BIB-0005', 'habilitado'),
    (6, 4, 1, 'BIB-0006', 'habilitado'),
    (7, 5, 4, 'BIB-0007', 'habilitado'),
    (8, 5, 4, 'BIB-0008', 'habilitado'),
    (9, 6, 4, 'BIB-0009', 'habilitado'),
    (10, 7, 4, 'BIB-0010', 'habilitado'),
    (11, 8, 3, 'BIB-0011', 'habilitado'),
    (12, 8, 3, 'BIB-0012', 'habilitado'),
    (13, 9, 4, 'BIB-0013', 'habilitado'),
    (14, 10, 5, 'BIB-0014', 'habilitado'),
    (15, 11, 5, 'BIB-0015', 'habilitado'),
    (16, 2, 2, 'BIB-0016', 'mantenimiento'),
    (17, 6, 4, 'BIB-0017', 'baja'),
    (18, 12, 1, 'BIB-0018', 'habilitado');

INSERT INTO Prestamos (id_prestamo, id_lector, id_admin, fecha_prestamo) VALUES
    (1, 1, 1, '2026-09-28 10:15:00'),
    (2, 2, 1, '2026-10-05 12:30:00'),
    (3, 5, 2, '2026-10-12 09:00:00'),
    (4, 3, 2, '2026-10-20 16:45:00'),
    (5, 6, 1, '2026-09-15 11:00:00');

INSERT INTO Detalle_Prestamo
    (id_detalle, id_prestamo, id_ejemplar, fecha_vencimiento, fecha_devolucion, id_admin_devolucion, observaciones) VALUES
    (1, 1, 1, '2026-10-12', NULL, NULL, NULL),
    (2, 1, 5, '2026-10-12', '2026-10-10 13:20:00', 2, 'Devuelto en buen estado'),
    (3, 2, 7, '2026-10-19', '2026-10-18 10:05:00', 1, 'Devuelto, página 112 con doblez'),
    (4, 2, 11, '2026-11-02', NULL, NULL, NULL),
    (5, 3, 3, '2026-11-12', NULL, NULL, NULL),
    (6, 4, 9, '2026-11-03', NULL, NULL, NULL),
    (7, 5, 10, '2026-09-29', NULL, NULL, NULL),
    (8, 5, 14, '2026-09-29', '2026-09-27 15:10:00', 1, NULL);

UPDATE Ejemplares SET estado = 'mantenimiento' WHERE id_ejemplar = 7;

INSERT INTO Admins (id_admin, id_usuario) VALUES
    (3, 11);

INSERT INTO Lectores (id_lector, id_usuario) VALUES
    (7, 9),
    (8, 10);

INSERT INTO Docentes (id_lector, departamento) VALUES
    (7, 'Ciencias Básicas');

INSERT INTO Alumnos (id_lector, carrera, semestre) VALUES
    (8, 'Ingeniería en Sistemas Computacionales', 6);