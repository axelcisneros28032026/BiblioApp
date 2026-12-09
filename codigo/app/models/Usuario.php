<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Usuario
{
    public static function obtenerPorId(int $id): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            'SELECT id_usuario, id_rol, nombre, correo_institucional, activo
             FROM Usuarios
             WHERE id_usuario = :id
             LIMIT 1'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        return $fila !== false ? $fila : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
/**
     * @return array<int, array<string, mixed>>
     */
    public static function obtenerTodos(string $busqueda = ''): array
    {
        $pdo = Conexion::conectar();
        $busqueda = trim($busqueda);

        if ($busqueda === '') {
            $sql = 'SELECT u.id_usuario, u.nombre, u.correo_institucional,
                           r.nombre AS rol, u.activo
                    FROM Usuarios u
                    JOIN Roles r ON u.id_rol = r.id_rol
                    ORDER BY u.nombre';

            return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }

        $sql = 'SELECT u.id_usuario, u.nombre, u.correo_institucional,
                       r.nombre AS rol, u.activo
                FROM Usuarios u
                JOIN Roles r ON u.id_rol = r.id_rol
                WHERE u.nombre LIKE :busqueda_nombre
                   OR u.correo_institucional LIKE :busqueda_correo
                ORDER BY u.nombre';

        $stmt = $pdo->prepare($sql);
        $patron = '%' . $busqueda . '%';
        $stmt->bindValue(':busqueda_nombre', $patron, PDO::PARAM_STR);
        $stmt->bindValue(':busqueda_correo', $patron, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenerPerfil(int $idUsuario): ?array
    {
        $pdo = Conexion::conectar();

        $sql = 'SELECT u.id_usuario, u.nombre, u.correo_institucional,
                       u.activo, r.nombre AS rol
                FROM Usuarios u
                JOIN Roles r ON u.id_rol = r.id_rol
                WHERE u.id_usuario = :id_usuario
                LIMIT 1';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);
        $stmt->execute();

        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        return $fila !== false ? $fila : null;
    }

    public static function obtenerIdAdmin(int $idUsuario): int|false
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('SELECT id_admin FROM Admins WHERE id_usuario = :id_usuario LIMIT 1');
        $stmt->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * @param array<string, mixed> $datos
     */
    public static function registrar(array $datos): void
    {
        $pdo = Conexion::conectar();
        $tipo = (string) ($datos['tipo'] ?? '');

        try {
            $pdo->beginTransaction();

            $stmtRol = $pdo->prepare('SELECT id_rol FROM Roles WHERE nombre = :nombre LIMIT 1');
            $stmtRol->bindValue(':nombre', $tipo, PDO::PARAM_STR);
            $stmtRol->execute();
            $rol = $stmtRol->fetch(PDO::FETCH_ASSOC);

            if ($rol === false || !in_array($tipo, ['Administrador', 'Alumno', 'Docente'], true)) {
                throw new InvalidArgumentException('El tipo de usuario seleccionado no es válido.');
            }

            $sqlUsuario = 'INSERT INTO Usuarios (id_rol, nombre, correo_institucional, password_hash)
                           VALUES (:id_rol, :nombre, :correo, :password_hash)';

            $stmtUsuario = $pdo->prepare($sqlUsuario);
            $stmtUsuario->bindValue(':id_rol', (int) $rol['id_rol'], PDO::PARAM_INT);
            $stmtUsuario->bindValue(':nombre', (string) ($datos['nombre'] ?? ''), PDO::PARAM_STR);
            $stmtUsuario->bindValue(':correo', (string) ($datos['correo'] ?? ''), PDO::PARAM_STR);
            $stmtUsuario->bindValue(
                ':password_hash',
                password_hash((string) ($datos['password'] ?? ''), PASSWORD_DEFAULT),
                PDO::PARAM_STR
            );
            $stmtUsuario->execute();

            $idUsuario = (int) $pdo->lastInsertId();
            if ($tipo === 'Administrador') {
                $stmt = $pdo->prepare('INSERT INTO Admins(id_usuario) VALUES(?)');
                $stmt->execute([$idUsuario]);
                $pdo->commit();
                return;
            }

            $stmtLector = $pdo->prepare('INSERT INTO Lectores (id_usuario) VALUES (:id_usuario)');
            $stmtLector->bindValue(':id_usuario', $idUsuario, PDO::PARAM_INT);
            $stmtLector->execute();

            $idLector = (int) $pdo->lastInsertId();

            if ($tipo === 'Alumno') {
                $stmtAlumno = $pdo->prepare(
                    'INSERT INTO Alumnos (id_lector, carrera, semestre)
                     VALUES (:id_lector, :carrera, :semestre)'
                );
                $stmtAlumno->bindValue(':id_lector', $idLector, PDO::PARAM_INT);
                $stmtAlumno->bindValue(':carrera', (string) ($datos['carrera'] ?? ''), PDO::PARAM_STR);
                $stmtAlumno->bindValue(':semestre', (int) ($datos['semestre'] ?? 1), PDO::PARAM_INT);
                $stmtAlumno->execute();
            } elseif ($tipo === 'Docente') {
                $stmtDocente = $pdo->prepare(
                    'INSERT INTO Docentes (id_lector, departamento)
                     VALUES (:id_lector, :departamento)'
                );
                $stmtDocente->bindValue(':id_lector', $idLector, PDO::PARAM_INT);
                $stmtDocente->bindValue(':departamento', (string) ($datos['departamento'] ?? ''), PDO::PARAM_STR);
                $stmtDocente->execute();
            }

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    public static function actualizar(int $id, string $nombre, string $correo): bool
    {
        $pdo = Conexion::conectar();

        if (trim($nombre)==='' || !filter_var($correo,FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Nombre y correo válidos son obligatorios.');
        $sql = 'UPDATE Usuarios
                SET nombre = :nombre, correo_institucional = :correo
                WHERE id_usuario = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindValue(':correo', $correo, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function desactivar(int $id, ?int $idUsuarioActual = null): bool
    {
        if ($idUsuarioActual !== null && $id === $idUsuarioActual) {
            throw new DomainException('No puedes desactivar tu propia cuenta.');
        }

        $pdo = Conexion::conectar();

        if ($idUsuarioActual !== null) {
            $sql = 'UPDATE Usuarios
                    SET activo = 0
                    WHERE id_usuario = :id
                      AND id_usuario <> :id_actual';
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':id_actual', $idUsuarioActual, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        }

        $stmt = $pdo->prepare('UPDATE Usuarios SET activo = 0 WHERE id_usuario = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function cambiarEstado(int $id, ?int $idUsuarioActual = null): bool
    {
        if ($idUsuarioActual !== null && $id === $idUsuarioActual) {
            throw new DomainException('No puedes cambiar el estado de tu propia cuenta.');
        }

        $pdo = Conexion::conectar();

        if ($idUsuarioActual !== null) {
            $sql = 'UPDATE Usuarios
                    SET activo = NOT activo
                    WHERE id_usuario = :id
                      AND id_usuario <> :id_actual';
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':id_actual', $idUsuarioActual, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        }

        $stmt = $pdo->prepare('UPDATE Usuarios SET activo = NOT activo WHERE id_usuario = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function borrar(int $id, ?int $idUsuarioActual = null): bool
    {
        if ($idUsuarioActual !== null && $id === $idUsuarioActual) {
            throw new DomainException('No puedes eliminar tu propia cuenta.');
        }

        $pdo = Conexion::conectar();

        try {
            $pdo->beginTransaction();

            $stmtLector = $pdo->prepare('SELECT id_lector FROM Lectores WHERE id_usuario = :id_usuario LIMIT 1');
            $stmtLector->bindValue(':id_usuario', $id, PDO::PARAM_INT);
            $stmtLector->execute();
            $idLector = $stmtLector->fetchColumn();

            if ($idLector !== false) {
                $idLectorInt = (int) $idLector;

                $stmtAlumno = $pdo->prepare('DELETE FROM Alumnos WHERE id_lector = :id_lector');
                $stmtAlumno->bindValue(':id_lector', $idLectorInt, PDO::PARAM_INT);
                $stmtAlumno->execute();

                $stmtDocente = $pdo->prepare('DELETE FROM Docentes WHERE id_lector = :id_lector');
                $stmtDocente->bindValue(':id_lector', $idLectorInt, PDO::PARAM_INT);
                $stmtDocente->execute();

                $stmtBorrarLector = $pdo->prepare('DELETE FROM Lectores WHERE id_lector = :id_lector');
                $stmtBorrarLector->bindValue(':id_lector', $idLectorInt, PDO::PARAM_INT);
                $stmtBorrarLector->execute();
            }

            $stmtAdmin = $pdo->prepare('DELETE FROM Admins WHERE id_usuario = :id_usuario');
            $stmtAdmin->bindValue(':id_usuario', $id, PDO::PARAM_INT);
            $stmtAdmin->execute();

            $stmtUsuario = $pdo->prepare('DELETE FROM Usuarios WHERE id_usuario = :id_usuario');
            $stmtUsuario->bindValue(':id_usuario', $id, PDO::PARAM_INT);
            $resultado = $stmtUsuario->execute();

            $pdo->commit();

            return $resultado;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}