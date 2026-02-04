<?php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/PagoModel.php';

start_secure_session();
enforce_auth(['validador','admin']);

$offset = max(0, (int)($_GET['offset'] ?? 0));
$limit  = min(100, max(1, (int)($_GET['limit'] ?? 20)));

try {
    $pm = new PagoModel();
    $rows = $pm->listarPendientes($offset, $limit);
    $total = $pm->contarPendientes();
    json_response(['ok'=>true, 'rows'=>$rows, 'total'=>$total, 'offset'=>$offset, 'limit'=>$limit]);
} catch (Throwable $e) {
    log_error('listar_pendientes error: '.$e->getMessage());
    json_response(['ok'=>false,'error'=>'Error interno'],500);
}
