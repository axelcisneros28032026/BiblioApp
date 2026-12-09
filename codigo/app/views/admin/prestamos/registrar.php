<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Préstamo | BiblioApp</title>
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
            max-width: 900px;
            margin: auto;
            padding: 30px;
        }

        .card {
            background: var(--card);
            border-radius: 18px;
            padding: 30px;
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

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 16px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
            background: var(--card);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(191, 0, 0, .1);
        }

        .ficha-lector {
            display: none;
            background: #F9FAFB;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .ficha-lector.activa {
            display: block;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-ok {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .badge-inactivo {
            background: #FEF2F2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            background: var(--primary);
            color: white;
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
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📖 Registrar Préstamo</h1>

        <p class="descripcion">
            Localiza al lector, verifica su estado y préstamos pendientes, y selecciona el ejemplar disponible.
        </p>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="buscar_lector">Buscar lector por nombre o correo institucional</label>
            <input
                type="text"
                id="buscar_lector"
                placeholder="Escribe nombre o correo (ej. alumno@biblioapp.edu.mx)..."
                autocomplete="off"
            >

            <label for="id_lector">Lector *</label>
            <select id="id_lector" name="id_lector" required>
                <option value="">-- Selecciona un lector --</option>
                <?php foreach ($lectores as $lec): ?>
                    <?php
                    $activo = (int) ($lec['activo'] ?? 0) === 1;
                    $rol = (string) ($lec['rol'] ?? '');
                    $academico = $rol === 'Alumno'
                        ? (($lec['carrera'] ?? '') . ' - Semestre ' . ($lec['semestre'] ?? ''))
                        : ($lec['departamento'] ?? '');
                    ?>
                    <option
                        value="<?= (int) $lec['id_lector'] ?>"
                        data-nombre="<?= htmlspecialchars((string) $lec['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                        data-correo="<?= htmlspecialchars((string) $lec['correo_institucional'], ENT_QUOTES, 'UTF-8') ?>"
                        data-rol="<?= htmlspecialchars($rol, ENT_QUOTES, 'UTF-8') ?>"
                        data-academico="<?= htmlspecialchars($academico, ENT_QUOTES, 'UTF-8') ?>"
                        data-activo="<?= $activo ? '1' : '0' ?>"
                        data-pendientes="<?= (int) ($lec['pendientes'] ?? 0) ?>"
                        data-detalle="<?= htmlspecialchars((string) ($lec['detalle_pendientes'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <?= htmlspecialchars((string) $lec['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        (<?= htmlspecialchars((string) $lec['correo_institucional'], ENT_QUOTES, 'UTF-8') ?>)
                        <?= $activo ? '' : ' [INACTIVO]' ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div id="fichaLector" class="ficha-lector"></div>

            <label for="buscar_ejemplar">Buscar ejemplar disponible (código o título)</label>
            <input
                type="text"
                id="buscar_ejemplar"
                placeholder="Filtrar por código de inventario o título..."
                autocomplete="off"
            >

            <label for="id_ejemplar">Ejemplares disponibles * (selección múltiple)</label>
            <select id="id_ejemplar" name="id_ejemplares[]" multiple required>
                <option value="">-- Selecciona un ejemplar disponible --</option>
                <?php foreach ($ejemplaresDisponibles as $ej): ?>
                    <option value="<?= (int) $ej['id_ejemplar'] ?>">
                        [<?= htmlspecialchars((string) $ej['cod_inventario'], ENT_QUOTES, 'UTF-8') ?>]
                        <?= htmlspecialchars((string) $ej['titulo'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <p>Selecciona varios ejemplares con Ctrl o Cmd. Todos tendrán la fecha indicada; la operación se guarda completa o se revierte completa.</p><label for="fecha_vencimiento">Fecha de vencimiento de los ejemplares *</label>
            <input
                type="date"
                id="fecha_vencimiento"
                name="fecha_vencimiento"
                min="<?= date('Y-m-d') ?>"
                required
            >

            <div class="acciones">
                <button type="submit" class="btn">
                    Registrar préstamo
                </button>
                <a href="index.php?pagina=gestionar_prestamos" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const inputLector = document.getElementById('buscar_lector');
    const selectLector = document.getElementById('id_lector');
    const fichaLector = document.getElementById('fichaLector');

    const inputEjemplar = document.getElementById('buscar_ejemplar');
    const selectEjemplar = document.getElementById('id_ejemplar');

    function filtrarSelect(input, select) {
        const filtro = input.value.toLowerCase().trim();
        Array.from(select.options).forEach((opt, idx) => {
            if (idx === 0) return;
            const visible = opt.textContent.toLowerCase().includes(filtro);
            opt.hidden = !visible;
            opt.disabled = !visible;
        });
    }

    function escapar(valor) { return String(valor ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
    function actualizarFichaLector() {
        const opt = selectLector.options[selectLector.selectedIndex];
        if (!opt || !opt.value) {
            fichaLector.classList.remove('activa');
            fichaLector.innerHTML = '';
            return;
        }

        const esActivo = opt.dataset.activo === '1';
        const pendientes = parseInt(opt.dataset.pendientes || '0', 10);
        const detalle = escapar(opt.dataset.detalle || '');

        const badge = esActivo
            ? '<span class="badge badge-ok">Cuenta activa</span>'
            : '<span class="badge badge-inactivo">Cuenta inactiva (no autorizada para préstamo)</span>';

        const textoPendientes = pendientes > 0
            ? `<strong>${pendientes} préstamo(s) pendiente(s):</strong> ${detalle}`
            : 'Sin préstamos pendientes actualmente.';

        fichaLector.innerHTML = `
            <div><strong>${escapar(opt.dataset.nombre)}</strong> — ${escapar(opt.dataset.correo)} ${badge}</div>
            <div><strong>Perfil:</strong> ${escapar(opt.dataset.rol)} (${escapar(opt.dataset.academico)})</div>
            <div>${textoPendientes}</div>
        `;
        fichaLector.classList.add('activa');
    }

    inputLector.addEventListener('input', () => filtrarSelect(inputLector, selectLector));
    selectLector.addEventListener('change', actualizarFichaLector);
    inputEjemplar.addEventListener('input', () => filtrarSelect(inputEjemplar, selectEjemplar));
</script>

</body>
</html>