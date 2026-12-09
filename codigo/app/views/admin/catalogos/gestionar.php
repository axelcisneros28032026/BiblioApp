<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogos Auxiliares | BiblioApp</title>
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
            max-width: 1300px;
            margin: auto;
            padding: 30px;
        }

        .card {
            background: var(--card);
            border-radius: 18px;
            padding: 25px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
            margin-bottom: 25px;
        }

        h1, h2 {
            margin-top: 0;
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 20px;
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

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(520px, 1fr));
            gap: 25px;
        }

        .form-inline {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        input {
            flex: 1;
            min-width: 140px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--primary);
            color: white;
            padding: 10px 12px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border);
        }

        .btn {
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            background: var(--primary);
            color: white;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #991B1B;
        }

        .btn-secondary {
            background: #6B7280;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }

        .celda-acciones {
            display: flex;
            gap: 8px;
            align-items: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>🗂️ Catálogos Auxiliares</h1>
        <p class="descripcion">
            Administra categorías, editoriales, ubicaciones físicas y autores del acervo.
        </p>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <a href="index.php?pagina=admin" class="btn btn-secondary">⬅ Volver al panel</a>
    </div>

    <div class="grid-2">
        <!-- CATEGORÍAS -->
        <div class="card">
            <h2>🏷️ Categorías</h2>
            <form method="POST" class="form-inline">
                <input type="hidden" name="entidad" value="categoria">
                <input type="hidden" name="accion" value="crear">
                <input type="text" name="nombre" placeholder="Nueva categoría..." required>
                <button type="submit" class="btn">Agregar</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td>
                                <form method="POST" class="celda-acciones">
                                    <input type="hidden" name="entidad" value="categoria">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="id" value="<?= (int) $cat['id_categoria'] ?>">
                                    <input type="text" name="nombre" value="<?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <button type="submit" class="btn">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                    <input type="hidden" name="entidad" value="categoria">
                                    <input type="hidden" name="accion" value="borrar">
                                    <input type="hidden" name="id" value="<?= (int) $cat['id_categoria'] ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- EDITORIALES -->
        <div class="card">
            <h2>🏢 Editoriales</h2>
            <form method="POST" class="form-inline">
                <input type="hidden" name="entidad" value="editorial">
                <input type="hidden" name="accion" value="crear">
                <input type="text" name="nombre" placeholder="Nueva editorial..." required>
                <button type="submit" class="btn">Agregar</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($editoriales as $ed): ?>
                        <tr>
                            <td>
                                <form method="POST" class="celda-acciones">
                                    <input type="hidden" name="entidad" value="editorial">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="id" value="<?= (int) $ed['id_editorial'] ?>">
                                    <input type="text" name="nombre" value="<?= htmlspecialchars($ed['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <button type="submit" class="btn">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('¿Eliminar esta editorial?');">
                                    <input type="hidden" name="entidad" value="editorial">
                                    <input type="hidden" name="accion" value="borrar">
                                    <input type="hidden" name="id" value="<?= (int) $ed['id_editorial'] ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- UBICACIONES -->
        <div class="card">
            <h2>📍 Ubicaciones Físicas</h2>
            <form method="POST" class="form-inline">
                <input type="hidden" name="entidad" value="ubicacion">
                <input type="hidden" name="accion" value="crear">
                <input type="text" name="codigo" placeholder="Código (ej. EST-A1)" required>
                <input type="text" name="descripcion" placeholder="Descripción (ej. Pasillo A, Estante 1)" required>
                <button type="submit" class="btn">Agregar</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Código y Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ubicaciones as $ub): ?>
                        <tr>
                            <td>
                                <form method="POST" class="celda-acciones">
                                    <input type="hidden" name="entidad" value="ubicacion">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="id" value="<?= (int) $ub['id_ubicacion'] ?>">
                                    <input type="text" name="codigo" value="<?= htmlspecialchars($ub['codigo'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <input type="text" name="descripcion" value="<?= htmlspecialchars($ub['descripcion'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <button type="submit" class="btn">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('¿Eliminar esta ubicación?');">
                                    <input type="hidden" name="entidad" value="ubicacion">
                                    <input type="hidden" name="accion" value="borrar">
                                    <input type="hidden" name="id" value="<?= (int) $ub['id_ubicacion'] ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- AUTORES -->
        <div class="card">
            <h2>✍️ Autores</h2>
            <form method="POST" class="form-inline">
                <input type="hidden" name="entidad" value="autor">
                <input type="hidden" name="accion" value="crear">
                <input type="text" name="nombre" placeholder="Nombre del autor..." required>
                <button type="submit" class="btn">Agregar</button>
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($autores as $au): ?>
                        <tr>
                            <td>
                                <form method="POST" class="celda-acciones">
                                    <input type="hidden" name="entidad" value="autor">
                                    <input type="hidden" name="accion" value="editar">
                                    <input type="hidden" name="id" value="<?= (int) $au['id_autor'] ?>">
                                    <input type="text" name="nombre" value="<?= htmlspecialchars($au['nombre'], ENT_QUOTES, 'UTF-8') ?>" required>
                                    <button type="submit" class="btn">Guardar</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('¿Eliminar este autor?');">
                                    <input type="hidden" name="entidad" value="autor">
                                    <input type="hidden" name="accion" value="borrar">
                                    <input type="hidden" name="id" value="<?= (int) $au['id_autor'] ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>