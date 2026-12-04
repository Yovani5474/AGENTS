<?php

/**
 * Punto de entrada principal de la aplicación
 */

// Cargar autoload de Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Cargar variables de entorno
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Configurar zona horaria
date_default_timezone_set('America/Lima');

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configurar reporte de errores
if (getenv('APP_DEBUG') === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Incluir rutas
require_once __DIR__ . '/../src/Routes/web.php';

// Si no hay ruta coincidente, mostrar 404
http_response_code(404);
echo '<h1>404 - Página no encontrada</h1>';
