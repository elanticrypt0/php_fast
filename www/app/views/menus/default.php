<a href="/" class="nav-link <?= ($_SERVER['REQUEST_URI'] === '/' ? 'active' : '') ?>">Inicio</a>
<a href="/api/users" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/api') !== false ? 'active' : '') ?>">API</a>
<a href="/hello-world/Desarrollador" class="nav-link">Saludo</a>
<a href="/login" class="nav-link">Login</a>