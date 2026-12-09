<?php

require_once dirname(__DIR__) . '/models/Prestamo.php';
require_once dirname(__DIR__) . '/models/Usuario.php';

class PrestamoController
{
    private static function extraerMensajeError($e)
    {
        if ($e instanceof PDOException && isset($e->errorInfo[2]) && ($e->errorInfo[0] ?? '') == '45000') {
            return $e->errorInfo[2];
        }

        return 'No se pudo completar la operación solicitada. Verifica los datos e intenta nuevamente.';
    }

	public static function mostrarFormularioPrestamo()
    {
        $error = '';
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $idAdmin = Usuario::obtenerIdAdmin((int) $_SESSION['id_usuario']);

                Prestamo::registrar(
                    (int) ($_POST['id_lector'] ?? 0),
                    $idAdmin,
                    array_map('intval',(array)($_POST['id_ejemplares'] ?? [])),
                    trim((string) ($_POST['fecha_vencimiento'] ?? ''))
                );

                $mensaje = 'Préstamo registrado correctamente.';
            } catch (Exception $e) {
                $error = self::extraerMensajeError($e);
            }
        }

        $lectores = Prestamo::obtenerLectoresConResumen();
        $ejemplaresDisponibles = Prestamo::obtenerEjemplaresDisponibles();

        require dirname(__DIR__) . '/views/admin/prestamos/registrar.php';
    }

    public static function mostrarFormularioDevolucion()
    {
        $error = '';
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $idAdmin = Usuario::obtenerIdAdmin((int) $_SESSION['id_usuario']);

                Prestamo::devolver(
                    (int) $_POST['id_detalle'],
                    $idAdmin,
                    trim($_POST['observaciones'] ?? ''),
                    (string)($_POST['estado'] ?? '')
                );

                $mensaje = 'Devolución registrada correctamente.';
            } catch (Exception $e) {
                $error = self::extraerMensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/devoluciones/registrar.php';
    }

    public static function registrarDevolucion()
    {
        $mensaje = '';
        $error = '';
        $prestamos = Prestamo::obtenerPendientes();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $idAdmin = Usuario::obtenerIdAdmin((int) $_SESSION['id_usuario']);

                Prestamo::devolver(
                    (int) $_POST['id_detalle'],
                    $idAdmin,
                    trim($_POST['observaciones'] ?? ''),
                    (string)($_POST['estado'] ?? '')
                );

                $mensaje = 'Devolución registrada correctamente.';
                $prestamos = Prestamo::obtenerPendientes();
            } catch (Exception $e) {
                $error = self::extraerMensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/devoluciones/registrar.php';
    }

    public static function historial()
    {
        $historial = Prestamo::obtenerHistorial();

        require dirname(__DIR__) . '/views/admin/prestamos/historial.php';
    }

    public static function misPrestamos()
    {
        $prestamos = Prestamo::obtenerPorUsuario((int) $_SESSION['id_usuario']);

        require dirname(__DIR__) . '/views/mis_prestamos.php';
    }
}