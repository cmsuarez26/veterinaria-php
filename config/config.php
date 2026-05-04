<?php

/**
 * Configuración general de la aplicación
 */

// Cargar variables de entorno
if (file_exists(__DIR__ . '/../.env')) {
    $env_file = file_get_contents(__DIR__ . '/../.env');
    $lines = explode("\n", $env_file);

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || $line[0] === '#') continue;

        list($key, $value) = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($value));
    }
}

// Configuración de BD
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: 'admin1234');
define('DB_NAME', getenv('DB_NAME') ?: 'veterinaria');
define('DB_PORT', getenv('DB_PORT') ?: 3306);

// Configuración de aplicación
define('APP_NAME', getenv('APP_NAME') ?: 'Veterinaria');
define('APP_ENV',  getenv('APP_ENV')  ?: 'development');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');

// Configuración de sesión
define('SESSION_LIFETIME', getenv('SESSION_LIFETIME') ?: 3600);

// URL base — apunta a public/ que es el único punto de entrada
define('BASE_URL',    'http://localhost/veterinaria/public/');
define('VIEWS_PATH',  __DIR__ . '/../views/');
define('PUBLIC_PATH', __DIR__ . '/../public/');

// Zona horaria
date_default_timezone_set('America/Bogota');

// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// Manejo de errores
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}