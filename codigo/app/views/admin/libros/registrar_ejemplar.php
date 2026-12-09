<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Ejemplar | BiblioApp</title>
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

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 20px;
            box-sizing: border-box;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(191, 0, 0, .1);
        }

        .mensaje {
            color: var(--success);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .error {
            color: var(--danger);
            margin-bottom: 15px;
            font-weight: 600;
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            background: #6B7280;
            text-decoration: none;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📚 Registrar Ejemplar</h1>

        <p class="descripcion">
            Registra un nuevo ejemplar físico para este libro.
        </p>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id_libro" value="<?= (int) $idLibro ?>">

            <label for="cod_inventario">Código de inventario *</label>
            <input
                type="text"
                id="cod_inventario"
                name="cod_inventario"
                maxlength="30"
                required
            >

            <label for="id_ubicacion">Ubicación *</label>
            <select id="id_ubicacion" name="id_ubicacion" required>
                <option value="">Selecciona una ubicación</option>
                <?php foreach ($ubicaciones as $ubicacion): ?>
                    <option value="<?= (int) $ubicacion['id_ubicacion'] ?>">
                        <?= htmlspecialchars($ubicacion['codigo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="estado">Estado *</label>
            <select id="estado" name="estado" required>
                <option value="habilitado">Habilitado</option>
                <option value="mantenimiento">Mantenimiento</option>
                <option value="baja">Baja</option>
            </select>

            <div class="acciones">
                <button type="submit" class="btn">
                    Guardar ejemplar
                </button>
                <a href="index.php?pagina=gestionar_ejemplares&id_libro=<?= (int) $idLibro ?>" class="btn-secondary">
                    Volver
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>