<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REP-01 Préstamos realizados | BiblioApp</title>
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

        .tabla-wrapper {
            width: 100%;
            overflow-x: auto;
            margin-top: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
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

        @media (max-width: 900px) {
            .container {
                padding: 20px;
            }

            .card {
                padding: 22px;
            }

            table {
                min-width: 820px;
            }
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
        <h1>📖 REP-01 Préstamos realizados</h1>

        <p class="descripcion">
            Consulta préstamos realizados en un periodo específico.
        </p>

        <?php if (!empty($error)): ?>
            <div class="sin-resultados">
                <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="fecha_inicial">Fecha inicial *</label>
            <input
                type="date"
                id="fecha_inicial"
                name="fecha_inicial"
                value="<?= htmlspecialchars((string) ($_POST['fecha_inicial'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="fecha_final">Fecha final *</label>
            <input
                type="date"
                id="fecha_final"
                name="fecha_final"
                value="<?= htmlspecialchars((string) ($_POST['fecha_final'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="tipo_lector">Tipo de lector</label>
            <?php $tipoLectorActual = (string) ($_POST['tipo_lector'] ?? 'todos'); ?>
            <select id="tipo_lector" name="tipo_lector">
                <option value="todos" <?= $tipoLectorActual === 'todos' ? 'selected' : '' ?>>
                    Todos
                </option>
                <option value="Alumno" <?= $tipoLectorActual === 'Alumno' ? 'selected' : '' ?>>
                    Alumnos
                </option>
                <option value="Docente" <?= $tipoLectorActual === 'Docente' ? 'selected' : '' ?>>
                    Maestros (Docentes)
                </option>
            </select>

            <label for="id_lector">Lector específico (opcional)</label>
            <?php $idLectorActual = (string) ($_POST['id_lector'] ?? ''); ?>
            <select id="id_lector" name="id_lector">
                <option value="" data-tipo="todos">-- Todos los lectores --</option>
                <?php if (!empty($lectores)): ?>
                    <?php foreach ($lectores as $lec): ?>
                        <?php
                        $idLector = (int) ($lec['id_lector'] ?? 0);
                        $tipoLector = (string) ($lec['tipo_lector'] ?? '');
                        $textoLector = (string) ($lec['nombre'] ?? '')
                            . ' (' . $tipoLector
                            . ' - ' . (string) ($lec['correo_institucional'] ?? '') . ')';
                        ?>
                        <option
                            value="<?= $idLector ?>"
                            data-tipo="<?= htmlspecialchars($tipoLector, ENT_QUOTES, 'UTF-8') ?>"
                            <?= $idLectorActual === (string) $idLector ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($textoLector, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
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
                $foliosUnicos = array_unique(array_column($resultado, 'id_prestamo'));
                $totalPrestamos = count($foliosUnicos);
                $totalEjemplares = count($resultado);
            ?>

            <div class="tabla-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha préstamo</th>
                            <th>Lector</th>
                            <th>Tipo perfil</th>
                            <th>Identificador institucional</th>
                            <th>Administrador</th>
                            <th>Libro</th>
                            <th>Código ejemplar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultado as $fila): ?>
                            <tr>
                                <td><?= (int) ($fila['id_prestamo'] ?? 0) ?></td>
                                <td><?= htmlspecialchars((string) ($fila['fecha_prestamo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($fila['lector'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($fila['tipo_lector'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($fila['identificador_institucional'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($fila['administrador'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($fila['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($fila['cod_inventario'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="totales">
                <div>Total de préstamos realizados: <strong><?= $totalPrestamos ?></strong></div>
                <div>Total de ejemplares prestados: <strong><?= $totalEjemplares ?></strong></div>
            </div>
        <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)): ?>
            <div class="sin-resultados">
                No se encontraron registros para los filtros seleccionados.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    const selectTipoLector = document.getElementById('tipo_lector');
    const selectLector = document.getElementById('id_lector');
    const opcionesLector = Array.from(selectLector.querySelectorAll('option'));

    function filtrarLectoresPorTipo(limpiarSeleccionSiNoCoincide = false) {
        const tipoSeleccionado = selectTipoLector.value;

        opcionesLector.forEach((opcion) => {
            if (opcion.value === '') {
                opcion.hidden = false;
                opcion.disabled = false;
                return;
            }

            const coincide = tipoSeleccionado === 'todos' || opcion.dataset.tipo === tipoSeleccionado;
            opcion.hidden = !coincide;
            opcion.disabled = !coincide;
        });

        if (limpiarSeleccionSiNoCoincide && selectLector.value !== '') {
            const opcionActual = selectLector.selectedOptions[0];
            if (!opcionActual || opcionActual.disabled) {
                selectLector.value = '';
            }
        }
    }

    selectTipoLector.addEventListener('change', () => filtrarLectoresPorTipo(true));
    filtrarLectoresPorTipo(false);
</script>

</body>
</html>