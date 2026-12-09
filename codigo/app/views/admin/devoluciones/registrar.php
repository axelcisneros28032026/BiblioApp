<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar devolución | BiblioApp</title>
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
            padding: 30px;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        h1 {
            margin-top: 0;
            color: var(--text);
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text);
        }

        select,
        textarea {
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

        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(191, 0, 0, .1);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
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

        .info {
            background: #F9FAFB;
            border: 1px solid var(--border);
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: var(--text-light);
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 15px;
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
        <h1>&#8617; Registrar devolución</h1>

        <p class="descripcion">
            Registra devoluciones de ejemplares prestados.
        </p>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje">
                <?= htmlspecialchars((string) $mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <label for="buscar_devolucion">Buscar por folio, inventario o lector</label><input id="buscar_devolucion" type="search"><label for="id_detalle">Préstamo pendiente *</label>
            <select id="id_detalle" name="id_detalle" required>
                <option value="">Selecciona un préstamo</option>
                <?php foreach ($prestamos as $prestamo): ?>
                    <?php $idDetalle = (int) ($prestamo['id_detalle'] ?? 0); ?>
                    <option
                        value="<?= $idDetalle ?>"
                        <?= (string) ($_POST['id_detalle'] ?? '') === (string) $idDetalle ? 'selected' : '' ?>
                    >
                        Folio <?= (int)$prestamo['id_prestamo'] ?> | <?= htmlspecialchars((string) ($prestamo['cod_inventario'] ?? ''), ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars((string) ($prestamo['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?> | Lector: <?= htmlspecialchars((string) ($prestamo['nombre'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if (empty($prestamos)): ?>
                <div class="info">
                    No existen préstamos pendientes de devolución.
                </div>
            <?php endif; ?>

            <label for="estado">Condición final del ejemplar *</label><select id="estado" name="estado" required><option value="habilitado">Habilitado</option><option value="mantenimiento">Mantenimiento</option><option value="baja">Baja</option></select>
            <label for="observaciones">Observaciones</label>
            <textarea
                id="observaciones"
                name="observaciones"
                placeholder="Observaciones sobre la devolución (opcional)"
            ><?= htmlspecialchars((string) ($_POST['observaciones'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

            <div class="acciones">
                <button type="submit" class="btn" onclick="return confirm('¿Confirmar registro de devolución?');">
                    Registrar devolución
                </button>
                <a href="index.php?pagina=gestionar_prestamos" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </form>
    </div>
</div>

<script>document.getElementById('buscar_devolucion').addEventListener('input',function(){const q=this.value.toLowerCase();for(const o of document.getElementById('id_detalle').options){if(o.value){o.hidden=!o.textContent.toLowerCase().includes(q);o.disabled=o.hidden;}}});</script></body>
</html>