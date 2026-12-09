<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REP-02 Préstamos vencidos | BiblioApp</title>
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

        input,
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
            background: var(--card);
        }

        input:focus,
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
            gap: 30px;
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

        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 18px;
            }

            .acciones {
                flex-direction: column;
            }

            .btn {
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
        <h1>📖 REP-02 Préstamos vencidos</h1>

        <p class="descripcion">
            Consulta los préstamos vencidos pendientes aplicando filtros por tipo de lector, categoría y días de atraso.
        </p>

        <?php if (!empty($error)): ?>
            <div class="sin-resultados">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="tipo_lector">Tipo de lector</label>
            <select id="tipo_lector" name="tipo_lector">
                <option value="todos" <?= ($_POST['tipo_lector'] ?? 'todos') === 'todos' ? 'selected' : '' ?>>
                    Todos
                </option>
                <option value="Alumno" <?= ($_POST['tipo_lector'] ?? '') === 'Alumno' ? 'selected' : '' ?>>
                    Alumnos
                </option>
                <option value="Docente" <?= ($_POST['tipo_lector'] ?? '') === 'Docente' ? 'selected' : '' ?>>
                    Maestros (Docentes)
                </option>
            </select>

            <label for="categoria">Categoría (opcional)</label>
            <select id="categoria" name="categoria">
                <option value="" <?= ($_POST['categoria'] ?? '') === '' ? 'selected' : '' ?>>
                    Todas
                </option>
                <?php foreach ($categorias as $cat): ?>
                    <option
                        value="<?= (int) $cat['id_categoria'] ?>"
                        <?= (string) ($_POST['categoria'] ?? '') === (string) $cat['id_categoria'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="dias_minimos">Mínimo de días de atraso *</label>
            <input
                type="number"
                id="dias_minimos"
                name="dias_minimos"
                min="1"
                step="1"
                value="<?= htmlspecialchars($_POST['dias_minimos'] ?? '1') ?>"
                required
            >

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
            <table>
                <thead>
                    <tr>
                        <th>Lector</th>
                        <th>Tipo perfil</th>
                        <th>Identificador institucional</th>
                        <th>Libro</th>
                        <th>Código ejemplar</th>
                        <th>Fecha vencimiento</th>
                        <th>Días de atraso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultado as $fila): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['lector']) ?></td>
                            <td><?= htmlspecialchars($fila['tipo_lector']) ?></td>
                            <td><?= htmlspecialchars($fila['identificador_institucional'] ?? '') ?></td>
                            <td><?= htmlspecialchars($fila['titulo']) ?></td>
                            <td><?= htmlspecialchars($fila['cod_inventario']) ?></td>
                            <td><?= htmlspecialchars($fila['fecha_vencimiento']) ?></td>
                            <td><?= (int) $fila['dias_atraso'] ?> días</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="totales">
                <div>Total de ejemplares vencidos: <strong><?= count($resultado) ?></strong></div>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
            <div class="sin-resultados">
                No se encontraron registros para los filtros seleccionados.
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>