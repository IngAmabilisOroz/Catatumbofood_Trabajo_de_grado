<?php
// models/ClienteModel.php
require_once __DIR__ . '/../app/config/database.php';

class ClienteModel {
    private PDO $db;
    public function __construct() { $this->db = DatabaseConnection::getConnection(); }

    public function getByUsuarioId(int $usuarioId): ?array {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE usuario_id = ?');
        $stmt->execute([$usuarioId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
