<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Usuario | BiblioApp</title>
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

        .extra {
            margin-bottom: 20px;
            padding: 20px;
            background: #F9FAFB;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .extra h3 {
            color: var(--primary);
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .extra input:last-child {
            margin-bottom: 0;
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
            border: none;
            background: var(--primary);
            color: white;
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
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>👤 Registrar Usuario</h1>

        <p class="descripcion">
            Registra nuevos alumnos o docentes en el sistema.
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

        <form action="index.php?pagina=registrar_usuario" method="POST">
            <label for="tipo">Tipo de usuario *</label>
            <select name="tipo" id="tipo" required>
                <option value="">Selecciona una opción</option>
                <option value="Administrador">Administrador</option>
                <option value="Alumno" <?= ($_POST['tipo'] ?? '') === 'Alumno' ? 'selected' : '' ?>>
                    Alumno
                </option>
                <option value="Docente" <?= ($_POST['tipo'] ?? '') === 'Docente' ? 'selected' : '' ?>>
                    Docente
                </option>
            </select>

            <label for="nombre">Nombre completo *</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                maxlength="120"
                value="<?= htmlspecialchars($_POST['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <label for="correo">Correo institucional *</label>
            <input
                type="email"
                id="correo"
                name="correo"
                maxlength="120"
                value="<?= htmlspecialchars($_POST['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <div id="camposAlumno" class="extra" hidden>
                <h3>Información académica</h3>

                <label for="carrera">Carrera *</label>
                <input
                    type="text"
                    id="carrera"
                    name="carrera"
                    maxlength="80"
                    value="<?= htmlspecialchars($_POST['carrera'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="semestre">Semestre *</label>
                <input
                    type="number"
                    id="semestre"
                    name="semestre"
                    min="1"
                    max="12"
                    value="<?= htmlspecialchars($_POST['semestre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <div id="camposDocente" class="extra" hidden>
                <h3>Información del docente</h3>

                <label for="departamento">Departamento *</label>
                <input
                    type="text"
                    id="departamento"
                    name="departamento"
                    maxlength="80"
                    value="<?= htmlspecialchars($_POST['departamento'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >
            </div>

            <label for="password">Contraseña *</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >

            <label for="confirmar_password">Confirmar contraseña *</label>
            <input
                type="password"
                id="confirmar_password"
                name="confirmar_password"
                required
            >

            <div class="acciones">
                <button type="submit" class="btn">
                    Registrar usuario
                </button>
                <a href="index.php?pagina=gestionar_usuarios" class="btn btn-secondary">
                    Volver
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const tipo = document.getElementById('tipo');
    const camposAlumno = document.getElementById('camposAlumno');
    const camposDocente = document.getElementById('camposDocente');
    const carrera = document.getElementById('carrera');
    const semestre = document.getElementById('semestre');
    const departamento = document.getElementById('departamento');

    function actualizarFormulario() {
        const esAlumno = tipo.value === 'Alumno';
        const esDocente = tipo.value === 'Docente';

        camposAlumno.hidden = !esAlumno;
        camposDocente.hidden = !esDocente;

        carrera.required = esAlumno;
        semestre.required = esAlumno;
        departamento.required = esDocente;
    }

    tipo.addEventListener('change', actualizarFormulario);
    actualizarFormulario();
</script>

</body>
</html>