USE biblioapp;

CREATE OR REPLACE VIEW vw_catalogo_inventario AS
SELECT
    l.id_libro,
    l.titulo,
    l.isbn,
    l.publicacion,
    l.edicion,
    l.activo,
    ed.nombre AS editorial,
    c.nombre AS categoria,
    GROUP_CONCAT(DISTINCT a.nombre ORDER BY a.nombre SEPARATOR ', ') AS autores,
    COUNT(DISTINCT e.id_ejemplar) AS total_ejemplares,
    COUNT(DISTINCT CASE WHEN e.estado = 'habilitado' THEN e.id_ejemplar END) AS ejemplares_habilitados,
    COUNT(DISTINCT
        CASE
            WHEN e.estado = 'habilitado'
             AND l.activo = 1
             AND NOT EXISTS (
                 SELECT 1
                 FROM Detalle_Prestamo dp
                 WHERE dp.id_ejemplar = e.id_ejemplar
                   AND dp.fecha_devolucion IS NULL
             )
            THEN e.id_ejemplar
            ELSE NULL
        END
    ) AS ejemplares_disponibles
FROM Libros l
JOIN Editoriales ed ON ed.id_editorial = l.id_editorial
JOIN Categorias c ON c.id_categoria = l.id_categoria
LEFT JOIN Libro_Autor la ON la.id_libro = l.id_libro
LEFT JOIN Autores a ON a.id_autor = la.id_autor
LEFT JOIN Ejemplares e ON e.id_libro = l.id_libro
GROUP BY
    l.id_libro,
    l.titulo,
    l.isbn,
    l.publicacion,
    l.edicion,
    l.activo,
    ed.nombre,
    c.nombre;

CREATE OR REPLACE VIEW vw_ejemplares_detalle AS
SELECT
    e.id_ejemplar,
    e.id_libro,
    l.id_categoria,
    l.titulo,
    c.nombre AS categoria,
    l.isbn,
    l.publicacion,
    l.edicion,
    l.activo AS libro_activo,
    e.id_ubicacion,
    u.codigo AS codigo_ubicacion,
    u.descripcion AS ubicacion,
    e.cod_inventario,
    e.estado,
    CASE
        WHEN EXISTS (
            SELECT 1
            FROM Detalle_Prestamo dp
            WHERE dp.id_ejemplar = e.id_ejemplar
              AND dp.fecha_devolucion IS NULL
        ) THEN 'Prestado'
        WHEN e.estado = 'habilitado' AND l.activo = 1 THEN 'Disponible'
        ELSE 'Fuera de servicio'
    END AS disponibilidad
FROM Ejemplares e
JOIN Libros l ON l.id_libro = e.id_libro
JOIN Ubicaciones u ON u.id_ubicacion = e.id_ubicacion
JOIN Categorias c ON c.id_categoria=l.id_categoria;

CREATE OR REPLACE VIEW vw_detalle_prestamos AS
SELECT
    dp.id_detalle,
    p.id_prestamo,
    p.fecha_prestamo,
    dp.fecha_vencimiento,
    dp.fecha_devolucion,
    dp.observaciones,
    lec.id_lector,
    u_lec.id_usuario AS id_usuario_lector,
    u_lec.nombre AS nombre_lector,
    u_lec.correo_institucional AS correo_lector,
    r_lec.nombre AS tipo_lector,
    CASE
        WHEN r_lec.nombre = 'Alumno' THEN CONCAT('Carrera: ', al.carrera, ' (Sem. ', al.semestre, ')')
        WHEN r_lec.nombre = 'Docente' THEN CONCAT('Depto.: ', doc.departamento)
        ELSE ''
    END AS identificador_institucional,
    adm.id_admin,
    u_adm.nombre AS administrador,
    l.id_libro,
    l.id_categoria,
    l.isbn,
    l.titulo,
    e.id_ejemplar,
    e.cod_inventario,
    CASE
        WHEN dp.fecha_devolucion IS NOT NULL THEN 'devuelto'
        WHEN CURDATE() > dp.fecha_vencimiento THEN 'vencido'
        ELSE 'vigente'
    END AS estado_prestamo,
    CASE
        WHEN dp.fecha_devolucion IS NULL THEN fn_dias_atraso(dp.fecha_vencimiento)
        ELSE 0
    END AS dias_atraso
FROM Detalle_Prestamo dp
JOIN Prestamos p ON p.id_prestamo = dp.id_prestamo
JOIN Ejemplares e ON e.id_ejemplar = dp.id_ejemplar
JOIN Libros l ON l.id_libro = e.id_libro
JOIN Lectores lec ON lec.id_lector = p.id_lector
JOIN Usuarios u_lec ON u_lec.id_usuario = lec.id_usuario
JOIN Roles r_lec ON r_lec.id_rol = u_lec.id_rol
LEFT JOIN Alumnos al ON al.id_lector = lec.id_lector
LEFT JOIN Docentes doc ON doc.id_lector = lec.id_lector
JOIN Admins adm ON adm.id_admin = p.id_admin
JOIN Usuarios u_adm ON u_adm.id_usuario = adm.id_usuario;

CREATE OR REPLACE VIEW vw_prestamos_vencidos AS
SELECT *
FROM vw_detalle_prestamos
WHERE fecha_devolucion IS NULL
  AND CURDATE() > fecha_vencimiento;

CREATE OR REPLACE VIEW vw_libros_populares AS
SELECT
    l.id_libro,
    l.titulo,
    l.isbn,
    l.publicacion,
    c.nombre AS categoria,
    ed.nombre AS editorial,
    COUNT(dp.id_detalle) AS total_prestamos,
    SUM(CASE WHEN dp.fecha_devolucion IS NULL THEN 1 ELSE 0 END) AS prestamos_activos
FROM Libros l
JOIN Categorias c ON c.id_categoria = l.id_categoria
JOIN Editoriales ed ON ed.id_editorial = l.id_editorial
LEFT JOIN Ejemplares e ON e.id_libro = l.id_libro
LEFT JOIN Detalle_Prestamo dp ON dp.id_ejemplar = e.id_ejemplar
GROUP BY
    l.id_libro,
    l.titulo,
    l.isbn,
    l.publicacion,
    c.nombre,
    ed.nombre;

CREATE OR REPLACE VIEW vw_usuarios_completo AS
SELECT
    u.id_usuario,
    u.nombre,
    u.correo_institucional,
    u.activo,
    r.nombre AS rol,
    adm.id_admin,
    lec.id_lector,
    al.carrera,
    al.semestre,
    doc.departamento
FROM Usuarios u
JOIN Roles r ON r.id_rol = u.id_rol
LEFT JOIN Admins adm ON adm.id_usuario = u.id_usuario
LEFT JOIN Lectores lec ON lec.id_usuario = u.id_usuario
LEFT JOIN Alumnos al ON al.id_lector = lec.id_lector
LEFT JOIN Docentes doc ON doc.id_lector = lec.id_lector;