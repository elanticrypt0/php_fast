<div class="card">
    <h1>¡Saludos!</h1>
    <p>
        <?php if (!empty($name)) { ?>
        <h1>Hola, <?= htmlspecialchars($name) ?></h1>
    <?php } ?>
    </p>
</div>