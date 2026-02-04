<?php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/PagoModel.php';
start_secure_session();
enforce_auth(['validador','admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_response(['ok'=>false,'error'=>'Método no permitido'],405); exit; }
$input = json_decode(file_get_contents('php://input'), true);
$csrf = $input['csrf'] ?? '';
if (!validate_csrf($csrf)) { json_response(['ok'=>false,'error'=>'CSRF inválido'],400); exit; }
$id = (int)($input['id'] ?? 0);
$estado = $input['estado'] ?? '';
$obs = trim($input['observaciones'] ?? '');
if ($id <= 0 || !in_array($estado, ['aprobado','rechazado'], true)) { json_response(['ok'=>false,'error'=>'Datos inválidos'],400); exit; }
try {
    $pm = new PagoModel();
    $ok = $pm->actualizarEstado($id, $estado, $obs, (int)$_SESSION['user']['id']);
    json_response(['ok'=>$ok]);
} catch (Throwable $e) {
    log_error('actualizar_estado error: '.$e->getMessage());
    json_response(['ok'=>false,'error'=>'Error interno'],500);
}
