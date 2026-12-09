<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Préstamos | BiblioApp</title>
    <style>
        :root {
            --primary: #bf0000;
            --primary-dark: #800000;
            --bg: #F5F7FB;
            --card: #FFFFFF;
            --text: #1F2937;
            --text-light: #6B7280;
            --border: #E5E7EB;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        .card {
            background: var(--card);
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        h1 {
            margin: 0 0 10px 0;
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 25px;
        }

        .acciones-superiores {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            border-radius: 10px;
            text-decoration: none;
            background: var(--primary);
            color: white;
            font-weight: 600;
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

        .modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .module-card {
            background: var(--card);
            border-radius: 18px;
            padding: 25px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
            transition: .3s ease;
            display: flex;
            flex-direction: column;
        }

        .module-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(0, 0, 0, .10);
        }

        .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .module-card h3 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .module-card p {
            color: var(--text-light);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .module-card .btn {
            margin-top: auto;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📖 Gestión de Préstamos</h1>

        <p class="descripcion">
            Administra préstamos, devoluciones e historial de movimientos.
        </p>

        <div class="acciones-superiores">
            <a href="index.php?pagina=admin" class="btn">
                ⬅ Volver
            </a>
        </div>

        <div class="modules">
            <div class="module-card">
                <div class="icon">➕</div>
                <h3>Registrar préstamo</h3>
                <p>
                    Registrar nuevos préstamos para alumnos y docentes.
                </p>
                <a href="index.php?pagina=registrar_prestamo" class="btn">
                    Acceder
                </a>
            </div>

            <div class="module-card">
                <div class="icon">📥</div>
                <h3>Registrar devolución</h3>
                <p>
                    Registrar devoluciones de ejemplares prestados.
                </p>
                <a href="index.php?pagina=registrar_devolucion" class="btn">
                    Acceder
                </a>
            </div>

            <div class="module-card">
                <div class="icon">📋</div>
                <h3>Historial</h3>
                <p>
                    Consultar préstamos y devoluciones realizadas.
                </p>
                <a href="index.php?pagina=historial_prestamos" class="btn">
                    Acceder
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>