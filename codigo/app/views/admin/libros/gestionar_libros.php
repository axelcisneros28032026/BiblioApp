<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Libros | BiblioApp</title>
    <style>
        :root {
            --primary: #bf0000;
            --primary-dark: #800000;
            --success: #10B981;
            --warning: #F59E0B;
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
            max-width: 1400px;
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

        h1 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 25px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .busqueda {
            flex: 1 1 320px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
            background: var(--card);
        }

        .busqueda:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(191, 0, 0, .1);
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

        .tabla-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card);
        }

        th {
            background: var(--primary);
            color: white;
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
            background: #f8fafc;
        }

        .estado-activo {
            color: var(--success);
            font-weight: 600;
        }

        .estado-inactivo {
            color: var(--danger);
            font-weight: 600;
        }

        .acciones-fila {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-sm {
            padding: 8px 12px;
            font-size: 13px;
            border-radius: 8px;
        }

        .btn-editar {
            background: #2563EB;
        }

        .btn-editar:hover {
            background: #1D4ED8;
        }

        .btn-ejemplares {
            background: #0F766E;
        }

        .btn-ejemplares:hover {
            background: #115E59;
        }

        .btn-toggle {
            background: var(--warning);
            color: #111827;
        }

        .btn-toggle:hover {
            background: #D97706;
        }

        .btn-borrar {
            background: var(--danger);
        }

        .btn-borrar:hover {
            background: #991B1B;
        }

        .btn-secondary {
            background: #6B7280;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        @media (max-width: 900px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            table {
                min-width: 900px;
            }
        }

        @media (max-width: 600px) {
            .card {
                padding: 18px;
            }

            .toolbar .btn {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }

            .acciones {
                flex-direction: column;
            }

            .acciones .btn {
                width: 100%;
                text-align: center;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>

<?php
$mensajeFlash = $_SESSION['mensaje'] ?? ($mensaje ?? '');
$errorFlash = $_SESSION['error'] ?? ($error ?? '');
unset($_SESSION['mensaje'], $_SESSION['error']);
?>

<div class="container">
    <div class="card">
        <h1>📚 Gestión de Libros</h1>

        <p class="descripcion">
            Administra el catálogo de libros, su año de publicación, estado y ejemplares.
        </p>

        <?php if (!empty($mensajeFlash)): ?>
            <div class="mensaje">
                <?= htmlspecialchars((string) $mensajeFlash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorFlash)): ?>
            <div class="error">
                <?= htmlspecialchars((string) $errorFlash, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="toolbar">
            <input
                type="text"
                id="buscar"
                class="busqueda"
                placeholder="Buscar por título, ISBN, publicación, categoría o editorial..."
                aria-label="Buscar libros"
            >

            <a href="index.php?pagina=registrar_libro" class="btn">
                + Registrar libro
            </a>
        </div>

        <div class="tabla-wrapper">
            <table id="tablaLibros">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>ISBN</th>
                        <th>Publicación</th>
                        <th>Categoría</th>
                        <th>Editorial</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($libros)): ?>
                        <?php foreach ($libros as $libro): ?>
                            <?php
                            $idLibro = (int) ($libro['id_libro'] ?? 0);
                            $activo = !empty($libro['activo']);
                            $isbnTexto = trim((string) ($libro['isbn'] ?? ''));
                            $publicacionTexto = !empty($libro['publicacion'])
                                ? (string) (int) $libro['publicacion']
                                : '—';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars((string) ($libro['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($isbnTexto !== '' ? $isbnTexto : 'Sin ISBN', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($publicacionTexto, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($libro['categoria'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($libro['editorial'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($activo): ?>
                                        <span class="estado-activo">Activo</span>
                                    <?php else: ?>
                                        <span class="estado-inactivo">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="acciones-fila">
                                        <a href="index.php?pagina=editar_libro&id=<?= $idLibro ?>" class="btn btn-sm btn-editar">
                                            Editar
                                        </a>
                                        <a href="index.php?pagina=gestionar_ejemplares&id_libro=<?= $idLibro ?>" class="btn btn-sm btn-ejemplares">
                                            Ejemplares
                                        </a>
                                        <a href="index.php?pagina=toggle_libro&id=<?= $idLibro ?>" class="btn btn-sm btn-toggle">
                                            <?= $activo ? 'Desactivar' : 'Activar' ?>
                                        </a>
                                        <a
                                            href="index.php?pagina=borrar_libro&id=<?= $idLibro ?>"
                                            class="btn btn-sm btn-borrar"
                                            onclick="return confirm('¿Seguro que deseas eliminar este libro?');"
                                        >
                                            Eliminar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7">
                                No hay libros registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="acciones">
            <a href="index.php?pagina=admin" class="btn btn-secondary">
                Volver al panel
            </a>
        </div>
    </div>
</div>

<script>
    const inputBuscar = document.getElementById('buscar');
    const filas = document.querySelectorAll('#tablaLibros tbody tr');

    function filtrarLibros() {
        const filtro = inputBuscar.value.toLowerCase().trim();

        filas.forEach((fila) => {
            if (fila.children.length === 1) {
                return;
            }

            const coincide = fila.textContent.toLowerCase().includes(filtro);
            fila.style.display = coincide ? '' : 'none';
        });
    }

    inputBuscar.addEventListener('input', filtrarLibros);
</script>

</body>
</html>