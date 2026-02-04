<?php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/PagoModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
start_secure_session();
enforce_auth(['cliente','admin']);
$estado = $_GET['estado'] ?? null;
if ($estado && !in_array($estado, ['pendiente','aprobado','rechazado'], true)) $estado = null;
try {
    $cm = new ClienteModel();
    $cliente = $cm->getByUsuarioId((int)$_SESSION['user']['id']);
    if (!$cliente) { json_response(['ok'=>false,'error'=>'Cliente no asociado'],400); exit; }
    $pm = new PagoModel();
    $rows = $pm->listarPorCliente((int)$cliente['id'], $estado);
    json_response(['ok'=>true, 'rows'=>$rows]);
} catch (Throwable $e) {
    log_error('pagos_cliente error: '.$e->getMessage());
    json_response(['ok'=>false,'error'=>'Error interno'],500);
}
