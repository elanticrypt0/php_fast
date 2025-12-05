<?php

namespace app\controllers;

use flight\Engine;
use flight\net\Router;

class BaseController{

    protected Engine $app;
    public function __construct(Engine $app) {
        $this->app = $app;
    }

    /**
     * @var Router $router
     * @var Engine $app
     */

    // Helper function to render views with layout
    public function renderWithLayout(string $view, array $data = [], string $title = 'Mi Aplicación PHP') {
        // Start output buffering
        ob_start();

        // Extract variables for the view
        extract($data);

        // Include the view file
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            include $viewPath;
        }

        // Get the view content
        $content = ob_get_clean();

        // Now render the layout with the content
        ob_start();
        $layoutPath = __DIR__ . '/../views/layouts/default.php';
        if (file_exists($layoutPath)) {
            include $layoutPath;
        }

        // Output the final HTML
        echo ob_get_clean();
    }

}

