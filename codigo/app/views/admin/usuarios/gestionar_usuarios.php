<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | BiblioApp</title>

    <style>

        :root{
            --primary:#bf0000;
            --primary-dark:#800000;
            --success:#10B981;
            --danger:#DC2626;
            --bg:#F5F7FB;
            --card:#FFFFFF;
            --text:#1F2937;
            --text-light:#6B7280;
            --border:#E5E7EB;
        }

        body{
            margin:0;
            font-family:'Inter',sans-serif;
            background:var(--bg);
            color:var(--text);
        }

        .container{
            max-width:1200px;
            margin:auto;
            padding:30px;
        }

        .card{
            background:white;
            border-radius:18px;
            padding:25px;
            box-shadow:0 10px 25px rgba(0,0,0,.06);
        }

        h1{
            margin:0 0 10px 0;
        }

        .descripcion{
            color:var(--text-light);
            margin-bottom:25px;
        }

        .acciones-superiores{
            display:flex;
            gap:15px;
            margin-bottom:25px;
        }

        .btn{
            background:var(--primary);
            color:white;
            text-decoration:none;
            padding:12px 18px;
            border-radius:10px;
            font-weight:600;
            display:inline-block;
        }

        .btn:hover{
            background:var(--primary-dark);
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:var(--primary);
            color:white;
            text-align:left;
            padding:14px;
        }

        td{
            padding:14px;
            border-bottom:1px solid var(--border);
        }

        tr:hover{
            background:#f8fafc;
        }

        .estado-activo{
            color:var(--success);
            font-weight:bold;
        }

        .estado-inactivo{
            color:var(--danger);
            font-weight:bold;
        }

        .acciones{
            display:flex;
            gap:12px;
            align-items:center;
        }

        .accion{
            text-decoration:none;
            font-size:20px;
        }

        .volver{
            margin-top:20px;
            display:inline-block;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>👥 Gestión de Usuarios</h1>

        <p class="descripcion">
            Administra los usuarios registrados en BiblioApp.
        </p>

		<div class="acciones-superiores">

			<a
				href="index.php?pagina=admin"
				class="btn">
				⬅ Volver al panel
			</a>

			<a
				href="index.php?pagina=registrar_usuario"
				class="btn">
				➕ Nuevo usuario
			</a>

		</div>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($usuarios as $usuario): ?>

                <tr>

                    <td><?= $usuario['id_usuario'] ?></td>

                    <td>
                        <?= htmlspecialchars($usuario['nombre']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($usuario['correo_institucional']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($usuario['rol']) ?>
                    </td>

                    <td>

                        <?php if ($usuario['activo']): ?>

                            <span class="estado-activo">
                                Activo
                            </span>

                        <?php else: ?>

                            <span class="estado-inactivo">
                                Inactivo
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <div class="acciones">

                            <a
                                class="accion"
                                href="index.php?pagina=editar_usuario&id=<?= $usuario['id_usuario'] ?>"
                                title="Editar">
                                ✏️
                            </a>

                            <a
                                class="accion"
                                href="index.php?pagina=toggle_usuario&id=<?= $usuario['id_usuario'] ?>"
                                title="<?= $usuario['activo'] ? 'Desactivar' : 'Activar' ?>">
                                <?= $usuario['activo'] ? '🔒' : '🔓' ?>
                            </a>

                            <a
                                class="accion"
                                href="index.php?pagina=borrar_usuario&id=<?= $usuario['id_usuario'] ?>"
                                onclick="return confirm('¿Eliminar definitivamente este usuario?')"
                                title="Eliminar">
                                🗑️
                            </a>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
