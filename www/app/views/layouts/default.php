<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mi Aplicación PHP' ?></title>
    <link rel="stylesheet" href="/assets/css/base.css">
    <link rel="stylesheet" href="/assets/css/global.css">
    <style>
        /* Responsive Navigation Overrides */
        @media (max-width: 768px) {
            .nav-menu {
                display: none; /* Hidden by default on mobile */
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: var(--bg-panel);
                border-bottom: 1px solid var(--border-light);
                padding: var(--space-md);
                box-shadow: var(--shadow-md);
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .hamburger {
                display: flex;
                flex-direction: column;
                gap: 5px;
                cursor: pointer;
                background: none;
                border: none;
                padding: 5px;
            }
            
            .hamburger span {
                width: 24px;
                height: 2px;
                background-color: var(--text-main);
                transition: 0.3s;
            }

            .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
            .hamburger.active span:nth-child(2) { opacity: 0; }
            .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }
        }
        
        @media (min-width: 769px) {
            .hamburger { display: none; }
        }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="container header-inner">
            <div class="header-left">
                <a href="/" class="logo-link">
                    <span class="logo-icon">🚀</span>
                    <span>Flight App</span>
                </a>
            </div>

            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>

            <div class="nav-menu" id="navMenu">
                <?php include __DIR__."/../menus/default.php"; ?>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <?= $content ?>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            &copy; <?= date('Y') ?> Flight PHP App
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('navMenu');
            
            if(hamburger && navMenu){
                hamburger.addEventListener('click', () => {
                    hamburger.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
