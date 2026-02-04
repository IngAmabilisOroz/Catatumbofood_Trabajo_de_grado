-- Esquema completo y datos demo
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre_completo VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  rol ENUM('admin','validador','cliente') NOT NULL,
  estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
  password_hash VARCHAR(255) NOT NULL,
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_acceso TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  empresa VARCHAR(160) NOT NULL,
  rif VARCHAR(20) NULL,
  telefono VARCHAR(30) NULL,
  direccion VARCHAR(255) NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS cuentas_bancarias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  banco VARCHAR(80) NOT NULL,
  tipo_cuenta ENUM('corriente','ahorro') NOT NULL,
  numero_cuenta VARCHAR(34) NOT NULL,
  titular VARCHAR(120) NOT NULL,
  moneda ENUM('VES','USD') NOT NULL,
  estado ENUM('activa','inactiva') NOT NULL DEFAULT 'activa',
  fecha_creacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pagos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  monto DECIMAL(14,2) NOT NULL,
  referencia VARCHAR(64) NOT NULL,
  fecha_pago DATE NOT NULL,
  comprobante_path VARCHAR(255) NOT NULL,
  estado ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
  observaciones TEXT NULL,
  fecha_subida TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  validador_id INT NULL,
  fecha_validacion TIMESTAMP NULL DEFAULT NULL,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  FOREIGN KEY (validador_id) REFERENCES usuarios(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE usuarios ADD INDEX idx_email_estado (email, estado);
ALTER TABLE pagos ADD INDEX idx_estado_subida (estado, fecha_subida);
ALTER TABLE pagos ADD INDEX idx_cliente (cliente_id);
ALTER TABLE pagos ADD INDEX idx_validacion (fecha_validacion, estado);

INSERT INTO usuarios (nombre_completo, email, rol, estado, password_hash)
VALUES
('Administrador General', 'admin@example.com', 'admin', 'activo', ''),
('Validador Demo', 'validador@example.com', 'validador', 'activo', ''),
('Cliente Demo 1', 'cliente1@example.com', 'cliente', 'activo', '');

INSERT INTO clientes (usuario_id, empresa, rif, telefono, direccion)
VALUES
((SELECT id FROM usuarios WHERE email='cliente1@example.com'), 'Gimnasio Demo', 'J-12345678-1', '0412-0000000', 'Av. Principal #123');
