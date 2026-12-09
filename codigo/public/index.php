<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

session_start();
require_once dirname(__DIR__) . '/config/errores.php';
set_exception_handler(function (Throwable $e): void {
 http_response_code(503);
 echo '<!doctype html><html lang="es"><meta charset="UTF-8"><title>BiblioApp</title><h1>No se pudo completar la operación</h1><p>'.htmlspecialchars(mensajeError($e),ENT_QUOTES,'UTF-8').'</p><a href="index.php">Volver al inicio</a></html>';
});

$baseDir = dirname(__DIR__);

require_once $baseDir . '/app/controllers/AuthController.php';
require_once $baseDir . '/app/controllers/UsuarioController.php';
require_once $baseDir . '/app/controllers/PrestamoController.php';
require_once $baseDir . '/app/controllers/LibroController.php';
require_once $baseDir . '/app/controllers/EjemplarController.php';
require_once $baseDir . '/app/controllers/ReporteController.php';
require_once $baseDir . '/app/controllers/CatalogoAuxiliarController.php';

function exigirSesion(): void
{
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: index.php');
        exit;
    }
}

function exigirAdministrador(): void
{
    exigirSesion();

    if (($_SESSION['rol'] ?? '') !== 'Administrador') {
        http_response_code(403);
        exit('No tienes permiso para acceder a este recurso.');
    }
}

$error = '';
$pagina = trim((string) ($_GET['pagina'] ?? ''));

// Cerrar sesión antes de validar el acceso a los paneles
if ($pagina === 'cerrar') {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $parametros['path'],
            $parametros['domain'],
            $parametros['secure'],
            $parametros['httponly']
        );
    }

    session_destroy();

    header('Location: index.php');
    exit;
}

// Rutas exclusivas de Administrador
switch ($pagina) {
    case 'registrar_usuario':
        exigirAdministrador();
        $resultado = UsuarioController::procesarRegistro();
        $error = $resultado['error'];
        $mensaje = $resultado['mensaje'];
        $nombre = $_SESSION['nombre'] ?? 'Administrador';
        require $baseDir . '/app/views/admin/usuarios/registrar.php';
        exit;

    case 'gestionar_usuarios':
        exigirAdministrador();
        UsuarioController::gestionar();
        exit;

    case 'editar_usuario':
        exigirAdministrador();
        UsuarioController::editar();
        exit;

    case 'toggle_usuario':
        exigirAdministrador();
        UsuarioController::toggleEstado();
        exit;

    case 'borrar_usuario':
        exigirAdministrador();
        UsuarioController::borrar();
        exit;

    case 'gestionar_prestamos':
        exigirAdministrador();
        require $baseDir . '/app/views/admin/prestamos/gestionar_prestamos.php';
        exit;

    case 'registrar_prestamo':
        exigirAdministrador();
        PrestamoController::mostrarFormularioPrestamo();
        exit;

    case 'registrar_devolucion':
        exigirAdministrador();
        PrestamoController::registrarDevolucion();
        exit;

    case 'historial_prestamos':
        exigirAdministrador();
        PrestamoController::historial();
        exit;

    case 'gestionar_libros':
        exigirAdministrador();
        LibroController::gestionar();
        exit;

    case 'registrar_libro':
        exigirAdministrador();
        LibroController::registrar();
        exit;

    case 'editar_libro':
        exigirAdministrador();
        LibroController::editar();
        exit;

    case 'toggle_libro':
        exigirAdministrador();
        LibroController::toggleEstado();
        exit;

    case 'borrar_libro':
        exigirAdministrador();
        LibroController::borrar();
        exit;

    case 'gestionar_ejemplares':
        exigirAdministrador();
        EjemplarController::gestionar();
        exit;

    case 'registrar_ejemplar':
        exigirAdministrador();
        EjemplarController::registrar();
        exit;

    case 'editar_ejemplar':
        exigirAdministrador();
        EjemplarController::editar();
        exit;
		
	case 'eliminar_ejemplar':
    case 'borrar_ejemplar':
        exigirAdministrador();
        EjemplarController::borrar();
        exit;

    case 'catalogos_auxiliares':
        exigirAdministrador();
        CatalogoAuxiliarController::gestionar();
        exit;

    case 'reportes':
        exigirAdministrador();
        ReporteController::index();
        exit;

    case 'reporte_inventario':
        exigirAdministrador();
        ReporteController::inventario();
        exit;

    case 'reporte_prestamos':
        exigirAdministrador();
        ReporteController::prestamos();
        exit;

    case 'reporte_vencidos':
        exigirAdministrador();
        ReporteController::vencidos();
        exit;

    case 'reporte_populares':
        exigirAdministrador();
        ReporteController::populares();
        exit;

    // Rutas compartidas para usuarios autenticados
    case 'catalogo_libros':
        exigirSesion();
        LibroController::catalogo();
        exit;

    case 'mis_prestamos':
        exigirSesion();
        PrestamoController::misPrestamos();
        exit;

    case 'mi_perfil':
        exigirSesion();
        UsuarioController::perfil();
        exit;
}

// Procesar el formulario de inicio de sesión
if ($pagina === '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim((string) ($_POST['correo'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    try {
        $resultadoLogin = AuthController::autenticar($correo, $password);

        if ($resultadoLogin['ok']) {
            $rutasRol = [
                'Administrador' => 'admin',
                'Alumno' => 'alumno',
                'Docente' => 'docente'
            ];

            $rol = (string) ($_SESSION['rol'] ?? '');

            if (isset($rutasRol[$rol])) {
                header('Location: index.php?pagina=' . $rutasRol[$rol]);
                exit;
            }

            $_SESSION = [];
            session_destroy();
            $error = 'El rol de usuario no es válido.';
        } else {
            $error = $resultadoLogin['mensaje'];
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $error = 'No fue posible iniciar sesión. Intenta más tarde.';
    }
}

// Mostrar el panel correspondiente al usuario autenticado
if (isset($_SESSION['id_usuario'])) {
    $rol = $_SESSION['rol'] ?? '';

    $panelesPorRol = [
        'Administrador' => ['pagina' => 'admin', 'vista' => '/app/views/admin/dashboard.php'],
        'Alumno' => ['pagina' => 'alumno', 'vista' => '/app/views/alumno/dashboard.php'],
        'Docente' => ['pagina' => 'docente', 'vista' => '/app/views/docente/dashboard.php']
    ];

    if ($pagina === '' && isset($panelesPorRol[$rol])) {
        header('Location: index.php?pagina=' . $panelesPorRol[$rol]['pagina']);
        exit;
    }

    if (isset($panelesPorRol[$rol]) && $panelesPorRol[$rol]['pagina'] === $pagina) {
        $nombre = $_SESSION['nombre'] ?? 'Usuario';
        require $baseDir . $panelesPorRol[$rol]['vista'];
        exit;
    }

    http_response_code(403);
    exit('No tienes permiso para acceder a este panel.');
}

// Si se solicita un panel sin iniciar sesión, redirigir al login
if (in_array($pagina, ['admin', 'alumno', 'docente'], true)) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | BiblioApp</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<main class="contenedor">
    <div class="encabezado-login">
        <img src="assets/img/appIcon.svg" alt="BiblioApp" class="logo">
        <h1>BiblioApp</h1>
        <p>Iniciar sesión</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <label for="correo">Correo institucional</label>
        <input
            type="email"
            id="correo"
            name="correo"
            value="<?= htmlspecialchars($correo ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
            autocomplete="username"
        >

        <label for="password">Contraseña</label>
        <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
        >

        <button type="submit">Ingresar</button>
    </form>
</main>

</body>
</html>