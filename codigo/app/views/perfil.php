<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Información | BiblioApp</title>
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

        .info {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 15px;
            background: #F9FAFB;
        }

        .etiqueta {
            font-size: 13px;
            color: var(--text-light);
            margin-bottom: 6px;
        }

        .valor {
            font-weight: 600;
            color: var(--text);
            font-size: 15px;
        }

        .estado-activa {
            color: var(--success);
            font-weight: 600;
        }

        .estado-inactiva {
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

        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>👤 Mi Información</h1>

        <p class="descripcion">
            Revisa tus datos personales y la información asociada a tu cuenta.
        </p>

        <div class="info">
            <div class="etiqueta">Nombre</div>
            <div class="valor">
                <?= htmlspecialchars($usuario['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <div class="info">
            <div class="etiqueta">Correo institucional</div>
            <div class="valor">
                <?= htmlspecialchars($usuario['correo_institucional'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <div class="info">
            <div class="etiqueta">Rol</div>
            <div class="valor">
                <?= htmlspecialchars($usuario['rol'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>
        </div>

        <div class="info">
            <div class="etiqueta">Estado de la cuenta</div>
            <div class="valor">
                <?php if (!empty($usuario['activo'])): ?>
                    <span class="estado-activa">Activa</span>
                <?php else: ?>
                    <span class="estado-inactiva">Inactiva</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="acciones">
            <a href="javascript:history.back()" class="btn-secondary">
                Volver
            </a>
        </div>
    </div>
</div>

</body>
</html>