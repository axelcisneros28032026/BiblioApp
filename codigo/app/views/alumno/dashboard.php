<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiblioApp | Panel de Alumnos</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>

		:root{
			--primary: rgb(0, 191, 0);
			--primary-dark: rgb(0, 128, 0);
			--secondary: rgb(0, 191, 0);
			--danger:#DC2626;
			--bg: #F5F7FB;
			--card: #FFFFFF;
			--text: #1F2937;
			--text-light: #6B7280;
			--border: #E5E7EB;
		}
		
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Inter',sans-serif;
            background:var(--bg);
            color:var(--text);
            min-height:100vh;
        }

        .container{
            max-width:1200px;
            margin:auto;
            padding:30px;
        }

        /* HEADER */

        .topbar{
            background:var(--primary);
            color:white;
            border-radius:20px;
            padding:30px;
            margin-bottom:30px;

            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:20px;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .logo{
            width:60px;
            height:60px;
            background:white;
            border-radius:15px;
            padding:10px;
        }

        .brand h1{
            font-size:2rem;
        }

        .panel-label{
            opacity:.9;
            font-weight:500;
        }

        .user-card{
            text-align:right;
        }

        .user-card h2{
            font-size:1.6rem;
        }

        .user-card p{
            opacity:.9;
        }

        /* CONTENT */

        .section-title{
            margin-bottom:10px;
        }

        .section-description{
            color:var(--text-light);
            margin-bottom:30px;
        }

        /* MODULES */

        .modules{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
        }

        .card{
            background:white;
            border:1px solid var(--border);
            border-radius:18px;
            padding:25px;

            box-shadow:
                0 10px 25px rgba(0,0,0,.05);

            transition:.3s ease;
        }

        .card:hover{
            transform:translateY(-6px);

            box-shadow:
                0 20px 35px rgba(0,0,0,.10);
        }

        .icon{
            font-size:2.5rem;
            margin-bottom:15px;
        }

        .card h3{
            margin-bottom:10px;
        }

        .card p{
            color:var(--text-light);
            line-height:1.6;
            margin-bottom:20px;
        }

        .btn{
            display:inline-block;
            padding:10px 18px;

            background:var(--primary);
            color:white;

            text-decoration:none;
            border-radius:10px;
            font-weight:600;

            transition:.3s;
        }

        .btn:hover{
            background:var(--primary-dark);
        }

        /* FOOTER */

        .footer{
            margin-top:40px;
            display:flex;
            justify-content:flex-end;
        }

        .logout{
            background:var(--danger);
            color:white;

            text-decoration:none;
            padding:12px 20px;
            border-radius:12px;

            font-weight:600;
            transition:.3s;
        }

        .logout:hover{
            opacity:.9;
        }

        @media(max-width:768px){

            .topbar{
                justify-content:center;
                text-align:center;
            }

            .user-card{
                text-align:center;
            }

            .footer{
                justify-content:center;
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
                    Panel de Alumnos
                </div>
            </div>

        </div>

        <div class="user-card">
            <h2>¡Hola, <?= $nombre ?>!</h2>
            <p>Bienvenido al portal de alumnos</p>
        </div>

    </header>

    <section>

        <h2 class="section-title">
            Servicios de biblioteca
        </h2>

        <p class="section-description">
            Accede rápidamente a los recursos disponibles para los estudiantes.
        </p>

        <div class="modules">

            <article class="card">

                <div class="icon">📚</div>

                <h3>Catálogo de Libros</h3>

                <p>
                    Explora todos los libros disponibles y encuentra material para tus estudios.
                </p>

                <a href="#" class="btn">
                    Ver catálogo
                </a>

            </article>

            <article class="card">

                <div class="icon">📖</div>

                <h3>Mis Préstamos</h3>

                <p>
                    Consulta los libros que tienes prestados y sus fechas de devolución.
                </p>

                <a href="#" class="btn">
                    Ver préstamos
                </a>

            </article>

            <article class="card">

                <div class="icon">👤</div>

                <h3>Mi Información</h3>

                <p>
                    Revisa tus datos personales y la información asociada a tu cuenta.
                </p>

                <a href="#" class="btn">
                    Ver perfil
                </a>

            </article>

        </div>

    </section>

    <footer class="footer">

        <a
            href="index.php?pagina=cerrar"
            class="logout"
        >
            Cerrar sesión
        </a>

    </footer>

</div>

</body>
</html>