<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/models/Libro.php';
require_once dirname(__DIR__) . '/models/Categoria.php';
require_once dirname(__DIR__) . '/models/Editorial.php';
require_once dirname(__DIR__) . '/models/Autor.php';

class LibroController
{
    private static function normalizarPublicacion(mixed $valor): ?int
    {
        $raw = trim((string) ($valor ?? ''));

        if ($raw === '') {
            return null;
        }

        $anioActual = (int) date('Y');
        $anio = filter_var(
            $raw,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 0,
                    'max_range' => $anioActual
                ]
            ]
        );

        if ($anio === false) {
            throw new InvalidArgumentException(
                "El año de publicación debe ser un número entero entre 0 y {$anioActual}."
            );
        }

        return $anio;
    }

    public static function gestionar(): void
    {
        $libros = Libro::obtenerTodos();

        require dirname(__DIR__) . '/views/admin/libros/gestionar_libros.php';
    }

    public static function registrar(): void
    {
        $error = '';
        $mensaje = '';
        $categorias = Categoria::obtenerTodas();
        $editoriales = Editorial::obtenerTodas();
        $autores = Autor::obtenerTodos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $publicacion = self::normalizarPublicacion($_POST['publicacion'] ?? null);

                Libro::registrar([
                    'autores' => (array)($_POST['autores'] ?? []),
                    'titulo' => trim((string) ($_POST['titulo'] ?? '')),
                    'isbn' => trim((string) ($_POST['isbn'] ?? '')),
                    'edicion' => trim((string) ($_POST['edicion'] ?? '')),
                    'publicacion' => $publicacion,
                    'id_categoria' => (int) ($_POST['id_categoria'] ?? 0),
                    'id_editorial' => (int) ($_POST['id_editorial'] ?? 0)
                ]);

                $mensaje = 'Libro registrado correctamente.';
            } catch (PDOException $e) {
                $error = mensajeError($e);
            } catch (Throwable $e) {
                $error = mensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/libros/registrar_libro.php';
    }

    public static function editar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $libro = Libro::obtenerPorId($id);
        $autoresSeleccionados = Libro::obtenerAutores($id);

        if (!$libro) {
            exit('Libro no encontrado.');
        }

        $mensaje = '';
        $error = '';
        $categorias = Categoria::obtenerTodas();
        $editoriales = Editorial::obtenerTodas();
        $autores = Autor::obtenerTodos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $publicacion = self::normalizarPublicacion($_POST['publicacion'] ?? null);

                Libro::actualizar([
                    'id_libro' => $id,
                    'autores' => (array)($_POST['autores'] ?? []),
                    'titulo' => trim((string) ($_POST['titulo'] ?? '')),
                    'isbn' => trim((string) ($_POST['isbn'] ?? '')),
                    'edicion' => trim((string) ($_POST['edicion'] ?? '')),
                    'publicacion' => $publicacion,
                    'id_categoria' => (int) ($_POST['id_categoria'] ?? 0),
                    'id_editorial' => (int) ($_POST['id_editorial'] ?? 0)
                ]);

                $mensaje = 'Libro actualizado correctamente.';
                $libro = Libro::obtenerPorId($id);
        $autoresSeleccionados = Libro::obtenerAutores($id);
            } catch (Throwable $e) {
                $error = mensajeError($e);
            }
        }

        require dirname(__DIR__) . '/views/admin/libros/editar_libro.php';
    }

	public static function toggleEstado(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            exit('Libro no válido.');
        }

        try {
            Libro::toggleActivo($id);
            $_SESSION['mensaje'] = 'Estado del libro actualizado correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() === '45000') {
                $_SESSION['error'] = $e->errorInfo[2] ?? 'No se puede desactivar el libro porque tiene ejemplares con préstamos pendientes.';
            } else {
                error_log($e->getMessage());
                $_SESSION['error'] = 'Ocurrió un error al cambiar el estado del libro.';
            }
        }

        header('Location: index.php?pagina=gestionar_libros');
        exit;
    }

    public static function catalogo(): void
    {
        $libros = Libro::obtenerCatalogo();

        require dirname(__DIR__) . '/views/catalogo.php';
    }

    public static function borrar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            header('Location: index.php?pagina=gestionar_libros');
            exit;
        }

        try {
            Libro::borrar($id);
            $_SESSION['mensaje'] = 'Libro eliminado correctamente.';
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $_SESSION['error'] = 'No se puede eliminar este libro porque tiene ejemplares registrados. Desactívalo en su lugar.';
            } else {
                error_log($e->getMessage());
                $_SESSION['error'] = 'Ocurrió un error al intentar eliminar el libro.';
            }
        }

        header('Location: index.php?pagina=gestionar_libros');
        exit;
    }
}