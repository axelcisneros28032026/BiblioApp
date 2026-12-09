<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de préstamos | BiblioApp</title>
    <style>
        :root {
            --primary: #bf0000;
            --primary-dark: #800000;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #DC2626;
            --bg: #F5F7FB;
            --card: #FFFFFF;
            --border: #E5E7EB;
            --text: #1F2937;
            --text-light: #6B7280;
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
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .busqueda {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 20px;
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
        }

        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
        }

        tr:hover {
            background: #f8fafc;
        }

        .estado-devuelto {
            color: var(--success);
            font-weight: 600;
        }

        .estado-pendiente {
            color: var(--warning);
            font-weight: 600;
        }

        .estado-vencido {
            color: var(--danger);
            font-weight: 600;
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            display: inline-block;
            background: #6B7280;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📋 Historial de préstamos</h1>

        <p class="descripcion">
            Consulta de préstamos y devoluciones realizadas.
        </p>

        <input
            type="text"
            id="buscarHistorial"
            class="busqueda"
            placeholder="Filtrar por lector, libro, inventario o estado (Pendiente, Vencido, Devuelto)..."
            aria-label="Filtrar historial de préstamos"
        >

        <div class="tabla-wrapper">
            <table id="tablaHistorial">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lector</th>
                        <th>Libro</th>
                        <th>Inventario</th>
                        <th>Préstamo</th>
                        <th>Vencimiento</th>
                        <th>Devolución</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($historial)): ?>
                        <?php $hoy = date('Y-m-d'); ?>
                        <?php foreach ($historial as $fila): ?>
                            <?php
                            $devuelto = !empty($fila['fecha_devolucion']);
                            $vencido = ($fila['estado_prestamo'] ?? '') === 'vencido';
                            ?>
                            <tr>
                                <td><?= (int) $fila['id_prestamo'] ?></td>
                                <td><?= htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fila['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fila['cod_inventario'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fila['fecha_prestamo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fila['fecha_vencimiento'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fila['fecha_devolucion'] ?: 'Pendiente', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($devuelto): ?>
                                        <span class="estado-devuelto">Devuelto</span>
                                    <?php elseif ($vencido): ?>
                                        <span class="estado-vencido">Vencido</span>
                                    <?php else: ?>
                                        <span class="estado-pendiente">Pendiente</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">
                                No hay movimientos de préstamos registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="acciones">
            <a href="index.php?pagina=gestionar_prestamos" class="btn-secondary">
                Volver
            </a>
        </div>
    </div>
</div>

<script>
    const inputHistorial = document.getElementById('buscarHistorial');
    const filasHistorial = document.querySelectorAll('#tablaHistorial tbody tr');

    inputHistorial.addEventListener('input', () => {
        const filtro = inputHistorial.value.toLowerCase().trim();
        filasHistorial.forEach((fila) => {
            if (fila.children.length === 1) return;
            fila.style.display = fila.textContent.toLowerCase().includes(filtro) ? '' : 'none';
        });
    });
</script>

</body>
</html>