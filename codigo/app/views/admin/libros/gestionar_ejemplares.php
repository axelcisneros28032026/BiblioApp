<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Ejemplares | BiblioApp</title>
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
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        .card {
            background: var(--card);
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        h1 {
            margin: 0 0 10px 0;
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 25px;
        }

        .acciones-superiores {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn {
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            display: inline-block;
            font-size: 14px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .alerta {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .alerta-exito {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid var(--success);
        }

        .alerta-error {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid var(--danger);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card);
        }

        th {
            background: var(--primary);
            color: white;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
        }

        tr:hover {
            background: #f8fafc;
        }

        .estado-habilitado {
            color: #16A34A;
            font-weight: bold;
        }

        .estado-mantenimiento {
            color: #D97706;
            font-weight: bold;
        }

        .estado-baja {
            color: #DC2626;
            font-weight: bold;
        }

        .acciones {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .accion {
            text-decoration: none;
            font-size: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📚 Gestión de Ejemplares</h1>

        <p class="descripcion">
            Administra los ejemplares asociados al libro seleccionado.
        </p>

        <div class="acciones-superiores">
            <a href="index.php?pagina=gestionar_libros" class="btn">
                ⬅ Volver a libros
            </a>
            <a href="index.php?pagina=registrar_ejemplar&id_libro=<?= (int) $idLibro ?>" class="btn">
                ➕ Nuevo ejemplar
            </a>
        </div>

        <?php if (!empty($_SESSION['mensaje'])): ?>
            <div class="alerta alerta-exito">
                ✅ <?= htmlspecialchars($_SESSION['mensaje']) ?>
            </div>
            <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alerta alerta-error">
                ⚠️ <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Código inventario</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ejemplares)): ?>
                    <?php foreach ($ejemplares as $ejemplar): ?>
                        <tr>
                            <td><?= (int) $ejemplar['id_ejemplar'] ?></td>
                            <td><?= htmlspecialchars($ejemplar['cod_inventario']) ?></td>
                            <td><?= htmlspecialchars($ejemplar['ubicacion']) ?></td>
                            <td>
                                <?php if ($ejemplar['estado'] === 'habilitado'): ?>
                                    <span class="estado-habilitado">Habilitado</span>
                                <?php elseif ($ejemplar['estado'] === 'mantenimiento'): ?>
                                    <span class="estado-mantenimiento">Mantenimiento</span>
                                <?php else: ?>
                                    <span class="estado-baja">Baja</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="acciones">
                                    <a
                                        class="accion"
                                        href="index.php?pagina=editar_ejemplar&id=<?= (int) $ejemplar['id_ejemplar'] ?>"
                                        title="Editar"
                                    >
                                        ✏️
                                    </a>
                                    <a
                                        class="accion"
                                        href="index.php?pagina=eliminar_ejemplar&id=<?= (int) $ejemplar['id_ejemplar'] ?>"
                                        onclick="return confirm('¿Está seguro de que desea eliminar este ejemplar?');"
                                        title="Eliminar"
                                    >
                                        🗑️
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">
                            No hay ejemplares registrados para este libro.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>