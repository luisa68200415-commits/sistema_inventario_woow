<?php

// Iniciamos la sesión del usuario (necesario para login, logout, etc.)
session_start();

// Definimos la ruta base del proyecto (útil para incluir archivos fácilmente)
define('BASE_PATH', __DIR__);

// Incluimos el archivo que controla las rutas
require_once BASE_PATH . '/app/core/App.php';
require_once BASE_PATH . '/app/core/Controller.php';

// Instanciamos la aplicación principal
$app = new App();
