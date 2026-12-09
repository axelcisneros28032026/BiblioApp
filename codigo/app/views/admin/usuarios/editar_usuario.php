<h1>Editar Usuario</h1>

<?php if (!empty($mensaje)): ?>
    <p style="color:green;">
        <?= htmlspecialchars($mensaje) ?>
    </p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nombre</label>
    <br>

    <input
        type="text"
        name="nombre"
        value="<?= htmlspecialchars($usuario['nombre']) ?>"
        required>

    <br><br>

    <label>Correo</label>
    <br>

    <input
        type="email"
        name="correo"
        value="<?= htmlspecialchars($usuario['correo_institucional']) ?>"
        required>

    <br><br>

    <button type="submit">
        Guardar cambios
    </button>

</form>

<br>

<a href="index.php?pagina=gestionar_usuarios">
    Volver
</a>
