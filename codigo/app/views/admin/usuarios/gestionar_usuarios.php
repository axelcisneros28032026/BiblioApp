<?php
$mensajeFlash = (string) ($_SESSION['mensaje'] ?? '');
$errorFlash = (string) ($_SESSION['error'] ?? '');
unset($_SESSION['mensaje'], $_SESSION['error']);

$idSesionActual = (int) ($_SESSION['id_usuario'] ?? 0);
$usuariosLista = is_array($usuarios ?? null) ? $usuarios : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar usuarios | BiblioApp</title>
    <style>
        :root {
            --primary: #bf0000;
            --primary-dark: #800000;
            --success: #10B981;
            --danger: #DC2626;
            --bg: #F5F7FB;
            --card: #FFFFFF;
            --text: #1F2937;
            --text-light: #6B7280;
            --border: #E5E7EB;
        }

        body {
            margin: 0;
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        .card {
            background: var(--card);
            padding: 30px;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        h1 {
            margin: 0;
            color: var(--text);
        }

        .descripcion {
            color: var(--text-light);
            margin-top: 6px;
            margin-bottom: 0;
        }

        .acciones-superiores {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .mensaje {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid var(--success);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .error {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid var(--danger);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: #FFFFFF;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #6B7280;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }

        .btn-sm {
            padding: 7px 12px;
            font-size: 13px;
            border-radius: 8px;
        }

        .btn-outline {
            background: #FFFFFF;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: #F9FAFB;
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #991B1B;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-activo {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .badge-inactivo {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .cuenta-actual {
            color: var(--text-light);
            font-size: 13px;
            font-weight: 600;
        }

        .tabla-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            background: var(--card);
        }

        th {
            background: var(--primary);
            color: #FFFFFF;
            padding: 14px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:hover {
            background: #F8FAFC;
        }

        .acciones-fila {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .sin-datos {
            padding: 20px;
            text-align: center;
            color: var(--text-light);
            background: #F9FAFB;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-top: 20px;
        }
		
		.barra-busqueda {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .barra-busqueda input[type="text"] {
            flex: 1;
            min-width: 240px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
        }

        @media (max-width: 900px) {
            .container {
                padding: 20px;
            }

            .card {
                padding: 22px;
            }

            table {
                min-width: 760px;
            }
        }

        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 18px;
            }

            .acciones-superiores {
                width: 100%;
                flex-direction: column;
            }

            .acciones-superiores .btn {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="encabezado">
            <div>
                <h1>Gestionar usuarios</h1>
                <p class="descripcion">Administra cuentas, roles, estados y registros del sistema.</p>
            </div>
            <div class="acciones-superiores">
                <a href="index.php?pagina=registrar_usuario" class="btn">Registrar usuario</a>
                <a href="index.php?pagina=admin" class="btn btn-secondary">Volver</a>
            </div>
        </div>

        <?php if ($mensajeFlash !== ''): ?>
            <div class="mensaje">
                <?= htmlspecialchars($mensajeFlash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($errorFlash !== ''): ?>
            <div class="error">
                <?= htmlspecialchars($errorFlash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

		<form method="GET" action="index.php" class="barra-busqueda">
            <input type="hidden" name="pagina" value="gestionar_usuarios">
            <input
                type="text"
                name="q"
                value="<?= htmlspecialchars((string) ($busqueda ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Buscar por nombre o correo institucional..."
            >
            <button type="submit" class="btn">Buscar</button>
            <?php if (!empty($busqueda)): ?>
                <a href="index.php?pagina=gestionar_usuarios" class="btn btn-outline">Limpiar</a>
            <?php endif; ?>
        </form>
		
        <?php if (!empty($usuariosLista)): ?>
            <div class="tabla-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo institucional</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuariosLista as $u): ?>
                            <?php
                            $idFila = (int) ($u['id_usuario'] ?? 0);
                            $activo = (int) ($u['activo'] ?? 0) === 1;
                            $esPropiaCuenta = ($idFila === $idSesionActual);
                            ?>
                            <tr>
                                <td><?= $idFila ?></td>
                                <td><?= htmlspecialchars((string) ($u['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($u['correo_institucional'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($u['rol'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($activo): ?>
                                        <span class="badge badge-activo">Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactivo">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="acciones-fila">
                                        <a href="index.php?pagina=editar_usuario&id=<?= $idFila ?>" class="btn btn-sm btn-outline">
                                            Editar
                                        </a>

                                        <?php if (!$esPropiaCuenta): ?>
                                            <a href="index.php?pagina=toggle_usuario&id=<?= $idFila ?>" class="btn btn-sm">
                                                <?= $activo ? 'Desactivar' : 'Activar' ?>
                                            </a>
                                            <a
                                                href="index.php?pagina=borrar_usuario&id=<?= $idFila ?>"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Eliminar este usuario?');"
                                            >
                                                Eliminar
                                            </a>
                                        <?php else: ?>
                                            <span class="cuenta-actual">Cuenta actual</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="sin-datos">
                No hay usuarios registrados para mostrar.
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>