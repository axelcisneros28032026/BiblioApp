<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Ejemplar
{
    public static function obtenerPorId(int $id): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            'SELECT id_ejemplar, id_libro, id_ubicacion, cod_inventario, estado
             FROM Ejemplares
             WHERE id_ejemplar = :id_ejemplar'
        );
        $stmt->bindValue(':id_ejemplar', $id, PDO::PARAM_INT);
        $stmt->execute();

        $ejemplar = $stmt->fetch(PDO::FETCH_ASSOC);

        return $ejemplar !== false ? $ejemplar : null;
    }

    public static function obtenerPorLibro(int $idLibro): array
    {
        $pdo = Conexion::conectar();

        $sql = 'SELECT id_ejemplar,cod_inventario,estado,codigo_ubicacion AS ubicacion FROM vw_ejemplares_detalle WHERE id_libro=:id_libro ORDER BY cod_inventario';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_libro', $idLibro, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrar(array $datos): bool
    {
        $pdo = Conexion::conectar();

        $sql = 'INSERT INTO Ejemplares (id_libro, id_ubicacion, cod_inventario, estado)
                VALUES (:id_libro, :id_ubicacion, :cod_inventario, :estado)';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_libro', (int) $datos['id_libro'], PDO::PARAM_INT);
        $stmt->bindValue(':id_ubicacion', (int) $datos['id_ubicacion'], PDO::PARAM_INT);
        $stmt->bindValue(':cod_inventario', trim((string) $datos['cod_inventario']), PDO::PARAM_STR);
        $stmt->bindValue(':estado', trim((string) $datos['estado']), PDO::PARAM_STR);

        return $stmt->execute();
    }

    public static function actualizar(array $datos): bool
    {
        $pdo = Conexion::conectar();

        $sql = 'UPDATE Ejemplares
                SET id_libro = :id_libro, id_ubicacion = :id_ubicacion,
                    cod_inventario = :cod_inventario,
                    estado = :estado
                WHERE id_ejemplar = :id_ejemplar';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_libro', (int)$datos['id_libro'], PDO::PARAM_INT);
        $stmt->bindValue(':id_ubicacion', (int) $datos['id_ubicacion'], PDO::PARAM_INT);
        $stmt->bindValue(':cod_inventario', trim((string) $datos['cod_inventario']), PDO::PARAM_STR);
        $stmt->bindValue(':estado', trim((string) $datos['estado']), PDO::PARAM_STR);
        $stmt->bindValue(':id_ejemplar', (int) $datos['id_ejemplar'], PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function eliminar(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('DELETE FROM Ejemplares WHERE id_ejemplar = :id_ejemplar');
        $stmt->bindValue(':id_ejemplar', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function borrar(int $id): bool
    {
        return self::eliminar($id);
    }
}