<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes | BiblioApp</title>
    <style>
        :root {
            --primary: #bf0000;
            --primary-dark: #800000;
            --bg: #F5F7FB;
            --card: #FFFFFF;
            --border: #E5E7EB;
            --text: #1F2937;
            --text-light: #6B7280;
        }

        body {
            margin: 0;
            background: var(--bg);
            font-family: 'Inter', sans-serif;
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .descripcion {
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .acciones-superiores {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .card {
            background: var(--card);
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .card p {
            color: var(--text-light);
            margin-bottom: 15px;
        }

        .codigo {
            color: var(--primary);
            font-weight: 700;
            margin-right: 6px;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
        }

        .btn:hover {
            background: var(--primary-dark);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📖 Reportes</h1>

    <p class="descripcion">
        Visualiza y genera reportes informativos en PDF.
    </p>

    <div class="acciones-superiores">
        <a href="index.php?pagina=admin" class="btn">
            ⬅ Volver
        </a>
    </div>

    <div class="card">
        <h2>
            <span class="codigo">REP-01</span>
            Préstamos realizados
        </h2>
        <p>
            Genera los préstamos realizados en un periodo.
        </p>
        <a href="index.php?pagina=reporte_prestamos" class="btn">
            Configurar reporte
        </a>
    </div>

    <div class="card">
        <h2>
            <span class="codigo">REP-02</span>
            Préstamos vencidos pendientes
        </h2>
        <p>
            Consulta ejemplares vencidos sin devolución.
        </p>
        <a href="index.php?pagina=reporte_vencidos" class="btn">
            Configurar reporte
        </a>
    </div>

    <div class="card">
        <h2>
            <span class="codigo">REP-03</span>
            Inventario de ejemplares
        </h2>
        <p>
            Consulta inventario y disponibilidad.
        </p>
        <a href="index.php?pagina=reporte_inventario" class="btn">
            Configurar reporte
        </a>
    </div>

    <div class="card">
        <h2>
            <span class="codigo">REP-04</span>
            Libros más solicitados
        </h2>
        <p>
            Ranking histórico de préstamos.
        </p>
        <a href="index.php?pagina=reporte_populares" class="btn">
            Configurar reporte
        </a>
    </div>
</div>

</body>
</html>