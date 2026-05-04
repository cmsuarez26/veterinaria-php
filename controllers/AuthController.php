<?php

/**
 * Controlador de Autenticación
 */

class AuthController
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Mostrar formulario de login
     */
    public function loginForm(): void
    {
        if (isAuthenticated()) {
            redirect('dashboard');
        }

        $flash = getFlash();
        require VIEWS_PATH . 'auth/login.php';
    }

    /**
     * Procesar login
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('login');
        }

        $email    = getPost('email');
        $password = getRawPost('password');

        $result = $this->usuarioModel->autenticar($email, $password);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('dashboard');
        } else {
            setFlash('error', $result['message']);
            redirect('login');
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout(): void
    {
        session_destroy();
        redirect('login');
    }

    /**
     * Mostrar formulario de registro
     */
    public function registerForm(): void
    {
        if (!isAuthenticated()) {
            redirect('login');
        }

        $user = getAuthUser();
        if ($user['rol'] !== 'admin') {
            redirect('dashboard');
        }

        $flash = getFlash();
        require VIEWS_PATH . 'auth/register.php';
    }

    /**
     * Procesar registro
     */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('register');
        }

        if (!isAuthenticated()) {
            redirect('login');
        }

        $user = getAuthUser();
        if ($user['rol'] !== 'admin') {
            redirect('dashboard');
        }

        if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
            setFlash('error', 'Token de seguridad inválido');
            redirect('register');
        }

        $email            = getPost('email');
        $password         = getRawPost('password');
        $password_confirm = getRawPost('password_confirm');
        $rol              = getPost('rol', 'veterinario');

        if ($password !== $password_confirm) {
            setFlash('error', 'Las contraseñas no coinciden');
            redirect('register');
        }

        $result = $this->usuarioModel->crear($email, $password, $rol);

        if ($result['success']) {
            setFlash('success', $result['message']);
            redirect('register');
        } else {
            setFlash('error', $result['message']);
            redirect('register');
        }
    }
}