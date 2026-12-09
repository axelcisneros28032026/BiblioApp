<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Préstamos | BiblioApp</title>
    <style>
        :root {
            --primary: #00BFBF;
            --primary-dark: #008B8B;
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
            max-width: 1300px;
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

        .estado-activo {
            color: var(--warning);
            font-weight: 600;
        }

        .estado-devuelto {
            color: var(--success);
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
            transition: .3s;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }

        @media (max-width: 900px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📖 Mis Préstamos</h1>

        <p class="descripcion">
            Revisa tus préstamos activos, historial y fechas de devolución.
        </p>

        <div class="tabla-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Libro</th>
                        <th>Inventario</th>
                        <th>Fecha préstamo</th>
                        <th>Fecha vencimiento</th>
                        <th>Fecha devolución</th>
                        <th>Estado</th>
                    </tr>
                </thead>
				<tbody>
                    <?php if (!empty($prestamos)): ?>
                        <?php $hoy = date('Y-m-d'); ?>
                        <?php foreach ($prestamos as $prestamo): ?>
                            <?php
                            $devuelto = !empty($prestamo['fecha_devolucion']);
                            $vencido = ($prestamo['estado_prestamo'] ?? '') === 'vencido';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($prestamo['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($prestamo['cod_inventario'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($prestamo['fecha_prestamo'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($prestamo['fecha_vencimiento'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($devuelto ? $prestamo['fecha_devolucion'] : 'Pendiente', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($devuelto): ?>
                                        <span class="estado-devuelto">Devuelto</span>
                                    <?php elseif ($vencido): ?>
                                        <span class="estado-vencido">Vencido</span>
                                    <?php else: ?>
                                        <span class="estado-activo">Pendiente</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                No tienes préstamos registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="acciones">
            <a href="javascript:history.back()" class="btn-secondary">
                Volver
            </a>
        </div>
    </div>
</div>

</body>
</html>