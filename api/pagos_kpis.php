<?php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../models/PagoModel.php';
start_secure_session();
enforce_auth(['admin','validador']);
try {
    $pm = new PagoModel();
    $kpis = $pm->kpisHoy();
    $tendencia = $pm->tendenciaVsAyer();
    $semana = $pm->volumenSemana();
    $dist = $pm->distribucionEstados();
    json_response(['ok'=>true, 'kpis'=>$kpis, 'tendencia'=>$tendencia, 'semana'=>$semana, 'dist'=>$dist]);
} catch (Throwable $e) {
    log_error('kpis error: '.$e->getMessage());
    json_response(['ok'=>false,'error'=>'Error interno'],500);
}
