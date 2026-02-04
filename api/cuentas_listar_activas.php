
<?php
// api/cuentas_listar_activas.php
require_once __DIR__ . '/../app/core/Security.php';
require_once __DIR__ . '/../app/config/database.php';

start_secure_session();
enforce_auth(['cliente','validador','admin']); // cualquier rol puede ver cuentas

try {
    $pdo = DatabaseConnection::getConnection();

    // Lista exactamente las activas (minúsculas)
    $sql = "SELECT id, banco, tipo_cuenta, numero_cuenta, titular, moneda, estado
            FROM cuentas_bancarias
            WHERE estado = 'activo'
            ORDER BY fecha_creacion DESC";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mapea lo que usa tu front (id, banco, tipo_cuenta, moneda)
    $cuentas = array_map(function($r){
        return [
            'id'          => (int)$r['id'],
            'banco'       => $r['banco'],
            'tipo_cuenta' => $r['tipo_cuenta'],
            'moneda'      => $r['moneda'],
        ];
    }, $rows);

    json_response(['ok' => true, 'cuentas' => $cuentas]);
} catch (Throwable $e) {
    log_error('cuentas_listar_activas error: ' . $e->getMessage());
    json_response(['ok' => false, 'error' => 'Error interno'], 500);
}
