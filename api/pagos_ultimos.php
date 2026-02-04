
<?php
// api/pagos_ultimos.php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/PagoModel.php';

start_secure_session();
enforce_auth(['admin','validador']);

try {
    $pm = new PagoModel();
    $rows = $pm->ultimosRegistros(10);

    $rows = array_map(function($r){
        return [
            'id'           => (int)$r['id'],
            'cliente'      => $r['cliente'],
            'monto'        => (float)$r['monto'],
            'estado'       => $r['estado'],
            'fecha_subida' => $r['fecha_subida'],
        ];
    }, $rows);

    json_response(['ok' => true, 'rows' => $rows]);
} catch (Throwable $e) {
    log_error('ultimos error: ' . $e->getMessage());
    json_response(['ok' => false, 'error' => 'Error interno'], 500);
}
