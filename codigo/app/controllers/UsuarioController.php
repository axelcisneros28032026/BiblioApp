
<?php

require_once dirname(__DIR__) . '/models/Usuario.php';

class UsuarioController
{
    public static function procesarRegistro(): array
    {
        $resultado = [
            'error' => '',
            'mensaje' => ''
        ];

        // Solo los administradores pueden registrar usuarios.
        if (
            session_status() !== PHP_SESSION_ACTIVE ||
            ($_SESSION['rol'] ?? '') !== 'Administrador'
        ) {
            http_response_code(403);
            $resultado['error'] = 'No tienes permiso para realizar esta acción.';
            return $resultado;
        }

        // No procesar solicitudes que no sean POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $resultado;
        }

        $tipo = trim($_POST['tipo'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmarPassword = $_POST['confirmar_password'] ?? '';

        // Validaciones generales.
        if (!in_array($tipo, ['Alumno', 'Docente'], true)) {
            $resultado['error'] = 'Selecciona un tipo de usuario válido.';
            return $resultado;
        }

        if ($nombre === '' || mb_strlen($nombre) > 120) {
            $resultado['error'] = 'El nombre es obligatorio y no debe superar 120 caracteres.';
            return $resultado;
        }

        if (
            $correo === '' ||
            mb_strlen($correo) > 120 ||
            !filter_var($correo, FILTER_VALIDATE_EMAIL)
        ) {
            $resultado['error'] = 'Ingresa un correo electrónico válido.';
            return $resultado;
        }

        if (strlen($password) < 8) {
            $resultado['error'] = 'La contraseña debe tener al menos 8 caracteres.';
            return $resultado;
        }

        if ($password !== $confirmarPassword) {
            $resultado['error'] = 'Las contraseñas no coinciden.';
            return $resultado;
        }

        // Validaciones específicas.
        $datos = [
            'tipo' => $tipo,
            'nombre' => $nombre,
            'correo' => $correo,
            'password' => $password
        ];

        if ($tipo === 'Alumno') {
            $carrera = trim($_POST['carrera'] ?? '');
            $semestre = filter_var(
                $_POST['semestre'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($carrera === '' || mb_strlen($carrera) > 80) {
                $resultado['error'] = 'Ingresa una carrera válida.';
                return $resultado;
            }

            if ($semestre === false || $semestre < 1 || $semestre > 12) {
                $resultado['error'] = 'El semestre debe estar entre 1 y 12.';
                return $resultado;
            }

            $datos['carrera'] = $carrera;
            $datos['semestre'] = $semestre;

        } else {
            $departamento = trim($_POST['departamento'] ?? '');

            if (
                $departamento === '' ||
                mb_strlen($departamento) > 80
            ) {
                $resultado['error'] = 'Ingresa un departamento válido.';
                return $resultado;
            }

            $datos['departamento'] = $departamento;
        }

        try {
            Usuario::registrar($datos);

            $resultado['mensaje'] = 'El usuario se registró correctamente.';

        } catch (PDOException $e) {
            // SQLSTATE 23000: violación de una restricción de integridad.
            if ($e->getCode() === '23000') {
                $resultado['error'] = 'No se pudo registrar el usuario. Verifica que el correo institucional no esté registrado.';
            } else {
                error_log($e->getMessage());
                $resultado['error'] = 'Ocurrió un error al guardar el usuario.';
            }

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $resultado['error'] = 'Ocurrió un error al registrar el usuario.';
        }

        return $resultado;
    }
}

