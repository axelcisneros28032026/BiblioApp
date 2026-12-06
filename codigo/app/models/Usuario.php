
<?php

require_once dirname(__DIR__, 2) . '/config/conexion.php';

class Usuario
{
    public static function registrar(array $datos): void
    {
        $conexion = Conexion::conectar();

        try {
            $conexion->beginTransaction();

            // Obtener el ID del rol seleccionado.
            $consultaRol = $conexion->prepare(
                "SELECT id_rol
                 FROM Roles
                 WHERE nombre = :nombre
                 LIMIT 1"
            );

            $consultaRol->execute([
                'nombre' => $datos['tipo']
            ]);

            $rol = $consultaRol->fetch();

            if (!$rol || !in_array($datos['tipo'], ['Alumno', 'Docente'], true)) {
                throw new InvalidArgumentException(
                    'El tipo de usuario seleccionado no es válido.'
                );
            }

            // Registrar los datos generales del usuario.
            $sqlUsuario = "INSERT INTO Usuarios
                (id_rol, nombre, correo_institucional, password_hash)
                VALUES
                (:id_rol, :nombre, :correo, :password_hash)";

            $consultaUsuario = $conexion->prepare($sqlUsuario);

            $consultaUsuario->execute([
                'id_rol' => $rol['id_rol'],
                'nombre' => $datos['nombre'],
                'correo' => $datos['correo'],
                'password_hash' => password_hash(
                    $datos['password'],
                    PASSWORD_DEFAULT
                )
            ]);

            $idUsuario = (int) $conexion->lastInsertId();

            // Registrar la relación con la tabla Lectores.
            $consultaLector = $conexion->prepare(
                "INSERT INTO Lectores (id_usuario)
                 VALUES (:id_usuario)"
            );

            $consultaLector->execute([
                'id_usuario' => $idUsuario
            ]);

            $idLector = (int) $conexion->lastInsertId();

            // Registrar los datos específicos según el tipo.
            if ($datos['tipo'] === 'Alumno') {
                $consultaAlumno = $conexion->prepare(
                    "INSERT INTO Alumnos
                     (id_lector, carrera, semestre)
                     VALUES
                     (:id_lector, :carrera, :semestre)"
                );

                $consultaAlumno->execute([
                    'id_lector' => $idLector,
                    'carrera' => $datos['carrera'],
                    'semestre' => $datos['semestre']
                ]);
            } elseif ($datos['tipo'] === 'Docente') {
                $consultaDocente = $conexion->prepare(
                    "INSERT INTO Docentes
                     (id_lector, departamento)
                     VALUES
                     (:id_lector, :departamento)"
                );

                $consultaDocente->execute([
                    'id_lector' => $idLector,
                    'departamento' => $datos['departamento']
                ]);
            }

            $conexion->commit();

        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            throw $e;
        }
    }
}

