<?php
use app\utils\FlashMsg;
use app\utils\RandomImage;

// Obtener imagen aleatoria de fondo
$imagePath = RandomImage::getLoginBackground();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Iniciar Sesión', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/global.css">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-app);
            overflow: hidden;
        }

        .auth-container {
            display: flex;
            width: 100%;
            max-width: 1100px;
            height: 600px;
            background-color: var(--bg-panel);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-md);
            overflow: hidden;
            margin: var(--space-md);
        }

        .auth-image {
            flex: 1.5;
            position: relative;
            background-color: #000;
        }

        .auth-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.8;
        }

        .auth-form {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: var(--bg-panel);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-img {
            width: 80px;
            margin-bottom: 15px;
        }

        .app-title {
            font-size: 1.25rem;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .form-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-dim);
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
                height: auto;
                max-height: 90vh;
            }

            .auth-image {
                display: none;
            }

            .auth-form {
                padding: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <!-- Imagen -->
        <div class="auth-image">
            <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>" alt="Background">
        </div>

        <!-- Formulario -->
        <div class="auth-form">
            <div class="logo-section">
                <!-- <img src="/assets/images/escudo-pba.webp" alt="Logo" class="logo-img"/> -->
                <h1 class="app-title">Flight App Access</h1>
                <p>Ingresa tus credenciales</p>
            </div>

            <!-- Flash Messages -->
            <?php
            if (FlashMsg::has('login_failed')) {
                $flash = FlashMsg::get('login_failed');
                echo '<div class="alert alert-danger">' . htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') . '</div>';
            }

            if (FlashMsg::has('login_info')) {
                $flash = FlashMsg::get('login_info');
                // Map types to new classes
                $typeClass = $flash['type'] === 'warning' ? 'alert-warning' : ($flash['type'] === 'success' ? 'alert-success' : 'alert-info');
                echo '<div class="alert ' . $typeClass . '">' . htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') . '</div>';
            }
            ?>

            <form action="/login" method="POST">
                <div class="form-group">
                    <label class="form-label">Usuario</label>
                    <input class="form-input" type="text" name="usuario" required placeholder="tu.usuario">
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input class="form-input" type="password" name="password" required placeholder="••••••••">
                </div>

                <button class="btn btn-primary w-100" type="submit" style="margin-top: 10px; padding: 10px;">
                    Iniciar Sesión
                </button>
            </form>

            <div class="form-footer">
                &copy; <?= date('Y') ?> Flight PHP App
            </div>
        </div>
    </div>
</body>

</html>