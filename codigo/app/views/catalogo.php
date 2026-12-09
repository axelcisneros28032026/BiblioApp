<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Libros | BiblioApp</title>
    <style>
        :root {
            --primary: #00BFBF;
            --primary-dark: #008B8B;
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
            max-width: 1400px;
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

        .busqueda {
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

        .busqueda:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0, 191, 191, .15);
        }

        .tabla-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--card);
        }

        th {
            background: var(--primary);
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
        }

        tr:hover {
            background: #f8fafc;
        }

        .disponible {
            color: var(--success);
            font-weight: 600;
        }

        .sin-disponibles {
            color: var(--danger);
            font-weight: 600;
        }

        .acciones {
            display: flex;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-secondary {
            display: inline-block;
            background: #6B7280;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: .3s;
        }

        .btn-secondary:hover {
            background: #4B5563;
        }

        @media (max-width: 900px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }

            table {
                min-width: 800px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>📚 Catálogo de Libros</h1>

        <p class="descripcion">
            Consulta los libros disponibles y encuentra material para tus clases.
        </p>

        <input
            type="text"
            id="buscar"
            class="busqueda"
            placeholder="Buscar por título, autor, categoría, editorial o ISBN..."
            aria-label="Buscar libros"
        >

        <p id="sinResultados" hidden>No se encontraron libros para la búsqueda.</p><div class="tabla-wrapper">
            <table id="tablaLibros">
				<thead>
					 <tr>
						 <th>Título</th>
						 <th>Autor(es)</th>
						 <th>ISBN</th>
						 <th>Categoría</th>
						 <th>Editorial</th>
						 <th>Disponibles</th>
					 </tr>
				 </thead>
				 <tbody>
					 <?php if (!empty($libros)): ?>
						 <?php foreach ($libros as $libro): ?>
							 <tr>
								 <td><?= htmlspecialchars($libro['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
								 <td><?= htmlspecialchars($libro['autores'] ?? 'Sin autor', ENT_QUOTES, 'UTF-8') ?></td>
								 <td><?= htmlspecialchars(!empty($libro['isbn']) ? $libro['isbn'] : 'Sin ISBN', ENT_QUOTES, 'UTF-8') ?></td>
								 <td><?= htmlspecialchars($libro['categoria'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
								 <td><?= htmlspecialchars($libro['editorial'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
								 <td>
									 <?php if ((int) ($libro['disponibles'] ?? 0) > 0): ?>
										 <span class="disponible">
											 <?= (int) $libro['disponibles'] ?>
										 </span>
									 <?php else: ?>
										 <span class="sin-disponibles">
											 No disponible
										 </span>
									 <?php endif; ?>
								 </td>
							 </tr>
						 <?php endforeach; ?>
					 <?php else: ?>
						 <tr>
							 <td colspan="6">
								 No hay libros registrados en el catálogo.
							 </td>
						 </tr>
					 <?php endif; ?>
				 </tbody>
            </table>
        </div>

        <div class="acciones">
            <a href="javascript:history.back()" class="btn-secondary">
                Volver
            </a>
        </div>
    </div>
</div>

<script>
    const inputBuscar = document.getElementById('buscar');
    const filas = document.querySelectorAll('#tablaLibros tbody tr');

    function filtrarLibros() {
        const filtro = inputBuscar.value.toLowerCase().trim();

        let encontrados = 0;
        filas.forEach((fila) => {
            if (fila.children.length === 1) {
                return;
            }

            const coincide = fila.textContent.toLowerCase().includes(filtro);
            fila.style.display = coincide ? '' : 'none';
            if(coincide) encontrados++;
        });
        document.getElementById('sinResultados').hidden = encontrados > 0;
    }

    inputBuscar.addEventListener('input', filtrarLibros);
</script>

</body>
</html>