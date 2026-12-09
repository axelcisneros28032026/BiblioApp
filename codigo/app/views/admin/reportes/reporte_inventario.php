<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REP-03 Inventario | BiblioApp</title>
    <style>
        :root {
            --primary: #bf0000;
            --primary-dark: #800000;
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

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
        }

        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(191, 0, 0, .1);
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 20px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            font-size: 14px;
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

        .totales {
            margin-top: 20px;
            padding: 16px 20px;
            background: #F9FAFB;
            border: 1px solid var(--border);
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
        }

        .sin-resultados {
            margin-top: 25px;
            padding: 14px 18px;
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid var(--danger);
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📖 REP-03 Inventario de ejemplares</h1>

        <p class="descripcion">
            Consulta el estado operativo y disponibilidad actual de los ejemplares registrados.
        </p>

        <form method="POST">
            <label for="categoria">Categoría (opcional)</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option
                        value="<?= (int) $categoria['id_categoria'] ?>"
                        <?= (string) ($_POST['categoria'] ?? '') === (string) $categoria['id_categoria'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categoria['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="ubicacion">Ubicación (opcional)</label>
            <select id="ubicacion" name="ubicacion">
                <option value="">Todas</option>
                <?php foreach ($ubicaciones as $ubicacion): ?>
                    <option
                        value="<?= (int) $ubicacion['id_ubicacion'] ?>"
                        <?= (string) ($_POST['ubicacion'] ?? '') === (string) $ubicacion['id_ubicacion'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($ubicacion['codigo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="disponibilidad">Disponibilidad actual</label>
            <select id="disponibilidad" name="disponibilidad">
                <option value="todos" <?= ($_POST['disponibilidad'] ?? 'todos') === 'todos' ? 'selected' : '' ?>>
                    Todos
                </option>
                <option value="Disponible" <?= ($_POST['disponibilidad'] ?? '') === 'Disponible' ? 'selected' : '' ?>>
                    Disponibles
                </option>
                <option value="Prestado" <?= ($_POST['disponibilidad'] ?? '') === 'Prestado' ? 'selected' : '' ?>>
                    Prestados
                </option>
                <option value="Fuera de servicio" <?= ($_POST['disponibilidad'] ?? '') === 'Fuera de servicio' ? 'selected' : '' ?>>
                    Fuera de servicio
                </option>
            </select>

            <div class="acciones">
                <a href="index.php?pagina=reportes" class="btn btn-secondary">
                    Volver
                </a>
                <button type="submit" name="accion" value="consultar" class="btn">
                    Consultar
                </button>
                <button type="submit" name="accion" value="pdf" class="btn">
                    Generar PDF
                </button>
            </div>
        </form>

        <?php if (!empty($resultado)): ?>
            <?php
                $totalDisponibles = 0;
                $totalPrestados = 0;
                $totalFueraServicio = 0;

                foreach ($resultado as $fila) {
                    switch ($fila['disponibilidad']) {
                        case 'Disponible':
                            $totalDisponibles++;
                            break;
                        case 'Prestado':
                            $totalPrestados++;
                            break;
                        default:
                            $totalFueraServicio++;
                            break;
                    }
                }
            ?>

            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Ubicación</th>
                        <th>Condición operativa</th>
                        <th>Disponibilidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultado as $fila): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['cod_inventario']) ?></td>
                            <td><?= htmlspecialchars($fila['titulo']) ?></td>
                            <td><?= htmlspecialchars($fila['categoria']) ?></td>
                            <td><?= htmlspecialchars($fila['ubicacion']) ?></td>
                            <td><?= htmlspecialchars($fila['estado']) ?></td>
                            <td><?= htmlspecialchars($fila['disponibilidad']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="totales">
                <div>Total de ejemplares: <strong><?= count($resultado) ?></strong></div>
                <div>Disponibles: <strong><?= $totalDisponibles ?></strong></div>
                <div>Prestados: <strong><?= $totalPrestados ?></strong></div>
                <div>Fuera de servicio: <strong><?= $totalFueraServicio ?></strong></div>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <div class="sin-resultados">
                No se encontraron registros para los filtros seleccionados.
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>