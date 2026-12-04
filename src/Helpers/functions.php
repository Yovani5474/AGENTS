<?php

use App\App;

/**
 * Obtener instancia de la aplicación
 */
function app()
{
    return App::getInstance();
}

/**
 * Obtener configuración
 */
function config($key, $default = null)
{
    return app()->config($key, $default);
}

/**
 * Obtener conexión a base de datos
 */
function db()
{
    return app()->db();
}

/**
 * Redirigir a una URL
 */
function redirect($url)
{
    header("Location: $url");
    exit;
}

/**
 * Obtener URL base
 */
function url($path = '')
{
    $baseUrl = config('app.url');
    return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
}

/**
 * Obtener valor de sesión
 */
function session($key, $default = null)
{
    return $_SESSION[$key] ?? $default;
}

/**
 * Establecer valor de sesión
 */
function session_put($key, $value)
{
    $_SESSION[$key] = $value;
}

/**
 * Eliminar valor de sesión
 */
function session_forget($key)
{
    unset($_SESSION[$key]);
}

/**
 * Verificar si usuario está autenticado
 */
function auth()
{
    return session('user_id') !== null;
}

/**
 * Verificar si usuario regular está autenticado
 */
function user_authenticated()
{
    return session('user_account_id') !== null;
}

/**
 * Obtener usuario autenticado
 */
function user()
{
    if (!auth()) {
        return null;
    }
    
    $userId = session('user_id');
    return db()->fetchOne(
        "SELECT * FROM users WHERE id = ?",
        [$userId]
    );
}

/**
 * Escapar HTML
 */
function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Generar token CSRF
 */
function csrf_token()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function csrf_verify($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generar input CSRF oculto
 */
function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Obtener método HTTP actual
 */
function method()
{
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Obtener input de solicitud
 */
function input($key, $default = null)
{
    $method = method();
    
    if ($method === 'GET') {
        return $_GET[$key] ?? $default;
    }
    
    if ($method === 'POST') {
        return $_POST[$key] ?? $default;
    }
    
    return $default;
}

/**
 * Obtener todos los inputs
 */
function all()
{
    return method() === 'GET' ? $_GET : $_POST;
}

/**
 * Respuesta JSON
 */
function json($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Respuesta de error
 */
function abort($status = 404, $message = 'Not Found')
{
    http_response_code($status);
    echo "<h1>$status - $message</h1>";
    exit;
}

/**
 * Verificar si es solicitud AJAX
 */
function is_ajax()
{
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Obtener IP del cliente
 */
function client_ip()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Registrar en log
 */
function logger($message, $level = 'info')
{
    $date = date('Y-m-d H:i:s');
    $logMessage = "[$date] [$level] $message\n";
    file_put_contents(__DIR__ . '/../../storage/logs/app.log', $logMessage, FILE_APPEND);
}

/**
 * Formatear fecha
 */
function format_date($date, $format = 'd/m/Y')
{
    return date($format, strtotime($date));
}

/**
 * Calcular edad desde fecha de nacimiento
 */
function calculate_age($birthdate)
{
    $birth = new DateTime($birthdate);
    $today = new DateTime();
    return $today->diff($birth)->y;
}

/**
 * Estados de solicitud disponibles
 */
function student_statuses()
{
    return [
        'pending' => 'Pendiente',
        'received' => 'Recibido',
        'in_review' => 'En Revisión',
        'qualified' => 'Calificado',
        'contacted' => 'Contactado',
        'scheduled' => 'Agendado',
        'enrolled' => 'Matriculado',
        'rejected' => 'Rechazado',
        'paused' => 'Pausado',
    ];
}

/**
 * Etiqueta en español de un estado de estudiante
 */
function status_label($status)
{
    $statuses = student_statuses();
    return $statuses[$status] ?? $status;
}

/**
 * Verificar si el usuario actual tiene uno de los roles dados
 */
function has_role(...$roles)
{
    $userRole = session('user_role');
    return $userRole !== null && in_array($userRole, $roles, true);
}

/**
 * Exigir rol: redirige o aborta si no cumple
 */
function require_role(array $roles)
{
    if (!auth()) {
        redirect(url('/wp-admin'));
    }
    if (!has_role(...$roles)) {
        abort(403, 'No tiene permisos para acceder a esta sección');
    }
}

/**
 * Registrar acción en audit_logs
 */
function audit_log($action, $module, $entityType = null, $entityId = null, $oldValues = null, $newValues = null)
{
    db()->execute(
        "INSERT INTO audit_logs (user_id, action, module, entity_type, entity_id, old_values, new_values, ip_address, user_agent)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
        [
            session('user_id'),
            $action,
            $module,
            $entityType,
            $entityId,
            $oldValues !== null ? json_encode($oldValues) : null,
            $newValues !== null ? json_encode($newValues) : null,
            client_ip(),
            $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]
    );
}
