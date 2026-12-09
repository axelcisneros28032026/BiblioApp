<?php

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Prestamo
{
    public static function obtenerPendientes()
    {
        $pdo = Conexion::conectar();

        $sql = "SELECT dp.id_detalle, p.id_prestamo, e.cod_inventario, l.titulo, u.nombre,
                       p.fecha_prestamo, dp.fecha_vencimiento
                FROM Detalle_Prestamo dp
                JOIN Prestamos p ON dp.id_prestamo = p.id_prestamo
                JOIN Ejemplares e ON dp.id_ejemplar = e.id_ejemplar
                JOIN Libros l ON e.id_libro = l.id_libro
                JOIN Lectores lec ON p.id_lector = lec.id_lector
                JOIN Usuarios u ON lec.id_usuario = u.id_usuario
                WHERE dp.fecha_devolucion IS NULL
                ORDER BY dp.fecha_vencimiento";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerHistorial() {
        return Conexion::conectar()->query('SELECT *,nombre_lector AS nombre FROM vw_detalle_prestamos ORDER BY fecha_prestamo DESC')->fetchAll();
    }
    public static function obtenerPorUsuario($idUsuario) {
        $s=Conexion::conectar()->prepare('SELECT * FROM vw_detalle_prestamos WHERE id_usuario_lector=? ORDER BY fecha_prestamo DESC');$s->execute([$idUsuario]);return $s->fetchAll();
    }
    public static function registrar($idLector, $idAdmin, $idEjemplar, $fechaVencimiento)
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("CALL sp_registrar_prestamo(?, ?, ?)");
        $items=[];
        foreach((array)$idEjemplar as $id) $items[]=['id_ejemplar'=>(int)$id,'fecha_vencimiento'=>$fechaVencimiento];
        $stmt->execute([$idLector,$idAdmin,json_encode($items,JSON_THROW_ON_ERROR)]);
        $stmt->closeCursor();

        return true;
    }

    public static function devolver($idDetalle, $idAdmin, $observaciones, $estado)
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("CALL sp_registrar_devolucion(?, ?, ?, ?)");
        $stmt->execute([
            $idDetalle,
            $idAdmin,
            $observaciones !== '' ? $observaciones : null,
            $estado
        ]);
        $stmt->closeCursor();

        return true;
    }
	
	public static function obtenerLectoresConResumen(): array
    {
        $pdo = Conexion::conectar();

        $sql = "SELECT lec.id_lector,
                       u.nombre,
                       u.correo_institucional,
                       u.activo,
                       r.nombre AS rol,
                       a.carrera,
                       a.semestre,
                       d.departamento,
                       COUNT(dp.id_detalle) AS pendientes,
                       GROUP_CONCAT(
                           CONCAT(l.titulo, ' (', e.cod_inventario, ' - vence ', dp.fecha_vencimiento, ')')
                           ORDER BY dp.fecha_vencimiento
                           SEPARATOR ' | '
                       ) AS detalle_pendientes
                FROM Lectores lec
                JOIN Usuarios u ON lec.id_usuario = u.id_usuario
                JOIN Roles r ON u.id_rol = r.id_rol
                LEFT JOIN Alumnos a ON lec.id_lector = a.id_lector
                LEFT JOIN Docentes d ON lec.id_lector = d.id_lector
                LEFT JOIN Prestamos p ON lec.id_lector = p.id_lector
                LEFT JOIN Detalle_Prestamo dp ON p.id_prestamo = dp.id_prestamo AND dp.fecha_devolucion IS NULL
                LEFT JOIN Ejemplares e ON dp.id_ejemplar = e.id_ejemplar
                LEFT JOIN Libros l ON e.id_libro = l.id_libro
                GROUP BY lec.id_lector, u.nombre, u.correo_institucional, u.activo,
                         r.nombre, a.carrera, a.semestre, d.departamento
                ORDER BY u.nombre";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerEjemplaresDisponibles(): array
    {
        $pdo = Conexion::conectar();

        $sql = "SELECT e.id_ejemplar,
                       e.cod_inventario,
                       l.titulo,
                       COALESCE(l.isbn, 'Sin ISBN') AS isbn
                FROM Ejemplares e
                JOIN Libros l ON e.id_libro = l.id_libro
                WHERE l.activo = 1
                  AND e.estado = 'habilitado'
                  AND NOT EXISTS (
                      SELECT 1
                      FROM Detalle_Prestamo dp
                      WHERE dp.id_ejemplar = e.id_ejemplar
                        AND dp.fecha_devolucion IS NULL
                  )
                ORDER BY l.titulo, e.cod_inventario";

        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}