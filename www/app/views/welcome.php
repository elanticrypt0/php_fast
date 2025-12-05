<div class="card">
    <h1>¡Bienvenido a tu Aplicación Flight PHP!</h1>
    <p>
        <?php if (!empty($message)) { ?>
            <span class="alert alert-info" style="display:inline-block; margin-bottom:10px;">
                <?= htmlspecialchars($message) ?>
            </span>
            <br>
        <?php } ?>
        Esta es una aplicación esqueleto construida con <strong>Flight PHP v3</strong>,
        lista para que comiences a desarrollar tu próximo proyecto increíble.
    </p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: var(--space-md);">
    <div class="card">
        <h3>📚 Documentación</h3>
        <p>Consulta la documentación oficial de Flight PHP para aprender más sobre el framework.</p>
        <a href="https://docs.flightphp.com" target="_blank" class="btn btn-primary">
            Ver Documentación
        </a>
    </div>

    <div class="card">
        <h3>🚀 API de Ejemplo</h3>
        <p>Explora los endpoints de la API de ejemplo incluidos en este proyecto.</p>
        <a href="/api/users" class="btn btn-ghost">
            Ver API
        </a>
    </div>

    <div class="card">
        <h3>🛠️ Estructura</h3>
        <p>El proyecto está organizado con una estructura clara: controladores, vistas, modelos y más.</p>
        <small style="color: var(--text-dim);">Revisa el archivo <code>CLAUDE.md</code> para más información.</small>
    </div>
</div>