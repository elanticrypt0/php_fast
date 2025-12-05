<?php

namespace app\controllers;

use app\utils\FlashMsg;
use flight\Engine;

/**
 * AuthController - Handles authentication operations
 *
 * Manages user login, logout, and authenticated pages
 */
class AuthController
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
     * Show login page
     *
     * @return void
     */
    public function showLogin(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // If user is already logged in, redirect to panel
        if (isset($_SESSION['user_authenticated']) && $_SESSION['user_authenticated'] === true) {
            $this->app->redirect('/panel');
            return;
        }

        // Check for expired session message
        if (isset($_GET['expired']) && $_GET['expired'] === '1') {
            FlashMsg::set('login_info', 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.', 'warning');
        }

        // Render login view
        $this->app->render('login', [
            'title' => 'Iniciar Sesión'
        ]);
    }

    /**
     * Process login form submission
     *
     * @return void
     */
    public function processLogin(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get form data
        $usuario = $_POST['usuario'] ?? '';
        $password = $_POST['password'] ?? '';

        // Validate input
        if (empty($usuario) || empty($password)) {
            FlashMsg::set('login_failed', 'Por favor, ingresa tu usuario y contraseña.', 'error');
            $this->app->redirect('/login');
            return;
        }

        // Get auth config
        $config = $this->app->get('config');
        $users = $config['auth']['users'] ?? [];

        // Check if user exists
        if (!isset($users[$usuario])) {
            FlashMsg::set('login_failed', 'Usuario o contraseña incorrectos.', 'error');
            $this->app->redirect('/login');
            return;
        }

        // Verify password
        if (!password_verify($password, $users[$usuario])) {
            FlashMsg::set('login_failed', 'Usuario o contraseña incorrectos.', 'error');
            $this->app->redirect('/login');
            return;
        }

        // Authentication successful - set session variables
        $_SESSION['user_authenticated'] = true;
        $_SESSION['username'] = $usuario;
        $_SESSION['last_activity'] = time();
        $_SESSION['login_time'] = time();

        // Redirect to panel
        $this->app->redirect('/panel');
    }

    /**
     * Logout user
     *
     * @return void
     */
    public function logout(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Destroy session
        session_unset();
        session_destroy();

        // Start new session for flash message
        session_start();
        FlashMsg::set('login_info', 'Has cerrado sesión correctamente.', 'success');

        // Redirect to login
        $this->app->redirect('/login');
    }

    /**
     * Show panel (authenticated page)
     *
     * @return void
     */
    public function showPanel(): void
    {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Get user info
        $username = $_SESSION['username'] ?? 'Usuario';
        $loginTime = $_SESSION['login_time'] ?? time();
        $config = $this->app->get('config');
        $sessionTimeout = $config['auth']['session_timeout'] ?? 60;

        // Render panel view
        $this->app->render('panel', [
            'title' => 'Panel de Control',
            'username' => $username,
            'loginTime' => $loginTime,
            'sessionTimeout' => $sessionTimeout,
        ]);
    }
}
