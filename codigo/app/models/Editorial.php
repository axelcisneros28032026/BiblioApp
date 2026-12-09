<?php

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Editorial
{
    public static function obtenerTodas(): array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM Editoriales ORDER BY nombre");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrar(string $nombre): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO Editoriales (nombre) VALUES (:nombre)");

        return $stmt->execute([':nombre' => trim($nombre)]);
    }

    public static function actualizar(int $id, string $nombre): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("UPDATE Editoriales SET nombre = :nombre WHERE id_editorial = :id");

        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':id' => $id
        ]);
    }

    public static function borrar(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM Editoriales WHERE id_editorial = :id");

        return $stmt->execute([':id' => $id]);
    }
}