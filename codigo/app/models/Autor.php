<?php

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Autor
{
    public static function obtenerTodos(): array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->query("SELECT * FROM Autores ORDER BY nombre");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function registrar(string $nombre): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("INSERT INTO Autores (nombre) VALUES (:nombre)");

        return $stmt->execute([':nombre' => trim($nombre)]);
    }

    public static function actualizar(int $id, string $nombre): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("UPDATE Autores SET nombre = :nombre WHERE id_autor = :id");

        return $stmt->execute([
            ':nombre' => trim($nombre),
            ':id' => $id
        ]);
    }

    public static function borrar(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("DELETE FROM Autores WHERE id_autor = :id");

        return $stmt->execute([':id' => $id]);
    }
}