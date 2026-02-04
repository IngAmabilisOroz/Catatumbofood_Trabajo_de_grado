<?php
// api/login.php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

start_secure_session();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Método no permitido'], 405);
    exit;
}

$raw = file_get_contents('php://input');
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$input = null;
if (stripos($contentType, 'application/json') !== false) {
    $input = json_decode($raw, true);
} else {
    $input = $_POST ?: [];
}

$emailRaw = $input['email'] ?? '';
$password = $input['password'] ?? '';
$csrf     = $input['csrf'] ?? '';

$email = strtolower(trim($emailRaw));
$validEmail = filter_var($email, FILTER_VALIDATE_EMAIL);

if (!validate_csrf($csrf)) {
    log_error('login warn: CSRF inválido');
    json_response(['ok' => false, 'error' => 'CSRF token inválido'], 400);
    exit;
}

if (!$validEmail || $email === '' || $password === '') {
    log_error('login warn: credenciales faltantes o email inválido');
    json_response(['ok' => false, 'error' => 'Credenciales inválidas'], 400);
    exit;
}

try {
    $um = new UsuarioModel();
    $user = $um->findByEmail($email);
    if (!$user) {
        log_error('login warn: usuario no encontrado: ' . $email);
        json_response(['ok' => false, 'error' => 'Usuario o contraseña incorrectos'], 401);
        exit;
    }
    if (!password_verify($password, $user['password_hash'])) {
        log_error('login warn: password no coincide para: ' . $email);
        json_response(['ok' => false, 'error' => 'Usuario o contraseña incorrectos'], 401);
        exit;
    }

    regenerate_session_id();
    $_SESSION['user'] = [
        'id'     => (int)$user['id'],
        'nombre' => $user['nombre_completo'],
        'rol'    => $user['rol'],
        'email'  => $user['email'],
    ];
    $_SESSION['last_activity'] = time();
    $um->updateUltimoAcceso((int)$user['id']);

    json_response(['ok' => true, 'user' => $_SESSION['user']]);
} catch (Throwable $e) {
    log_error('login error: ' . $e->getMessage());
    json_response(['ok' => false, 'error' => 'Error interno'], 500);
}
