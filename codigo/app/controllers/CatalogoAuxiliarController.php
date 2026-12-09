<?php

require_once dirname(__DIR__) . '/models/Categoria.php';
require_once dirname(__DIR__) . '/models/Editorial.php';
require_once dirname(__DIR__) . '/models/Ubicacion.php';
require_once dirname(__DIR__) . '/models/Autor.php';

class CatalogoAuxiliarController
{
    public static function gestionar(): void
    {
        $mensaje = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $entidad = (string) ($_POST['entidad'] ?? '');
            $accion = (string) ($_POST['accion'] ?? '');
            $id = (int) ($_POST['id'] ?? 0);

            try {
                if ($entidad === 'categoria') {
                    $nombre = trim((string) ($_POST['nombre'] ?? ''));
                    if ($accion === 'crear' && $nombre !== '') {
                        Categoria::registrar($nombre);
                        $mensaje = 'Categoría registrada correctamente.';
                    } elseif ($accion === 'editar' && $id > 0 && $nombre !== '') {
                        Categoria::actualizar($id, $nombre);
                        $mensaje = 'Categoría actualizada correctamente.';
                    } elseif ($accion === 'borrar' && $id > 0) {
                        Categoria::borrar($id);
                        $mensaje = 'Categoría eliminada correctamente.';
                    }
                } elseif ($entidad === 'editorial') {
                    $nombre = trim((string) ($_POST['nombre'] ?? ''));
                    if ($accion === 'crear' && $nombre !== '') {
                        Editorial::registrar($nombre);
                        $mensaje = 'Editorial registrada correctamente.';
                    } elseif ($accion === 'editar' && $id > 0 && $nombre !== '') {
                        Editorial::actualizar($id, $nombre);
                        $mensaje = 'Editorial actualizada correctamente.';
                    } elseif ($accion === 'borrar' && $id > 0) {
                        Editorial::borrar($id);
                        $mensaje = 'Editorial eliminada correctamente.';
                    }
                } elseif ($entidad === 'ubicacion') {
                    $codigo = trim((string) ($_POST['codigo'] ?? ''));
                    $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
                    if ($accion === 'crear' && $codigo !== '' && $descripcion !== '') {
                        Ubicacion::registrar($codigo, $descripcion);
                        $mensaje = 'Ubicación registrada correctamente.';
                    } elseif ($accion === 'editar' && $id > 0 && $codigo !== '' && $descripcion !== '') {
                        Ubicacion::actualizar($id, $codigo, $descripcion);
                        $mensaje = 'Ubicación actualizada correctamente.';
                    } elseif ($accion === 'borrar' && $id > 0) {
                        Ubicacion::borrar($id);
                        $mensaje = 'Ubicación eliminada correctamente.';
                    }
                } elseif ($entidad === 'autor') {
                    $nombre = trim((string) ($_POST['nombre'] ?? ''));
                    if ($accion === 'crear' && $nombre !== '') {
                        Autor::registrar($nombre);
                        $mensaje = 'Autor registrado correctamente.';
                    } elseif ($accion === 'editar' && $id > 0 && $nombre !== '') {
                        Autor::actualizar($id, $nombre);
                        $mensaje = 'Autor actualizado correctamente.';
                    } elseif ($accion === 'borrar' && $id > 0) {
                        Autor::borrar($id);
                        $mensaje = 'Autor eliminado correctamente.';
                    }
                }
			} catch (PDOException $e) {
				 if ($e->getCode() === '23000') {
					 $error = ($accion ?? '') === 'borrar'
						 ? 'No se puede eliminar este registro porque ya está asignado a uno o más libros o ejemplares.'
						 : 'Ya existe un registro con ese nombre o código.';
				 } else {
					 $error = mensajeError($e);
				 }
			} catch (Throwable $e) {
				 $error = mensajeError($e);
			}
        }

        $categorias = Categoria::obtenerTodas();
        $editoriales = Editorial::obtenerTodas();
        $ubicaciones = Ubicacion::obtenerTodas();
        $autores = Autor::obtenerTodos();

        require dirname(__DIR__) . '/views/admin/catalogos/gestionar.php';
    }
}