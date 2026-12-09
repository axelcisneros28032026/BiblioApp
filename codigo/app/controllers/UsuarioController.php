<?php

require_once dirname(__DIR__) . '/models/Usuario.php';

class UsuarioController
{
    public static function procesarRegistro()
    {
        $resultado = [
            'error' => '',
            'mensaje' => ''
        ];

        if (session_status() !== PHP_SESSION_ACTIVE || ($_SESSION['rol'] ?? '') !== 'Administrador') {
            http_response_code(403);
            $resultado['error'] = 'No tienes permiso para realizar esta acción.';
            return $resultado;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $resultado;
        }

        $tipo = trim($_POST['tipo'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmarPassword = $_POST['confirmar_password'] ?? '';

        if (!in_array($tipo, ['Administrador', 'Alumno', 'Docente'])) {
            $resultado['error'] = 'Selecciona un tipo de usuario válido.';
            return $resultado;
        }

        if ($nombre === '' || mb_strlen($nombre) > 120) {
            $resultado['error'] = 'El nombre es obligatorio y no debe superar 120 caracteres.';
            return $resultado;
        }

        if ($correo === '' || mb_strlen($correo) > 120 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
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

        $datos = [
            'tipo' => $tipo,
            'nombre' => $nombre,
            'correo' => $correo,
            'password' => $password
        ];

        if ($tipo === 'Alumno') {
            $carrera = trim($_POST['carrera'] ?? '');
            $semestre = filter_var($_POST['semestre'] ?? null, FILTER_VALIDATE_INT);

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
        } elseif ($tipo === 'Docente') {
            $departamento = trim($_POST['departamento'] ?? '');

            if ($departamento === '' || mb_strlen($departamento) > 80) {
                $resultado['error'] = 'Ingresa un departamento válido.';
                return $resultado;
            }

            $datos['departamento'] = $departamento;
        }

        try {
            Usuario::registrar($datos);
            $resultado['mensaje'] = 'El usuario se registró correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $resultado['error'] = 'No se pudo registrar el usuario. Verifica que el correo institucional no esté registrado.';
            } else {
                error_log($e->getMessage());
                $resultado['error'] = 'Ocurrió un error al guardar el usuario.';
            }
        } catch (Exception $e) {
            error_log($e->getMessage());
            $resultado['error'] = 'Ocurrió un error al registrar el usuario.';
        }

        return $resultado;
    }

	public static function gestionar()
    {
        $busqueda = trim((string) ($_GET['q'] ?? ''));
        $usuarios = Usuario::obtenerTodos($busqueda);

        require dirname(__DIR__) . '/views/admin/usuarios/gestionar_usuarios.php';
    }

    public static function editar()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $usuario = Usuario::obtenerPorId($id);

        if (!$usuario) {
            exit('Usuario no encontrado.');
        }

        $mensaje = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Usuario::actualizar(
                    $id,
                    trim($_POST['nombre']),
                    trim($_POST['correo'])
                );

                $mensaje = 'Usuario actualizado correctamente.';
                $usuario = Usuario::obtenerPorId($id);
            } catch (Exception $e) {
                $error = mensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/usuarios/editar_usuario.php';
    }

    public static function eliminar()
    {
        $id = (int) ($_GET['id'] ?? 0);

        Usuario::desactivar($id);

        header('Location: index.php?pagina=usuarios');
        exit;
    }

    public static function toggleEstado()
    {
        $id = (int) ($_GET['id'] ?? 0);

        Usuario::cambiarEstado($id, (int)$_SESSION['id_usuario']);

        header('Location: index.php?pagina=gestionar_usuarios');
        exit;
    }

    public static function borrar()
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0 || $id === (int) ($_SESSION['id_usuario'] ?? 0)) {
            $_SESSION['error'] = 'No puedes eliminar tu propia cuenta mientras tienes sesión iniciada.';
            header('Location: index.php?pagina=gestionar_usuarios');
            exit;
        }

        try {
            Usuario::borrar($id);
            $_SESSION['mensaje'] = 'Usuario eliminado correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $_SESSION['error'] = 'No se puede eliminar este usuario porque tiene préstamos o devoluciones en el historial. Puedes desactivarlo en su lugar.';
            } else {
                error_log($e->getMessage());
                $_SESSION['error'] = 'Ocurrió un error al intentar eliminar el usuario.';
            }
        }

        header('Location: index.php?pagina=gestionar_usuarios');
        exit;
    }

    public static function perfil()
    {
        $usuario = Usuario::obtenerPerfil((int) $_SESSION['id_usuario']);

        require dirname(__DIR__) . '/views/perfil.php';
    }
}
