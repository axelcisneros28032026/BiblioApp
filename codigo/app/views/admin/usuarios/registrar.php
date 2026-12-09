<?php
$nombre = htmlspecialchars(
    $_SESSION['nombre'] ?? 'Administrador',
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioApp - Registrar usuario</title>

    <link rel="stylesheet" href="assets/css/estilos.css">

    <style>
        :root{
            --primary: rgb(0,0,255);
            --primary-dark: rgb(0,0,200);
        }

        body{
            background:#F5F7FB;
            font-family:'Inter',sans-serif;
        }

        .contenedor{
            max-width:1000px;
            margin:30px auto;
        }

        .topbar{
            background:var(--primary);
            color:#fff;

            border-radius:20px;
            padding:30px;
            margin-bottom:30px;

            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }

        .topbar h1,
        .topbar h2{
            color:#fff;
            margin:0;
        }

        .topbar h2{
            margin-top:5px;
            font-size:1rem;
            font-weight:500;
        }

        .card{
            background:#fff;

            border:1px solid #E5E7EB;
            border-radius:18px;

            padding:25px;
            margin-bottom:25px;

            box-shadow:0 10px 25px rgba(0,0,0,.05);
        }

        .card h3{
            margin-bottom:10px;
        }

        .card p{
            color:#6B7280;
        }

        .formulario{
            display:grid;
            gap:18px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            margin-bottom:8px;
            font-weight:600;
        }

        .form-group input,
        .form-group select{
            padding:12px 14px;
            border:1px solid #E5E7EB;
            border-radius:12px;
            font-size:1rem;
        }

        .form-group input:focus,
        .form-group select:focus{
            outline:none;
            border-color:var(--primary);
            box-shadow:0 0 0 4px rgba(0,0,255,.12);
        }

        .extra{
            margin-top:10px;
            padding:20px;

            background:#F9FAFB;

            border:1px solid #E5E7EB;
            border-radius:15px;
        }

        .extra h4{
            color:var(--primary);
            margin-bottom:15px;
        }

        .extra .form-group{
            margin-bottom:15px;
        }

        .boton{
            background:var(--primary);
            color:#fff;

            border:none;
            border-radius:12px;

            padding:14px;

            font-size:1rem;
            font-weight:600;

            cursor:pointer;

            transition:.3s;
        }

        .boton:hover{
            background:var(--primary-dark);
        }

        .footer{
            margin-top:25px;
        }

        .volver{
            display:inline-block;

            text-decoration:none;

            color:var(--primary);
            border:1px solid var(--primary);

            padding:12px 20px;
            border-radius:12px;

            font-weight:600;

            transition:.3s;
        }

        .volver:hover{
            background:var(--primary);
            color:#fff;
        }

        .error{
            background:#FEE2E2;
            color:#B91C1C;

            padding:12px;
            border-radius:12px;

            margin-bottom:15px;
        }

        .mensaje{
            background:#DCFCE7;
            color:#166534;

            padding:12px;
            border-radius:12px;

            margin-bottom:15px;
        }

        @media(max-width:768px){

            .contenedor{
                margin:15px;
            }

            .topbar{
                text-align:center;
            }

            .footer{
                text-align:center;
            }

            .volver,
            .boton{
                width:100%;
            }
        }
    </style>

</head>
<body>

<main class="contenedor">

    <header class="topbar">
        <h1>BiblioApp</h1>
        <h2>Registrar usuario</h2>
    </header>

    <section class="card">

        <h3>Bienvenido(a), <?= $nombre ?></h3>

        <p>
            Registra nuevos alumnos o docentes en el sistema.
        </p>

    </section>

    <section class="card">

        <h3>Datos del usuario</h3>

        <?php if (!empty($error)): ?>
            <p class="error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($mensaje)): ?>
            <p class="mensaje">
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form
            class="formulario"
            action="index.php?pagina=registrar_usuario"
            method="POST"
        >

            <div class="form-group">
                <label for="tipo">
                    Tipo de usuario
                </label>

                <select
                    name="tipo"
                    id="tipo"
                    required
                >
                    <option value="">
                        Selecciona una opción
                    </option>

                    <option value="Alumno">
                        Alumno
                    </option>

                    <option value="Docente">
                        Docente
                    </option>
                </select>
            </div>

            <div class="form-group">

                <label for="nombre">
                    Nombre completo
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    maxlength="120"
                    required
                >

            </div>

            <div class="form-group">

                <label for="correo">
                    Correo institucional
                </label>

                <input
                    type="email"
                    id="correo"
                    name="correo"
                    maxlength="120"
                    required
                >

            </div>

            <div
                id="camposAlumno"
                class="extra"
                hidden
            >

                <h4>Información académica</h4>

                <div class="form-group">

                    <label for="carrera">
                        Carrera
                    </label>

                    <input
                        type="text"
                        id="carrera"
                        name="carrera"
                        maxlength="80"
                    >

                </div>

                <div class="form-group">

                    <label for="semestre">
                        Semestre
                    </label>

                    <input
                        type="number"
                        id="semestre"
                        name="semestre"
                        min="1"
                        max="12"
                    >

                </div>

            </div>

            <div
                id="camposDocente"
                class="extra"
                hidden
            >

                <h4>Información del docente</h4>

                <div class="form-group">

                    <label for="departamento">
                        Departamento
                    </label>

                    <input
                        type="text"
                        id="departamento"
                        name="departamento"
                        maxlength="80"
                    >

                </div>

            </div>

            <div class="form-group">

                <label for="password">
                    Contraseña
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >

            </div>

            <div class="form-group">

                <label for="confirmar_password">
                    Confirmar contraseña
                </label>

                <input
                    type="password"
                    id="confirmar_password"
                    name="confirmar_password"
                    required
                >

            </div>

            <button
                type="submit"
                class="boton"
            >
                Registrar usuario
            </button>

        </form>

    </section>

    <footer class="footer">

        <a
            href="index.php?pagina=admin"
            class="volver"
        >
            Volver
        </a>

    </footer>

</main>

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

tipo.addEventListener(
    'change',
    actualizarFormulario
);

actualizarFormulario();

</script>

</body>
</html>
