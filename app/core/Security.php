<?php
// app/core/Security.php

function start_secure_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        $params = session_get_cookie_params();
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => $params['path'] ?? '/',
            'domain'   => $params['domain'] ?? '',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function regenerate_session_id(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

function json_response(array $payload, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function validate_csrf(?string $token): bool {
    return isset($_SESSION['csrf_token'], $token) && hash_equals($_SESSION['csrf_token'], $token);
}

function log_error(string $message): void {
    $date = date('Y-m-d');
    $logPath = __DIR__ . "/../../logs/app-$date.log";
    @mkdir(dirname($logPath), 0775, true);
    file_put_contents($logPath, '['.date('H:i:s').'] '.$message.PHP_EOL, FILE_APPEND);
}

function enforce_auth(array $roles = []): void {
    start_secure_session();
    if (empty($_SESSION['user'])) {
        http_response_code(401);
        echo 'No autorizado';
        exit;
    }
    if ($roles) {
        $rol = $_SESSION['user']['rol'] ?? '';
        if (!in_array($rol, $roles, true)) {
            http_response_code(403);
            echo 'Prohibido';
            exit;
        }
    }
}
