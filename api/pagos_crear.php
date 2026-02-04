<?php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/PagoModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
start_secure_session();
enforce_auth(['cliente','admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { json_response(['ok'=>false,'error'=>'Método no permitido'],405); exit; }
$input = json_decode(file_get_contents('php://input'), true);
$csrf  = $input['csrf'] ?? '';
if (!validate_csrf($csrf)) { json_response(['ok'=>false,'error'=>'CSRF inválido'],400); exit; }
$monto = (float)($input['monto'] ?? 0);
$referencia = trim($input['referencia'] ?? '');
$fecha_pago = $input['fecha_pago'] ?? '';
$comprobante_path = $input['comprobante_path'] ?? '';
$observaciones = trim($input['observaciones'] ?? '');
if ($monto <= 0 || $referencia === '' || $fecha_pago === '' || $comprobante_path === '') { json_response(['ok'=>false,'error'=>'Datos incompletos'],400); exit; }
try {
    $cm = new ClienteModel();
    $cli = $cm->getByUsuarioId((int)$_SESSION['user']['id']);
    if (!$cli) { json_response(['ok'=>false,'error'=>'Cliente no asociado'],400); exit; }
    $pm = new PagoModel();
    $id = $pm->crear([
        'cliente_id'       => (int)$cli['id'],
        'monto'            => $monto,
        'referencia'       => $referencia,
        'fecha_pago'       => $fecha_pago,
        'comprobante_path' => $comprobante_path,
        'observaciones'    => $observaciones
    ]);
    json_response(['ok'=>true, 'id'=>$id]);
} catch (Throwable $e) {
    log_error('pagos_crear error: '.$e->getMessage());
    json_response(['ok'=>false,'error'=>'Error interno'],500);
}
