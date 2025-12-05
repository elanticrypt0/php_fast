# Sistema de Autenticación - FlightPHP

## Descripción General

Este proyecto incluye un sistema de autenticación básico pero completo para FlightPHP, que utiliza sesiones PHP nativas y proporciona protección de rutas mediante middleware.

## Características

- ✅ **Autenticación basada en sesiones PHP**: Segura y confiable
- ✅ **Timeout de sesión configurable**: Define el tiempo de inactividad antes de cerrar sesión
- ✅ **Middleware de protección**: Protege rutas específicas requiriendo autenticación
- ✅ **Mensajes flash**: Sistema de notificaciones entre requests
- ✅ **Contraseñas hasheadas**: Usa bcrypt para almacenamiento seguro
- ✅ **Protección XSS**: Escape automático de salida HTML
- ✅ **CSRF básico**: Configuración de cookies con SameSite

## Configuración

### 1. Configuración de Autenticación

Edita `app/config/config.php` para modificar la configuración de autenticación:

```php
'auth' => [
    'session_timeout' => 60,  // Timeout en minutos (configurable)
    'session_name' => 'flight_auth_session',  // Nombre de la cookie de sesión

    // Usuarios demo - Reemplazar con autenticación de base de datos en producción
    'users' => [
        'admin' => password_hash('admin123', PASSWORD_BCRYPT),
        'demo' => password_hash('demo123', PASSWORD_BCRYPT),
    ],
],
```

### 2. Cambiar el Timeout de Sesión

Para cambiar el tiempo de expiración de la sesión, modifica el valor `session_timeout` en `app/config/config.php`:

```php
'session_timeout' => 120,  // 120 minutos (2 horas)
```

### 3. Agregar Usuarios

**Método 1: Usuarios en memoria (desarrollo)**

Edita el array `users` en `app/config/config.php`:

```php
'users' => [
    'usuario1' => password_hash('password1', PASSWORD_BCRYPT),
    'usuario2' => password_hash('password2', PASSWORD_BCRYPT),
],
```

**Método 2: Base de datos (producción)**

Ver la sección "Migrar a Base de Datos" más abajo.

## Uso

### Rutas de Autenticación

El sistema proporciona las siguientes rutas:

- `GET /login` - Muestra el formulario de login
- `POST /login` - Procesa el login
- `GET /logout` - Cierra la sesión
- `GET /panel` - Página protegida de ejemplo

### Proteger Rutas

Para proteger una ruta, agrégala al grupo que usa `AuthMiddleware`:

```php
// En app/config/routes.php

$router->group('', function(Router $router) use ($app) {

    // Ruta protegida
    $router->get('/panel', [ AuthController::class, 'showPanel' ]);

    // Agregar más rutas protegidas aquí
    $router->get('/admin/usuarios', [ AdminController::class, 'listUsers' ]);
    $router->get('/perfil', [ UserController::class, 'showProfile' ]);

}, [ SecurityHeadersMiddleware::class, AuthMiddleware::class ]);
```

### Verificar Autenticación en Controladores

Dentro de un controlador, puedes verificar si el usuario está autenticado:

```php
// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar si está autenticado
if (isset($_SESSION['user_authenticated']) && $_SESSION['user_authenticated'] === true) {
    $username = $_SESSION['username'];
    // Usuario autenticado
} else {
    // Redirigir a login
    $this->app->redirect('/login');
}
```

### Usar Mensajes Flash

Los mensajes flash permiten mostrar notificaciones al usuario entre requests:

```php
use app\utils\FlashMsg;

// Establecer un mensaje
FlashMsg::set('mi_mensaje', 'Operación exitosa', 'success');

// Tipos disponibles: 'success', 'error', 'warning', 'info'
FlashMsg::set('error_key', 'Algo salió mal', 'error');

// Mostrar en la vista
FlashMsg::displayIfExists('mi_mensaje');

// Verificar si existe
if (FlashMsg::has('mi_mensaje')) {
    // ...
}

// Obtener y eliminar
$mensaje = FlashMsg::get('mi_mensaje');
```

## Estructura de Archivos

```
app/
├── config/
│   ├── config.php          # Configuración de autenticación
│   ├── services.php        # Configuración de sesiones
│   └── routes.php          # Rutas públicas y protegidas
├── controllers/
│   └── AuthController.php  # Controlador de autenticación
├── middlewares/
│   └── AuthMiddleware.php  # Middleware de verificación
├── utils/
│   └── FlashMsg.php        # Sistema de mensajes flash
└── views/
    ├── login.php           # Vista de login
    └── panel.php           # Vista del panel (ejemplo)
```

## Migrar a Base de Datos

Para usar autenticación con base de datos:

### 1. Crear tabla de usuarios

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2. Modificar AuthController

Edita `app/controllers/AuthController.php`, método `processLogin()`:

```php
public function processLogin(): void
{
    // ... código de inicio de sesión ...

    // Reemplazar validación de array con consulta de base de datos
    $db = $this->app->db(); // Asumiendo que configuraste Flight::db()

    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        FlashMsg::set('login_failed', 'Usuario o contraseña incorrectos.', 'error');
        $this->app->redirect('/login');
        return;
    }

    if (!password_verify($password, $user['password'])) {
        FlashMsg::set('login_failed', 'Usuario o contraseña incorrectos.', 'error');
        $this->app->redirect('/login');
        return;
    }

    // Autenticación exitosa
    $_SESSION['user_authenticated'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['last_activity'] = time();
    $_SESSION['login_time'] = time();

    $this->app->redirect('/panel');
}
```

### 3. Configurar conexión a base de datos

En `app/config/config.php`:

```php
'database' => [
    'host'     => 'localhost',
    'dbname'   => 'mi_base_datos',
    'user'     => 'usuario',
    'password' => 'contraseña',
],
```

En `app/config/services.php`:

```php
$dsn = 'mysql:host=' . $config['database']['host'] . ';dbname=' . $config['database']['dbname'] . ';charset=utf8mb4';
$pdoClass = Debugger::$showBar === true ? PdoQueryCapture::class : PdoWrapper::class;
$app->register('db', $pdoClass, [ $dsn, $config['database']['user'], $config['database']['password'] ]);
```

## Seguridad

### Buenas Prácticas Implementadas

1. **Contraseñas hasheadas**: Usa `password_hash()` con bcrypt
2. **HttpOnly cookies**: Previene acceso JavaScript a cookies de sesión
3. **SameSite cookies**: Protección básica contra CSRF
4. **Escape de HTML**: Todas las salidas usan `htmlspecialchars()`
5. **Timeout de sesión**: Cierra sesiones inactivas automáticamente
6. **Prepared statements**: Si migras a BD, usa siempre prepared statements

### Recomendaciones Adicionales para Producción

1. **HTTPS obligatorio**: Siempre usa HTTPS en producción
2. **Rate limiting**: Implementa límite de intentos de login
3. **Logging**: Registra intentos fallidos de login
4. **2FA**: Considera autenticación de dos factores
5. **CSRF tokens**: Implementa tokens CSRF en formularios
6. **Validación de entrada**: Valida y sanitiza todas las entradas del usuario

## Credenciales de Demostración

Por defecto, el sistema incluye dos usuarios de prueba:

- **Usuario**: `admin` / **Contraseña**: `admin123`
- **Usuario**: `demo` / **Contraseña**: `demo123`

**IMPORTANTE**: Elimina o cambia estas credenciales antes de desplegar a producción.

## Solución de Problemas

### La sesión expira demasiado rápido

Aumenta el valor de `session_timeout` en `app/config/config.php`.

### Los mensajes flash no se muestran

Verifica que la sesión esté iniciada antes de llamar a `FlashMsg`:

```php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```

### El middleware no protege las rutas

Verifica que `AuthMiddleware::class` esté en el array de middlewares del grupo de rutas.

### Errores después de logout

Asegúrate de destruir completamente la sesión:

```php
session_unset();
session_destroy();
```

## Recursos Adicionales

- [FlightPHP Docs](https://docs.flightphp.com/)
- [PHP Sessions Manual](https://www.php.net/manual/en/book.session.php)
- [OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html)
