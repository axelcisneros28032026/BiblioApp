<h2>Registrar préstamo</h2>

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

    <label>Lector</label>
    <br>
    <input
        type="number"
        name="id_lector"
        required>

    <br><br>

    <label>Ejemplar</label>
    <br>
    <input
        type="number"
        name="id_ejemplar"
        required>

    <br><br>

    <label>Fecha vencimiento</label>
    <br>
    <input
        type="date"
        name="fecha_vencimiento"
        required>

    <br><br>

    <button type="submit">
        Registrar préstamo
    </button>

</form>

<br><br>

<a href="index.php?pagina=admin">
    Volver al panel
</a>