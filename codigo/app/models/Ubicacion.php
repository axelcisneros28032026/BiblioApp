<?php

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Ubicacion
{
    public static function obtenerTodas(): array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM Ubicaciones ORDER BY codigo");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrar(string $codigo, string $descripcion): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO Ubicaciones (codigo, descripcion) VALUES (:codigo, :descripcion)");

        return $stmt->execute([
            ':codigo' => trim($codigo),
            ':descripcion' => trim($descripcion)
        ]);
    }

    public static function actualizar(int $id, string $codigo, string $descripcion): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            "UPDATE Ubicaciones SET codigo = :codigo, descripcion = :descripcion WHERE id_ubicacion = :id"
        );

        return $stmt->execute([
            ':codigo' => trim($codigo),
            ':descripcion' => trim($descripcion),
            ':id' => $id
        ]);
    }

    public static function borrar(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM Ubicaciones WHERE id_ubicacion = :id");

        return $stmt->execute([':id' => $id]);
    }
}