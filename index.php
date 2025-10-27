<?php

// Iniciamos la sesión del usuario (necesario para login, logout, etc.)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definimos la ruta base del proyecto (útil para incluir archivos fácilmente)
define('BASE_PATH', __DIR__);

// Intento de detectar BASE_URL automáticamente (útil para enlaces)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\');
$baseUrl = rtrim($scheme . '://' . $host . $scriptDir, '/');
define('BASE_URL', $baseUrl);

// Opcional: activar display_errors en entorno de desarrollo
$debug = getenv('DEBUG') ?: ($_ENV['DEBUG'] ?? '0');
if ($debug === '1' || $debug === 'true') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

// Incluimos el archivo que controla las rutas
require_once BASE_PATH . '/app/core/App.php';
require_once BASE_PATH . '/app/core/Controller.php';

// Instanciamos la aplicación principal
$app = new App();

