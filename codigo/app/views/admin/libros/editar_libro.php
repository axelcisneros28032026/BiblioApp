<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Libro | BiblioApp</title>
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
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 20px;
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

<?php
$tituloValor = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['titulo'] ?? '')
    : ($libro['titulo'] ?? '');

$isbnValor = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['isbn'] ?? '')
    : ($libro['isbn'] ?? '');

$edicionValor = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['edicion'] ?? '')
    : ($libro['edicion'] ?? '');

$publicacionValor = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['publicacion'] ?? '')
    : ($libro['publicacion'] ?? '');

$categoriaValor = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['id_categoria'] ?? '')
    : ($libro['id_categoria'] ?? '');

$editorialValor = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['id_editorial'] ?? '')
    : ($libro['id_editorial'] ?? '');
?>

<div class="container">
    <div class="card">
        <h1>✏️ Editar Libro</h1>

        <p class="descripcion">
            Actualiza los datos del libro seleccionado en el catálogo.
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
            <label for="autores">Autor(es) *</label><select id="autores" name="autores[]" multiple required>
            <?php foreach($autores as $autor): ?><option value="<?= (int)$autor['id_autor'] ?>" <?= in_array($autor['id_autor'], $_POST['autores'] ?? ($autoresSeleccionados ?? [])) ? 'selected' : '' ?>><?= htmlspecialchars($autor['nombre'],ENT_QUOTES,'UTF-8') ?></option><?php endforeach; ?></select>
            <p>Selecciona uno o varios autores. Puedes crearlos en Catálogos auxiliares.</p>
            <label for="titulo">Título *</label>
            <input
                type="text"
                id="titulo"
                name="titulo"
                maxlength="200"
                value="<?= htmlspecialchars((string) $tituloValor, ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="isbn">ISBN</label>
            <input
                type="text"
                id="isbn"
                name="isbn"
                maxlength="17"
                value="<?= htmlspecialchars((string) $isbnValor, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="edicion">Edición</label>
            <input
                type="text"
                id="edicion"
                name="edicion"
                maxlength="30"
                value="<?= htmlspecialchars((string) $edicionValor, ENT_QUOTES, 'UTF-8') ?>"
            >

            <label for="publicacion">Año de publicación</label>
			<input
				type="number"
				id="publicacion"
				name="publicacion"
				min="0"
				max="<?= (int) date('Y') ?>"
				step="1"
				value="<?= htmlspecialchars((string) $publicacionValor, ENT_QUOTES, 'UTF-8') ?>"
			>

            <label for="id_categoria">Categoría *</label>
            <select id="id_categoria" name="id_categoria" required>
                <option value="">Selecciona una categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                    <?php $idCat = (int) $categoria['id_categoria']; ?>
                    <option
                        value="<?= $idCat ?>"
                        <?= (string) $categoriaValor === (string) $idCat ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($categoria['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="id_editorial">Editorial *</label>
            <select id="id_editorial" name="id_editorial" required>
                <option value="">Selecciona una editorial</option>
                <?php foreach ($editoriales as $editorial): ?>
                    <?php $idEd = (int) $editorial['id_editorial']; ?>
                    <option
                        value="<?= $idEd ?>"
                        <?= (string) $editorialValor === (string) $idEd ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($editorial['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="acciones">
                <button type="submit" class="btn">
                    Guardar cambios
                </button>
                <a href="index.php?pagina=gestionar_libros" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>