<?php

namespace app\middlewares;

use flight\Engine;

/**
 * AuthMiddleware - Authentication Middleware
 *
 * Verifies that the user is authenticated and session hasn't expired.
 * Redirects to login page if authentication fails.
 */
class AuthMiddleware
{
    /**
     * @var Engine
     */
    private Engine $app;

    /**
     * @param Engine $app FlightPHP app instance
     */
    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * Check if user is authenticated
     *
     * @return void
     */
    public function before(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get auth config
        $config = $this->app->get('config');
        $sessionTimeout = $config['auth']['session_timeout'] ?? 60; // Default 60 minutes

        // Check if user is logged in
        if (!isset($_SESSION['user_authenticated']) || $_SESSION['user_authenticated'] !== true) {
            // User is not authenticated - redirect to login
            $this->app->redirect('/login');
            return;
        }

        // Check session timeout
        if (isset($_SESSION['last_activity'])) {
            $inactive = time() - $_SESSION['last_activity'];
            $timeoutSeconds = $sessionTimeout * 60;

            if ($inactive > $timeoutSeconds) {
                // Session expired - destroy and redirect to login
                session_unset();
                session_destroy();
                $this->app->redirect('/login?expired=1');
                return;
            }
        }

        // Update last activity time
        $_SESSION['last_activity'] = time();
    }
}
