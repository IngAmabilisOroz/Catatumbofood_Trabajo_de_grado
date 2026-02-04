
<?php
// api/session_me.php
require_once __DIR__ . '/../app/core/Security.php';

start_secure_session();

if (!isset($_SESSION['user'])) {
    json_response(['ok' => false, 'error' => 'No autenticado'], 401);
}

json_response([
    'ok'     => true,
    'id'     => (int)($_SESSION['user']['id'] ?? 0),
    'email'  => $_SESSION['user']['email'] ?? '',
    'rol'    => $_SESSION['user']['rol'] ?? 'cliente',
    'nombre' => $_SESSION['user']['nombre'] ?? ''
]);
