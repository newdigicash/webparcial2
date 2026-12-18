<?php

require_once __DIR__ . '/Producto.php';
require_once __DIR__ . '/../config/database.php';

class ProductoModel {
    private ?PDO $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        if ($this->db === null) {
            throw new Exception("Error de conexión: No se ha podido conectar a la base de datos.");
        }
    }

    /**
     * @return Producto[]
     */
    public function getAll(): array {
        $sql = "SELECT producto_id, nombre, descripcion, precio, stock FROM productos ORDER BY producto_id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $productos = [];
        foreach ($filas as $fila) {
            $productos[] = $this->mapearProducto($fila);
        }

        return $productos;
    }

    public function getById(int $productoId): ?Producto {
        $sql = "SELECT producto_id, nombre, descripcion, precio, stock FROM productos WHERE producto_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productoId]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            return null;
        }

        return $this->mapearProducto($fila);
    }

    public function crear(Producto $producto): bool {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $resultado = $stmt->execute([
            $producto->getNombre(),
            $producto->getDescripcion() !== '' ? $producto->getDescripcion() : null,
            $producto->getPrecio(),
            $producto->getStock()
        ]);

        if ($resultado) {
            $producto->setProductoId((int) $this->db->lastInsertId());
        }

        return $resultado;
    }

    public function actualizar(Producto $producto): bool {
        $sql = "UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, stock = ? WHERE producto_id = ?";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $producto->getNombre(),
            $producto->getDescripcion() !== '' ? $producto->getDescripcion() : null,
            $producto->getPrecio(),
            $producto->getStock(),
            $producto->getProductoId()
        ]);
    }

    public function tieneDetallesVenta(int $productoId): bool {
        $sql = "SELECT COUNT(*) AS total FROM detalle_venta WHERE producto_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productoId]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        return ((int) ($fila['total'] ?? 0)) > 0;
    }

    public function eliminar(int $productoId): bool {
        if ($this->tieneDetallesVenta($productoId)) {
            throw new RuntimeException("No se puede eliminar el producto porque forma parte de una venta.");
        }

        $sql = "DELETE FROM productos WHERE producto_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$productoId]);

        return $stmt->rowCount() > 0;
    }

    private function mapearProducto(array $fila): Producto {
        return new Producto(
            (int) $fila['producto_id'],
            (string) $fila['nombre'],
            (string) ($fila['descripcion'] ?? ''),
            (float) $fila['precio'],
            (int) $fila['stock']
        );
    }
}
