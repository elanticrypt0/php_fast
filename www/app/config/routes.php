<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\HomeController;
use app\middlewares\AuthMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// Helper function to render views with layout
function renderWithLayout(Engine $app, string $view, array $data = [], string $title = 'Mi Aplicación PHP') {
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

/*********************************************
 *         Authentication Routes             *
 *********************************************
 * Public routes (no authentication required)
 **********************************************/
$router->group('', function(Router $router) use ($app) {

	// Login routes (GET and POST)
	$router->get('/login', [ AuthController::class, 'showLogin' ]);
	$router->post('/login', [ AuthController::class, 'processLogin' ]);

	// Logout route
	$router->get('/logout', [ AuthController::class, 'logout' ]);

}, [ SecurityHeadersMiddleware::class ]);

/*********************************************
 *      Protected Routes (Auth Required)     *
 *********************************************
 * These routes require authentication
 **********************************************/
$router->group('', function(Router $router) use ($app) {

	// Protected panel route
	$router->get('/panel', [ AuthController::class, 'showPanel' ]);

}, [ SecurityHeadersMiddleware::class, AuthMiddleware::class ]);

/*********************************************
 *            Public Routes                  *
 *********************************************
 * Routes that don't require authentication
 **********************************************/
$router->group('', function(Router $router) use ($app) {

	// $router->get('/', function() use ($app) {
	// 	renderWithLayout($app, 'welcome', [ 'message' => '¡Vas a hacer cosas increíbles!' ], 'Inicio - Flight PHP App');
	// });

	$router->get('/',[HomeController::class,'index']);

	$router->get('/hello-world/@name',[HomeController::class,'hello']);


	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});

}, [ SecurityHeadersMiddleware::class ]);

// Custom 404 handler
$app->map('notFound', function() use ($app) {
	$app->response()->status(404);
	renderWithLayout($app, '404', [], 'Página No Encontrada - Flight PHP App');
});