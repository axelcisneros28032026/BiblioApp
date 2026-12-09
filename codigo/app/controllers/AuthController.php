<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class AuthController
{
    /**
     * @return array{ok: bool, motivo: string, mensaje: string}
     */
    public static function autenticar(string $correo, string $password): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $correoLimpio = trim($correo);

        if ($correoLimpio === '' || $password === '') {
            return [
                'ok' => false,
                'motivo' => 'campos_vacios',
                'mensaje' => 'Ingresa tu correo y contraseña.'
            ];
        }

        $sql = 'SELECT u.id_usuario, u.nombre, u.correo_institucional, u.password_hash, u.activo, r.nombre AS rol
                FROM Usuarios u
                JOIN Roles r ON r.id_rol = u.id_rol
                WHERE u.correo_institucional = :correo
                LIMIT 1';

        $conexion = Conexion::conectar();
        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':correo', $correoLimpio, PDO::PARAM_STR);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario === false || !password_verify($password, (string) $usuario['password_hash'])) {
            return [
                'ok' => false,
                'motivo' => 'credenciales_invalidas',
                'mensaje' => 'Correo o contraseña incorrectos.'
            ];
        }

        if ((int) ($usuario['activo'] ?? 0) !== 1) {
            return [
                'ok' => false,
                'motivo' => 'cuenta_desactivada',
                'mensaje' => 'Tu cuenta está desactivada. Comunícate con el administrador.'
            ];
        }

        session_regenerate_id(true);

        $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];
        $_SESSION['nombre'] = (string) $usuario['nombre'];
        $_SESSION['correo'] = (string) $usuario['correo_institucional'];
        $_SESSION['rol'] = (string) $usuario['rol'];

        return [
            'ok' => true,
            'motivo' => 'autenticado',
            'mensaje' => 'Inicio de sesión exitoso.'
        ];
    }

    public static function login(string $correo, string $password): bool
    {
        return self::autenticar($correo, $password)['ok'];
    }
}