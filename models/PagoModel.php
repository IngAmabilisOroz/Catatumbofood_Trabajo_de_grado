
<?php
// models/PagoModel.php
require_once __DIR__ . '/../app/config/database.php';

class PagoModel {
    private PDO $db;
    public function __construct() { $this->db = DatabaseConnection::getConnection(); }

    public function crear(array $data): int {
        $sql = "INSERT INTO pagos (cliente_id, monto, referencia, fecha_pago, comprobante_path, estado, observaciones, fecha_subida)
                VALUES (:cliente_id, :monto, :referencia, :fecha_pago, :comprobante_path, 'pendiente', :observaciones, CURRENT_TIMESTAMP)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':cliente_id'       => $data['cliente_id'],
            ':monto'            => $data['monto'],
            ':referencia'       => $data['referencia'],
            ':fecha_pago'       => $data['fecha_pago'],
            ':comprobante_path' => $data['comprobante_path'],
            ':observaciones'    => $data['observaciones'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function listarPendientes(int $offset, int $limit): array {
        $sql = "SELECT p.id, c.empresa AS nombre_cliente, p.monto, p.fecha_subida, p.comprobante_path
                FROM pagos p
                JOIN clientes c ON c.id = p.cliente_id
                WHERE p.estado = 'pendiente'
                ORDER BY p.fecha_subida ASC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function contarPendientes(): int {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM pagos WHERE estado = 'pendiente'");
        $row = $stmt->fetch();
        return (int)$row['total'];
    }

    public function obtenerPorId(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT p.*, u.nombre_completo AS validador_nombre, c.empresa AS cliente_nombre
             FROM pagos p
             LEFT JOIN usuarios u ON u.id = p.validador_id
             JOIN clientes c ON c.id = p.cliente_id
             WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function actualizarEstado(int $id, string $estado, ?string $obs, int $validadorId): bool {
        $sql = "UPDATE pagos
                SET estado = :estado, observaciones = :obs, validador_id = :validador_id, fecha_validacion = CURRENT_TIMESTAMP
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':estado'       => $estado,
            ':obs'          => $obs,
            ':validador_id' => $validadorId,
            ':id'           => $id
        ]);
    }

    public function listarPorCliente(int $clienteId, ?string $estado = null): array {
        $sql = "SELECT * FROM pagos WHERE cliente_id = :cid";
        $params = [':cid' => $clienteId];
        if ($estado) { $sql .= " AND estado = :est"; $params[':est'] = $estado; }
        $sql .= " ORDER BY fecha_subida DESC LIMIT 50";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function kpisHoy(): array {
        $sqlTotalHoy        = "SELECT COALESCE(SUM(monto),0) AS total FROM pagos WHERE DATE(fecha_subida) = CURDATE()";
        $sqlVerificados24   = "SELECT COUNT(*) AS total FROM pagos WHERE estado IN ('aprobado','rechazado') AND fecha_validacion >= (NOW() - INTERVAL 1 DAY)";
        $sqlPendientes      = "SELECT COUNT(*) AS total FROM pagos WHERE estado = 'pendiente'";
        $sqlClientesActivos = "SELECT COUNT(*) AS total FROM usuarios WHERE rol = 'cliente' AND estado = 'activo'";
        $res = [];
        $res['total_hoy']        = (float)$this->db->query($sqlTotalHoy)->fetch()['total'];
        $res['verificados_24h']  = (int)$this->db->query($sqlVerificados24)->fetch()['total'];
        $res['pendientes']       = (int)$this->db->query($sqlPendientes)->fetch()['total'];
        $res['clientes_activos'] = (int)$this->db->query($sqlClientesActivos)->fetch()['total'];
        return $res;
    }

    public function tendenciaVsAyer(): array {
        $sqlHoy  = "SELECT COALESCE(SUM(monto),0) AS total FROM pagos WHERE DATE(fecha_subida) = CURDATE()";
        $sqlAyer = "SELECT COALESCE(SUM(monto),0) AS total FROM pagos WHERE DATE(fecha_subida) = (CURDATE() - INTERVAL 1 DAY)";
        $hoy  = (float)$this->db->query($sqlHoy)->fetch()['total'];
        $ayer = (float)$this->db->query($sqlAyer)->fetch()['total'];
        $pct = $ayer > 0 ? round((($hoy - $ayer) / $ayer) * 100, 2) : ($hoy > 0 ? 100.0 : 0.0);
        return ['hoy' => $hoy, 'ayer' => $ayer, 'pct' => $pct];
    }

    public function volumenSemana(): array {
        $sql = "SELECT DATE_FORMAT(fecha_subida, '%W') AS dia, COALESCE(SUM(monto),0) AS total
                FROM pagos
                WHERE YEARWEEK(fecha_subida, 1) = YEARWEEK(CURDATE(), 1)
                GROUP BY dia";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function distribucionEstados(): array {
        $sql = "SELECT estado, COUNT(*) AS total FROM pagos GROUP BY estado";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function ultimosRegistros(int $limit = 10): array {
        $stmt = $this->db->prepare(
            "SELECT p.id, c.empresa AS cliente, p.monto, p.estado, p.fecha_subida
             FROM pagos p
             JOIN clientes c ON c.id = p.cliente_id
             ORDER BY p.fecha_subida DESC
             LIMIT :lim"
        );
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
