<?php

/**
 * Funciones auxiliares de la aplicación
 */

/**
 * Escapar contenido HTML
 */
function escape(string $string): string
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitizar entrada de texto (no usar en contraseñas)
 * FILTER_SANITIZE_STRING está deprecado en PHP 8 — se reemplaza por strip_tags + trim
 */
function sanitize(string $input): string
{
    return trim(strip_tags($input));
}

/**
 * Validar email
 */
function validateEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validar contraseña (mínimo 6 caracteres)
 */
function validatePassword(string $password): bool
{
    return strlen($password) >= 6;
}

/**
 * Hashear contraseña
 */
function hashPassword(string $password): string
{
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verificar contraseña
 */
function verifyPassword(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

/**
 * Verificar si el usuario está autenticado
 */
function isAuthenticated(): bool
{
    return isset($_SESSION['user_id']) && isset($_SESSION['user_email']);
}

/**
 * Obtener usuario de sesión
 */
function getAuthUser(): ?array
{
    if (!isAuthenticated()) {
        return null;
    }

    return [
        'id'    => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'],
        'rol'   => $_SESSION['user_role'] ?? 'veterinario'
    ];
}

/**
 * Redirigir a ruta
 */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '?route=' . $path);
    exit();
}

/**
 * Guardar mensaje flash en sesión
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message
    ];
}

/**
 * Obtener y limpiar mensaje flash
 */
function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Formato de fecha largo
 */
function formatDate(string $date): string
{
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : '-';
}

/**
 * Formato de fecha corta
 */
function formatDateShort(string $date): string
{
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y', $timestamp) : '-';
}

/**
 * Formato de dinero
 */
function formatMoney(float $amount): string
{
    return '$' . number_format($amount, 2, ',', '.');
}

/**
 * Generar token CSRF
 */
function generateCSRFToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validar token CSRF
 */
function validateCSRFToken(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Obtener valor POST sanitizado (no usar para contraseñas)
 */
function getPost(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? sanitize($_POST[$key]) : $default;
}

/**
 * Obtener valor GET sanitizado
 */
function getGet(string $key, string $default = ''): string
{
    return isset($_GET[$key]) ? sanitize($_GET[$key]) : $default;
}

/**
 * Obtener valor POST crudo — usar para contraseñas y datos sensibles
 */
function getRawPost(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

