<?php

// Cargar helpers
require_once __DIR__ . '/../Helpers/functions.php';

// Obtener la ruta solicitada
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remover query string si existe
$requestUri = strtok($requestUri, '?');

// Rutas definidas
$routes = [
    'GET' => [
        '/' => 'PublicController@index',
        '/seguimiento' => 'PublicController@showTracking',
        '/register' => 'UserAccountController@showRegisterForm',
        '/login' => 'UserAccountController@showLoginForm',
        '/verify' => 'UserAccountController@showVerifyForm',
        '/wp-admin' => 'AuthController@showLoginForm',
        '/wp-admin/dashboard' => 'DashboardController@index',
        '/wp-admin/students' => 'StudentController@index',
        '/wp-admin/students/create' => 'StudentController@create',
        '/wp-admin/students/{id}' => 'StudentController@show',
        '/wp-admin/users' => 'AdminUserController@index',
        '/wp-admin/users/create' => 'AdminUserController@create',
        '/wp-admin/users/{id}/edit' => 'AdminUserController@edit',
        '/api/dni/{dni}' => 'DniController@consult',
    ],
    'POST' => [
        '/register' => 'UserAccountController@register',
        '/login' => 'UserAccountController@login',
        '/verify' => 'UserAccountController@verify',
        '/resend-verification' => 'UserAccountController@resendVerification',
        '/logout' => 'UserAccountController@logout',
        '/wp-admin/login' => 'AuthController@login',
        '/wp-admin/logout' => 'AuthController@logout',
        '/wp-admin/students' => 'StudentController@store',
        '/wp-admin/students/{id}/status' => 'StudentController@updateStatus',
        '/wp-admin/students/{id}/communications' => 'StudentController@storeCommunication',
        '/wp-admin/students/{id}/appointments' => 'StudentController@storeAppointment',
        '/wp-admin/alerts/{id}/resolve' => 'DashboardController@resolveAlert',
        '/wp-admin/alerts/{id}/dismiss' => 'DashboardController@dismissAlert',
        '/wp-admin/users' => 'AdminUserController@store',
        '/wp-admin/users/{id}' => 'AdminUserController@update',
        '/wp-admin/users/{id}/toggle' => 'AdminUserController@toggleStatus',
        '/' => 'PublicController@store',
        '/seguimiento' => 'PublicController@track',
    ],
];

// Función para coincidir ruta
function matchRoute($requestUri, $routes, $requestMethod)
{
    foreach ($routes[$requestMethod] as $pattern => $handler) {
        // Convertir parámetros {id} a regex
        $regex = preg_replace('/\{([a-zA-Z]+)\}/', '([^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';
        
        if (preg_match($regex, $requestUri, $matches)) {
            array_shift($matches); // Remover el match completo
            return [
                'handler' => $handler,
                'params' => $matches
            ];
        }
    }
    return null;
}

// Intentar coincidir ruta
$route = matchRoute($requestUri, $routes, $requestMethod);

if ($route) {
    // Extraer controlador y método
    [$controllerName, $methodName] = explode('@', $route['handler']);
    
    // Construir nombre completo de la clase
    $controllerClass = "App\\Controllers\\$controllerName";
    
    // Verificar CSRF para POST
    if ($requestMethod === 'POST') {
        $token = input('csrf_token');
        if (!csrf_verify($token)) {
            if (is_ajax()) {
                json(['error' => 'Token CSRF inválido'], 403);
            }
            session_put('error', 'Token CSRF inválido');
            redirect(url('/login'));
        }
    }
    
    // Instanciar controlador y llamar método
    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        if (method_exists($controller, $methodName)) {
            call_user_func_array([$controller, $methodName], $route['params']);
            exit;
        } else {
            abort(404, "Método $methodName no encontrado");
        }
    } else {
        abort(404, "Controlador $controllerClass no encontrado");
    }
} else {
    // Ruta no encontrada
    abort(404);
}
