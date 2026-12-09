<?php

require_once dirname(__DIR__) . '/models/Ejemplar.php';
require_once dirname(__DIR__) . '/models/Ubicacion.php';
require_once dirname(__DIR__) . '/models/Libro.php';

class EjemplarController
{
    public static function gestionar()
    {
        $idLibro = (int) ($_GET['id_libro'] ?? 0);
        $ejemplares = Ejemplar::obtenerPorLibro($idLibro);

        require dirname(__DIR__) . '/views/admin/libros/gestionar_ejemplares.php';
    }

	public static function registrar()
    {
        $idLibro = (int) ($_GET['id_libro'] ?? 0);
        $mensaje = '';
        $error = '';
        $ubicaciones = Ubicacion::obtenerTodas();
        $libros = Libro::obtenerTodos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Ejemplar::registrar([
                    'id_libro' => $idLibro,
                    'id_ubicacion' => $_POST['id_ubicacion'],
                    'cod_inventario' => trim($_POST['cod_inventario']),
                    'estado' => $_POST['estado']
                ]);

                $mensaje = 'Ejemplar registrado correctamente.';
            } catch (PDOException $e) {
                $error = mensajeError($e);
            } catch (Exception $e) {
                $error = mensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/libros/registrar_ejemplar.php';
    }

    public static function editar()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $ejemplar = Ejemplar::obtenerPorId($id);

        if (!$ejemplar) {
            exit('Ejemplar no encontrado.');
        }

        $mensaje = '';
        $error = '';
        $ubicaciones = Ubicacion::obtenerTodas();
        $libros = Libro::obtenerTodos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Ejemplar::actualizar([
                    'id_ejemplar' => $id,
                    'id_libro' => (int)($_POST['id_libro'] ?? $ejemplar['id_libro']),
                    'id_ubicacion' => $_POST['id_ubicacion'],
                    'cod_inventario' => trim($_POST['cod_inventario']),
                    'estado' => $_POST['estado']
                ]);

                $mensaje = 'Ejemplar actualizado correctamente.';
                $ejemplar = Ejemplar::obtenerPorId($id);
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'Ya existe otro ejemplar con ese código de inventario.';
                } elseif ($e->getCode() === '45000') {
                    $error = $e->errorInfo[2] ?? 'No se puede modificar el libro asociado a este ejemplar.';
                } else {
                    error_log($e->getMessage());
                    $error = 'Ocurrió un error al actualizar el ejemplar.';
                }
            } catch (Exception $e) {
                $error = mensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/libros/editar_ejemplar.php';
    }

    public static function eliminar()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $ejemplar = Ejemplar::obtenerPorId($id);

        if (!$ejemplar) {
            exit('Ejemplar no encontrado.');
        }

        $idLibro = $ejemplar['id_libro'];
        Ejemplar::eliminar($id);

        header('Location: index.php?pagina=gestionar_ejemplares&id_libro=' . $idLibro);
        exit;
    }

    public static function borrar()
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            header('Location: index.php?pagina=gestionar_ejemplares');
            exit;
        }

        try {
            Ejemplar::borrar($id);
            $_SESSION['mensaje'] = 'Ejemplar eliminado correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() == '23000') {
                $_SESSION['error'] = 'No se puede eliminar este ejemplar porque tiene historial de préstamos. Cámbialo a estado "baja" en su lugar.';
            } else {
                error_log($e->getMessage());
                $_SESSION['error'] = 'Ocurrió un error al intentar eliminar el ejemplar.';
            }
        }

        header('Location: index.php?pagina=gestionar_ejemplares');
        exit;
    }
}