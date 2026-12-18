<?php

require_once __DIR__ . '/Cliente.php';
require_once __DIR__ . '/../config/database.php';

class ClienteModel {
    private ?PDO $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        if ($this->db === null) {
            throw new Exception("Error de conexión: No se ha podido conectar a la base de datos.");
        }
    }

    /**
     * @return Cliente[]
     */
    public function getAll(): array {
        $sql = "SELECT cliente_id, nombre, apellido, email, telefono FROM clientes ORDER BY cliente_id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $clientes = [];
        foreach ($filas as $fila) {
            $clientes[] = $this->mapearCliente($fila);
        }

        return $clientes;
    }

    public function getById(int $clienteId): ?Cliente {
        $sql = "SELECT cliente_id, nombre, apellido, email, telefono FROM clientes WHERE cliente_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clienteId]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            return null;
        }

        return $this->mapearCliente($fila);
    }

    public function crear(Cliente $cliente): bool {
        $sql = "INSERT INTO clientes (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $resultado = $stmt->execute([
            $cliente->getNombre(),
            $cliente->getApellido(),
            $cliente->getEmail(),
            $cliente->getTelefono() !== '' ? $cliente->getTelefono() : null
        ]);

        if ($resultado) {
            $cliente->setClienteId((int) $this->db->lastInsertId());
        }

        return $resultado;
    }

    public function actualizar(Cliente $cliente): bool {
        $sql = "UPDATE clientes SET nombre = ?, apellido = ?, email = ?, telefono = ? WHERE cliente_id = ?";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $cliente->getNombre(),
            $cliente->getApellido(),
            $cliente->getEmail(),
            $cliente->getTelefono() !== '' ? $cliente->getTelefono() : null,
            $cliente->getClienteId()
        ]);
    }

    public function tieneVentasAsociadas(int $clienteId): bool {
        $sql = "SELECT COUNT(*) AS total FROM ventas WHERE cliente_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clienteId]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        return ((int) ($fila['total'] ?? 0)) > 0;
    }

    public function eliminar(int $clienteId): bool {
        if ($this->tieneVentasAsociadas($clienteId)) {
            throw new RuntimeException("No se puede eliminar el cliente porque tiene ventas asociadas.");
        }

        $sql = "DELETE FROM clientes WHERE cliente_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$clienteId]);

        return $stmt->rowCount() > 0;
    }

    private function mapearCliente(array $fila): Cliente {
        return new Cliente(
            (int) $fila['cliente_id'],
            (string) $fila['nombre'],
            (string) $fila['apellido'],
            (string) $fila['email'],
            (string) ($fila['telefono'] ?? '')
        );
    }
}
