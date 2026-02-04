
<?php
// api/logout.php
require_once __DIR__ . '/../app/core/Security.php';

start_secure_session();
header('Content-Type: application/json; charset=utf-8');

// 1) Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Método no permitido'], 405);
    exit;
}

// 2) Validar CSRF (usando el mismo token de la página)
$raw   = file_get_contents('php://input');
$input = [];
if (!empty($_SERVER['CONTENT_TYPE']) && stripos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
    $input = json_decode($raw, true) ?: [];
} else {
    $input = $_POST ?: [];
}
$csrf = $input['csrf'] ?? '';
if (!validate_csrf($csrf)) {
    json_response(['ok' => false, 'error' => 'CSRF inválido'], 400);
    exit;
}

// 3) Limpiar sesión y cookie
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Única salida JSON
json_response(['ok' => true]);
