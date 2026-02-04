<?php
// models/UsuarioModel.php
require_once __DIR__ . '/../app/config/database.php';

class UsuarioModel {
    private PDO $db;
    public function __construct() { $this->db = DatabaseConnection::getConnection(); }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ? AND estado = 'activo'");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public function updateUltimoAcceso(int $id): bool {
        $stmt = $this->db->prepare("UPDATE usuarios SET ultimo_acceso = CURRENT_TIMESTAMP WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    public function listAll(): array {
        $stmt = $this->db->query("SELECT id, nombre_completo, email, rol, estado, fecha_creacion, ultimo_acceso FROM usuarios ORDER BY id");
        return $stmt->fetchAll();
    }
    public function setEstado(int $id, string $estado): bool {
        $stmt = $this->db->prepare("UPDATE usuarios SET estado = ? WHERE id = ?");
        return $stmt->execute([$estado, $id]);
    }
}
