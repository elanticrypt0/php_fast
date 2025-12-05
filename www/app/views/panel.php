<div class="panel-container">
    <div class="card"
        style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(37, 99, 235, 0.2) 100%); border: 1px solid var(--accent-subtle);">
        <div style="text-align: center; padding: 20px;">
            <h1 style="margin-bottom: 10px;">¡Bienvenido, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p style="color: var(--text-muted);">Has iniciado sesión correctamente en el panel de control.</p>
        </div>
    </div>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--space-md); margin-bottom: var(--space-lg);">
        <div class="card" style="display: flex; align-items: center; gap: var(--space-md);">
            <div style="font-size: 2rem;">⏰</div>
            <div>
                <h3 style="font-size: 1rem; margin: 0;">Inicio de sesión</h3>
                <p style="margin: 0; font-size: 0.9rem;"><?= date('d/m/Y H:i:s', $loginTime) ?></p>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: var(--space-md);">
            <div style="font-size: 2rem;">⏳</div>
            <div>
                <h3 style="font-size: 1rem; margin: 0;">Tiempo de sesión</h3>
                <p style="margin: 0; font-size: 0.9rem;"><?= $sessionTimeout ?> minutos</p>
            </div>
        </div>

        <div class="card" style="display: flex; align-items: center; gap: var(--space-md);">
            <div style="font-size: 2rem;">👤</div>
            <div>
                <h3 style="font-size: 1rem; margin: 0;">Usuario actual</h3>
                <p style="margin: 0; font-size: 0.9rem;"><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Acciones disponibles</h2>
        <div style="display: flex; gap: var(--space-sm); flex-wrap: wrap; margin-top: var(--space-md);">
            <a href="/" class="btn btn-primary">
                <span>🏠</span> Ir al inicio
            </a>
            <a href="/api/users" class="btn btn-outline">
                <span>🔌</span> Ver API
            </a>
            <a href="/logout" class="btn btn-ghost" style="color: var(--status-danger);">
                <span>🚪</span> Cerrar sesión
            </a>
        </div>
    </div>

    <div class="card">
        <h2>Información del sistema</h2>
        <div style="margin-top: var(--space-md);">
            <ul>
                <li style="padding: 8px 0; border-bottom: 1px solid var(--border-light);">✅ Autenticación basada en
                    sesiones PHP</li>
                <li style="padding: 8px 0; border-bottom: 1px solid var(--border-light);">✅ Timeout de sesión
                    (<?= $sessionTimeout ?> min)</li>
                <li style="padding: 8px 0; border-bottom: 1px solid var(--border-light);">✅ Middleware de protección
                </li>
                <li style="padding: 8px 0; border-bottom: 1px solid var(--border-light);">✅ Mensajes flash</li>
                <li style="padding: 8px 0;">✅ Hashing bcrypt & Anti-XSS</li>
            </ul>
        </div>
    </div>
</div>

<style>
    .panel-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    ul {
        list-style: none;
        padding: 0;
    }
</style>