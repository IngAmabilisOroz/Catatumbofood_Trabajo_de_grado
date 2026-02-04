<?php
// models/CuentaBancariaModel.php
require_once __DIR__ . '/../app/config/database.php';

class CuentaBancariaModel {
    private PDO $db;
    public function __construct() { $this->db = DatabaseConnection::getConnection(); }

    public function listarActivas(): array {
        $stmt = $this->db->query(
            "SELECT id, banco, tipo_cuenta, numero_cuenta, titular, moneda
             FROM cuentas_bancarias
             WHERE estado = 'activa'
             ORDER BY banco"
        );
        return $stmt->fetchAll();
    }
}
