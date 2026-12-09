<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración | BiblioApp</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        .topbar {
            background: var(--primary);
            color: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(191, 0, 0, .25);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 60px;
            height: 60px;
            padding: 10px;
            background: white;
            border-radius: 15px;
        }

        .brand h1 {
            font-size: 2rem;
        }

        .panel-label {
            opacity: .9;
            font-weight: 500;
        }

        .user-card {
            text-align: right;
        }

        .user-card h2 {
            font-size: 1.6rem;
        }

        .user-card p {
            opacity: .9;
        }

        .section-title {
            margin-bottom: 10px;
            font-size: 1.75rem;
        }

        .section-description {
            color: var(--text-light);
            margin-bottom: 30px;
        }

        .modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: var(--card);
            padding: 25px;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
            transition: .3s ease;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(0, 0, 0, .10);
        }

        .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card p {
            color: var(--text-light);
            margin-bottom: 20px;
            line-height: 1.6;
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
            transition: .3s;
            margin-top: auto;
            text-align: center;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: flex-end;
        }

        .logout {
            background: var(--danger);
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: .3s;
        }

        .logout:hover {
            background: #991B1B;
        }

        @media (max-width: 768px) {
            .topbar {
                justify-content: center;
                text-align: center;
            }

            .user-card {
                text-align: center;
            }

            .footer {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <header class="topbar">
        <div class="brand">
            <img
                src="assets/img/appIcon.svg"
                alt="BiblioApp"
                class="logo"
            >
            <div>
                <h1>BiblioApp</h1>
                <div class="panel-label">
                    Panel de Administración
                </div>
            </div>
        </div>

        <div class="user-card">
            <h2>¡Hola, <?= htmlspecialchars($nombre ?? 'Administrador', ENT_QUOTES, 'UTF-8') ?>!</h2>
            <p>Bienvenido al sistema de gestión</p>
        </div>
    </header>

    <section>
        <h2 class="section-title">
            Administración de la biblioteca
        </h2>

        <p class="section-description">
            Gestiona usuarios, libros y préstamos desde un único panel de control.
        </p>

        <div class="modules">
            <article class="card">
                <div class="icon">👥</div>
                <h3>Usuarios</h3>
                <p>
                    Registrar y modificar usuarios del sistema.
                </p>
                <a href="index.php?pagina=gestionar_usuarios" class="btn">
                    Acceder
                </a>
            </article>

            <article class="card">
                <div class="icon">📚</div>
                <h3>Gestión de Libros</h3>
                <p>
                    Registra y modifica ejemplares del catálogo.
                </p>
                <a href="index.php?pagina=gestionar_libros" class="btn">
                    Acceder
                </a>
            </article>

            <article class="card">
                <div class="icon">🔄</div>
                <h3>Gestión de Préstamos</h3>
                <p>
                    Controla préstamos y movimientos de libros.
                </p>
                <a href="index.php?pagina=gestionar_prestamos" class="btn">
                    Acceder
                </a>
            </article>

            <article class="card">
                <div class="icon">📖</div>
                <h3>Reportes</h3>
                <p>
                    Visualiza y genera reportes informativos.
                </p>
                <a href="index.php?pagina=reportes" class="btn">
                    Acceder
                </a>
            </article>
			
			<article class="card">
                <div class="icon">🗂️</div>
                <h3>Catálogos Auxiliares</h3>
                <p>
                    Administra categorías, editoriales, ubicaciones y autores.
                </p>
                <a href="index.php?pagina=catalogos_auxiliares" class="btn">
                    Acceder
                </a>
            </article>
        </div>
    </section>

    <footer class="footer">
        <a href="index.php?pagina=cerrar" class="logout">
            Cerrar sesión
        </a>
    </footer>
</div>

</body>
</html>