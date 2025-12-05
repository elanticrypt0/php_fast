# Guía de Desarrollo - Sistema de Autenticación

Esta guía está diseñada para desarrolladores que necesiten modificar, extender o mejorar el sistema de autenticación básico de FlightPHP.

## Tabla de Contenidos

- [Arquitectura del Sistema](#arquitectura-del-sistema)
- [Flujo de Autenticación](#flujo-de-autenticación)
- [Componentes Principales](#componentes-principales)
- [Casos de Uso Comunes](#casos-de-uso-comunes)
- [Extensiones y Mejoras](#extensiones-y-mejoras)
- [Testing](#testing)

## Arquitectura del Sistema

El sistema de autenticación sigue una arquitectura MVC simple con middleware:

```
Request → Routes → Middleware → Controller → View → Response
```

### Componentes:

1. **AuthController** (`app/controllers/AuthController.php`)
   - Maneja login, logout y páginas autenticadas
   - Valida credenciales contra el array de usuarios (o BD)
   - Gestiona sesiones PHP

2. **AuthMiddleware** (`app/middlewares/AuthMiddleware.php`)
   - Intercepta requests a rutas protegidas
   - Verifica autenticación y timeout de sesión
   - Redirige a login si no está autenticado

3. **FlashMsg** (`app/utils/FlashMsg.php`)
   - Sistema de mensajes temporales entre requests
   - Usa sesiones para almacenar mensajes
   - Auto-elimina mensajes después de mostrarse

4. **Configuración** (`app/config/config.php`)
   - Define usuarios, timeout de sesión, nombre de sesión
   - Centraliza configuración de autenticación

## Flujo de Autenticación

### Login Exitoso

```
1. Usuario envía POST /login con credenciales
2. AuthController::processLogin() recibe datos
3. Valida usuario existe
4. Verifica password con password_verify()
5. Si correcto: establece variables de sesión
   - $_SESSION['user_authenticated'] = true
   - $_SESSION['username'] = $usuario
   - $_SESSION['last_activity'] = time()
   - $_SESSION['login_time'] = time()
6. Redirige a /panel
```

### Acceso a Ruta Protegida

```
1. Usuario intenta acceder GET /panel
2. AuthMiddleware::before() intercepta
3. Verifica $_SESSION['user_authenticated']
4. Verifica timeout (last_activity vs session_timeout)
5. Si válido: actualiza last_activity y continúa
6. Si inválido: redirige a /login
```

### Logout

```
1. Usuario accede GET /logout
2. AuthController::logout() ejecuta
3. session_unset() limpia variables
4. session_destroy() destruye sesión
5. Crea nueva sesión para mensaje flash
6. Redirige a /login
```

## Componentes Principales

### 1. AuthController

**Ubicación**: `app/controllers/AuthController.php`

**Métodos principales**:

```php
// Muestra el formulario de login
public function showLogin(): void

// Procesa el formulario de login (POST)
public function processLogin(): void

// Cierra sesión
public function logout(): void

// Muestra página protegida (ejemplo)
public function showPanel(): void
```

**Dependencias**:
- `Engine $app` - Instancia de FlightPHP para render, redirect, etc.
- `FlashMsg` - Para mostrar mensajes de error/éxito
- Config array - Para acceder a usuarios y configuración

### 2. AuthMiddleware

**Ubicación**: `app/middlewares/AuthMiddleware.php`

**Método principal**:

```php
public function before(): void
```

Este método se ejecuta antes de cada ruta en el grupo protegido.

**Lógica de verificación**:

```php
1. Inicia sesión si no existe
2. Lee session_timeout de config
3. Verifica $_SESSION['user_authenticated']
4. Verifica timeout comparando:
   - Tiempo actual - last_activity > session_timeout
5. Si pasa: actualiza last_activity
6. Si falla: destruye sesión y redirige a login
```

### 3. FlashMsg

**Ubicación**: `app/utils/FlashMsg.php`

**Métodos públicos**:

```php
// Establecer mensaje
FlashMsg::set(string $key, string $message, string $type): void

// Obtener y eliminar mensaje
FlashMsg::get(string $key): ?array

// Verificar si existe
FlashMsg::has(string $key): bool

// Mostrar si existe (con HTML)
FlashMsg::displayIfExists(string $key, bool $escapeHtml = true): void

// Limpiar todos los mensajes
FlashMsg::clearAll(): void
```

**Tipos de mensaje**: `success`, `error`, `warning`, `info`

## Casos de Uso Comunes

### 1. Agregar un Nuevo Usuario (Memoria)

**Archivo**: `app/config/config.php`

```php
'auth' => [
    'users' => [
        'admin' => password_hash('admin123', PASSWORD_BCRYPT),
        'demo' => password_hash('demo123', PASSWORD_BCRYPT),
        // Agregar nuevo usuario
        'nuevo_user' => password_hash('mi_password_seguro', PASSWORD_BCRYPT),
    ],
],
```

**Generar hash de password**:

```php
// Ejecuta en PHP o crea un script
echo password_hash('tu_password', PASSWORD_BCRYPT);
```

### 2. Cambiar Timeout de Sesión

**Archivo**: `app/config/config.php`

```php
'auth' => [
    'session_timeout' => 120,  // 120 minutos = 2 horas
],
```

### 3. Proteger una Nueva Ruta

**Archivo**: `app/config/routes.php`

Agrega tu ruta al grupo con `AuthMiddleware`:

```php
$router->group('', function(Router $router) use ($app) {

    // Ruta protegida existente
    $router->get('/panel', [ AuthController::class, 'showPanel' ]);

    // Nueva ruta protegida
    $router->get('/admin/dashboard', [ AdminController::class, 'dashboard' ]);
    $router->get('/perfil', [ UserController::class, 'profile' ]);

}, [ SecurityHeadersMiddleware::class, AuthMiddleware::class ]);
```

### 4. Acceder a Información del Usuario en un Controlador

```php
namespace app\controllers;

use flight\Engine;

class MiController
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function miMetodo(): void
    {
        // Iniciar sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Obtener datos del usuario
        $username = $_SESSION['username'] ?? 'Invitado';
        $loginTime = $_SESSION['login_time'] ?? null;

        // Usar en la vista
        $this->app->render('mi_vista', [
            'username' => $username,
            'loginTime' => $loginTime,
        ]);
    }
}
```

### 5. Mostrar Mensajes Flash Personalizados

**En el controlador**:

```php
use app\utils\FlashMsg;

// Mensaje de éxito
FlashMsg::set('operacion_exitosa', 'Los datos se guardaron correctamente.', 'success');

// Mensaje de error
FlashMsg::set('error_validacion', 'Por favor completa todos los campos.', 'error');

// Mensaje de advertencia
FlashMsg::set('warning_mensaje', 'Esta acción no se puede deshacer.', 'warning');

// Mensaje informativo
FlashMsg::set('info_mensaje', 'Tienes 3 notificaciones pendientes.', 'info');

$this->app->redirect('/mi-ruta');
```

**En la vista**:

```php
<?php
use app\utils\FlashMsg;

FlashMsg::displayIfExists('operacion_exitosa');
FlashMsg::displayIfExists('error_validacion');
?>
```

## Extensiones y Mejoras

### 1. Migrar a Autenticación con Base de Datos

**Paso 1: Crear tabla de usuarios**

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Insertar usuario de prueba
INSERT INTO users (username, password, email, role)
VALUES ('admin', '$2y$10$yourHashedPasswordHere', 'admin@example.com', 'admin');
```

**Paso 2: Crear modelo de usuario**

```php
// app/models/User.php
<?php

namespace app\models;

use PDO;

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? AND active = 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }

    public function updateLastLogin(int $userId): void
    {
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$userId]);
    }

    public function create(string $username, string $password, string $email, string $role = 'user'): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$username, $hashedPassword, $email, $role]);
    }
}
```

**Paso 3: Modificar AuthController**

```php
// En app/controllers/AuthController.php

public function processLogin(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($usuario) || empty($password)) {
        FlashMsg::set('login_failed', 'Por favor, ingresa tu usuario y contraseña.', 'error');
        $this->app->redirect('/login');
        return;
    }

    // Usar base de datos
    $db = $this->app->db();
    $userModel = new \app\models\User($db);
    $user = $userModel->findByUsername($usuario);

    if (!$user || !password_verify($password, $user['password'])) {
        FlashMsg::set('login_failed', 'Usuario o contraseña incorrectos.', 'error');
        $this->app->redirect('/login');
        return;
    }

    // Autenticación exitosa
    $_SESSION['user_authenticated'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['last_activity'] = time();
    $_SESSION['login_time'] = time();

    // Actualizar último login
    $userModel->updateLastLogin($user['id']);

    $this->app->redirect('/panel');
}
```

### 2. Implementar Roles y Permisos

**Paso 1: Crear middleware de roles**

```php
// app/middlewares/RoleMiddleware.php
<?php

namespace app\middlewares;

use flight\Engine;

class RoleMiddleware
{
    private Engine $app;
    private array $allowedRoles;

    public function __construct(Engine $app, array $allowedRoles = [])
    {
        $this->app = $app;
        $this->allowedRoles = $allowedRoles;
    }

    public function before(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $userRole = $_SESSION['user_role'] ?? null;

        if (!$userRole || !in_array($userRole, $this->allowedRoles, true)) {
            // Usuario no tiene permisos
            $this->app->response()->status(403);
            echo '<h1>403 - Acceso Denegado</h1>';
            $this->app->stop();
        }
    }
}
```

**Paso 2: Usar en rutas**

```php
// En app/config/routes.php

use app\middlewares\RoleMiddleware;

// Rutas solo para administradores
$router->group('/admin', function(Router $router) use ($app) {

    $router->get('/users', [ AdminController::class, 'listUsers' ]);
    $router->post('/users/delete', [ AdminController::class, 'deleteUser' ]);

}, [
    SecurityHeadersMiddleware::class,
    AuthMiddleware::class,
    new RoleMiddleware($app, ['admin'])  // Solo rol 'admin'
]);
```

### 3. Agregar "Remember Me"

**Paso 1: Modificar formulario de login**

```html
<!-- En app/views/login.php -->
<div class="form-group">
    <label>
        <input type="checkbox" name="remember_me" value="1">
        Recordarme
    </label>
</div>
```

**Paso 2: Implementar lógica en AuthController**

```php
public function processLogin(): void
{
    // ... código de validación ...

    // Verificar "remember me"
    $rememberMe = isset($_POST['remember_me']) && $_POST['remember_me'] === '1';

    if ($rememberMe) {
        // Generar token único
        $token = bin2hex(random_bytes(32));

        // Guardar token en base de datos asociado al usuario
        $db = $this->app->db();
        $stmt = $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
        $stmt->execute([$token, $user['id']]);

        // Crear cookie de larga duración (30 días)
        setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', '', true, true);
    }

    // ... resto del código ...
}
```

**Paso 3: Verificar token en AuthMiddleware**

```php
public function before(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Si no está autenticado, verificar cookie "remember me"
    if (!isset($_SESSION['user_authenticated'])) {
        if (isset($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            $db = $this->app->db();
            $stmt = $db->prepare("SELECT * FROM users WHERE remember_token = ? AND active = 1");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Token válido - auto login
                $_SESSION['user_authenticated'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['last_activity'] = time();
                return;
            }
        }

        // No autenticado y sin token válido
        $this->app->redirect('/login');
        return;
    }

    // ... resto del código de verificación de timeout ...
}
```

### 4. Implementar Rate Limiting (Límite de Intentos)

**Paso 1: Crear tabla de intentos**

```sql
CREATE TABLE login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip_time (ip_address, attempt_time)
);
```

**Paso 2: Implementar en AuthController**

```php
private function checkRateLimit(string $ipAddress, int $maxAttempts = 5, int $windowMinutes = 15): bool
{
    $db = $this->app->db();

    // Limpiar intentos antiguos
    $stmt = $db->prepare("DELETE FROM login_attempts WHERE attempt_time < DATE_SUB(NOW(), INTERVAL ? MINUTE)");
    $stmt->execute([$windowMinutes]);

    // Contar intentos en ventana de tiempo
    $stmt = $db->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND attempt_time >= DATE_SUB(NOW(), INTERVAL ? MINUTE)");
    $stmt->execute([$ipAddress, $windowMinutes]);
    $attempts = $stmt->fetchColumn();

    return $attempts < $maxAttempts;
}

private function recordLoginAttempt(string $ipAddress): void
{
    $db = $this->app->db();
    $stmt = $db->prepare("INSERT INTO login_attempts (ip_address) VALUES (?)");
    $stmt->execute([$ipAddress]);
}

public function processLogin(): void
{
    $ipAddress = $_SERVER['REMOTE_ADDR'];

    // Verificar rate limit
    if (!$this->checkRateLimit($ipAddress)) {
        FlashMsg::set('login_failed', 'Demasiados intentos fallidos. Intenta de nuevo en 15 minutos.', 'error');
        $this->app->redirect('/login');
        return;
    }

    // ... código de validación ...

    // Si falla el login
    if (!$user || !password_verify($password, $user['password'])) {
        $this->recordLoginAttempt($ipAddress);
        FlashMsg::set('login_failed', 'Usuario o contraseña incorrectos.', 'error');
        $this->app->redirect('/login');
        return;
    }

    // Login exitoso - no registrar intento
    // ... resto del código ...
}
```

### 5. Agregar Logging de Accesos

```php
// app/utils/AuthLogger.php
<?php

namespace app\utils;

class AuthLogger
{
    private string $logFile;

    public function __construct(string $logFile = null)
    {
        $this->logFile = $logFile ?? __DIR__ . '/../log/auth.log';
    }

    public function logLogin(string $username, string $ipAddress, bool $success): void
    {
        $status = $success ? 'SUCCESS' : 'FAILED';
        $timestamp = date('Y-m-d H:i:s');
        $message = "[{$timestamp}] LOGIN {$status} - User: {$username} - IP: {$ipAddress}\n";

        file_put_contents($this->logFile, $message, FILE_APPEND);
    }

    public function logLogout(string $username, string $ipAddress): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $message = "[{$timestamp}] LOGOUT - User: {$username} - IP: {$ipAddress}\n";

        file_put_contents($this->logFile, $message, FILE_APPEND);
    }
}
```

**Usar en AuthController**:

```php
use app\utils\AuthLogger;

public function processLogin(): void
{
    $logger = new AuthLogger();
    $ipAddress = $_SERVER['REMOTE_ADDR'];

    // ... código de validación ...

    if (!$user || !password_verify($password, $user['password'])) {
        $logger->logLogin($usuario, $ipAddress, false);
        // ...
    }

    // Login exitoso
    $logger->logLogin($usuario, $ipAddress, true);
    // ...
}
```

## Testing

### Testing Manual

1. **Probar login exitoso**:
   - Ir a `/login`
   - Ingresar `admin` / `admin123`
   - Verificar redirección a `/panel`

2. **Probar login fallido**:
   - Ir a `/login`
   - Ingresar credenciales incorrectas
   - Verificar mensaje de error

3. **Probar timeout de sesión**:
   - Login exitoso
   - Cambiar `session_timeout` a 1 minuto en config
   - Esperar 1 minuto
   - Intentar acceder a `/panel`
   - Verificar redirección a `/login?expired=1`

4. **Probar logout**:
   - Login exitoso
   - Acceder a `/logout`
   - Intentar acceder a `/panel`
   - Verificar redirección a `/login`

### Testing con PHPUnit (Ejemplo)

```php
// tests/AuthControllerTest.php
<?php

use PHPUnit\Framework\TestCase;

class AuthControllerTest extends TestCase
{
    public function testLoginWithValidCredentials()
    {
        // Mock de $_POST
        $_POST = [
            'usuario' => 'admin',
            'password' => 'admin123',
        ];

        // Simular request
        // ... código de testing ...

        // Verificar sesión establecida
        $this->assertTrue($_SESSION['user_authenticated']);
        $this->assertEquals('admin', $_SESSION['username']);
    }

    public function testLoginWithInvalidCredentials()
    {
        $_POST = [
            'usuario' => 'admin',
            'password' => 'wrong_password',
        ];

        // Simular request
        // ... código de testing ...

        // Verificar que no hay sesión
        $this->assertFalse(isset($_SESSION['user_authenticated']));
    }
}
```

## Mejores Prácticas

1. **Nunca almacenes passwords en texto plano**: Siempre usa `password_hash()`
2. **Usa prepared statements**: Previene SQL injection
3. **Valida y sanitiza entradas**: Usa `htmlspecialchars()` para output
4. **Implementa HTTPS**: Nunca envíes credenciales por HTTP
5. **Limita intentos de login**: Implementa rate limiting
6. **Registra eventos de seguridad**: Login fallidos, cambios de password, etc.
7. **Usa sesiones seguras**: HttpOnly, SameSite, Secure cookies
8. **Implementa CSRF protection**: Para formularios importantes
9. **Mantén sesiones cortas**: 15-60 minutos es razonable
10. **Destruye sesiones correctamente**: `session_unset()` y `session_destroy()`

## Recursos Adicionales

- [FlightPHP Documentation](https://docs.flightphp.com/)
- [PHP password_hash()](https://www.php.net/manual/en/function.password-hash.php)
- [OWASP Authentication](https://owasp.org/www-project-web-security-testing-guide/latest/4-Web_Application_Security_Testing/04-Authentication_Testing/README)
- [PHP Sessions Best Practices](https://www.php.net/manual/en/session.security.php)

## Contacto y Soporte

Para preguntas o mejoras, revisa:
- La documentación en `docs/AUTHENTICATION.md`
- El código fuente con comentarios detallados
- Los ejemplos en este archivo
