<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

class Conexion
{
    private static ?PDO $conexion = null;

    public static function conectar(): PDO
    {
        if (self::$conexion !== null) {
            return self::$conexion;
        }

        $host = trim((string) ($_ENV['DB_HOST'] ?? 'localhost'));
        $puerto = trim((string) ($_ENV['DB_PORT'] ?? '3306'));
        $base = trim((string) ($_ENV['DB_NAME'] ?? ''));
        $usuario = trim((string) ($_ENV['DB_USER'] ?? ''));
        $clave = (string) ($_ENV['DB_PASSWORD'] ?? '');

        if ($base === '' || $usuario === '') {
            throw new RuntimeException(
                'Faltan parámetros de conexión en el archivo .env.'
            );
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            $host,
            $puerto,
            $base
        );

        self::$conexion = new PDO(
            $dsn,
            $usuario,
            $clave,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );

        self::$conexion->exec('SET @actor = ' . (int) ($_SESSION['id_usuario'] ?? 0));
        return self::$conexion;
    }
}