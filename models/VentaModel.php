<?php

require_once __DIR__ . '/Venta.php';
require_once __DIR__ . '/DetalleVenta.php';
require_once __DIR__ . '/../config/database.php';

class VentaModel {
    private ?PDO $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conectar();
        if ($this->db === null) {
            throw new Exception("Error de conexión: No se ha podido conectar a la base de datos.");
        }
    }

    /**
     * @return Venta[]
     */
    public function getAll(): array {
        $sql = "SELECT v.venta_id, v.cliente_id, v.fecha_venta, v.estado,
                       v.subtotal, v.iva, v.descuento, v.total,
                       CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre
                FROM ventas v
                INNER JOIN clientes c ON c.cliente_id = v.cliente_id
                ORDER BY v.venta_id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $ventas = [];
        foreach ($filas as $fila) {
            $ventas[] = $this->mapearVenta($fila);
        }

        return $ventas;
    }

    public function getById(int $ventaId): ?Venta {
        $sql = "SELECT v.venta_id, v.cliente_id, v.fecha_venta, v.estado,
                       v.subtotal, v.iva, v.descuento, v.total,
                       CONCAT(c.nombre, ' ', c.apellido) AS cliente_nombre
                FROM ventas v
                INNER JOIN clientes c ON c.cliente_id = v.cliente_id
                WHERE v.venta_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ventaId]);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fila) {
            return null;
        }

        return $this->mapearVenta($fila);
    }

    /**
     * @return DetalleVenta[]
     */
    public function getDetallesByVentaId(int $ventaId): array {
        $sql = "SELECT d.detalle_id, d.venta_id, d.producto_id, d.cantidad,
                       d.precio_unitario, d.subtotal, p.nombre AS producto_nombre
                FROM detalle_venta d
                INNER JOIN productos p ON p.producto_id = d.producto_id
                WHERE d.venta_id = ?
                ORDER BY d.detalle_id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$ventaId]);
        $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $detalles = [];
        foreach ($filas as $fila) {
            $detalles[] = new DetalleVenta(
                (int) $fila['detalle_id'],
                (int) $fila['venta_id'],
                (int) $fila['producto_id'],
                (int) $fila['cantidad'],
                (float) $fila['precio_unitario'],
                (float) $fila['subtotal'],
                (string) $fila['producto_nombre']
            );
        }

        return $detalles;
    }

    /**
     * Crea una venta en estado 'I':
     * 1. Valida stock y inserta cabecera en 'I'.
     * 2. Inserta detalle y resta stock (sin transacciones).
     * 3. Calcula subtotal, IVA 15%, valida descuento y actualiza total en cabecera.
     *
     * @param array<int, array{producto_id: int, cantidad: int}> $items
     */
    public function registrarVenta(int $clienteId, array $items, float $descuentoSolicitado): int {
        if (empty($items)) {
            throw new InvalidArgumentException("Debe agregar al menos un producto a la venta.");
        }

        $cantidadesPorProducto = [];
        foreach ($items as $item) {
            $productoId = (int) ($item['producto_id'] ?? 0);
            $cantidad = (int) ($item['cantidad'] ?? 0);

            if ($productoId <= 0 || $cantidad <= 0) {
                throw new InvalidArgumentException("Cada línea debe tener un producto válido y cantidad mayor a 0.");
            }

            if (!isset($cantidadesPorProducto[$productoId])) {
                $cantidadesPorProducto[$productoId] = 0;
            }
            $cantidadesPorProducto[$productoId] += $cantidad;
        }

        $productosPreparados = [];
        foreach ($cantidadesPorProducto as $productoId => $cantidadTotal) {
            $stmtProd = $this->db->prepare("SELECT producto_id, nombre, precio, stock FROM productos WHERE producto_id = ?");
            $stmtProd->execute([$productoId]);
            $prod = $stmtProd->fetch(PDO::FETCH_ASSOC);

            if (!$prod) {
                throw new RuntimeException("El producto con ID {$productoId} no existe.");
            }

            $stockActual = (int) $prod['stock'];
            if ($stockActual < $cantidadTotal) {
                throw new RuntimeException(
                    "Stock insuficiente para '{$prod['nombre']}'. Disponible: {$stockActual}, solicitado: {$cantidadTotal}."
                );
            }

            $precioUnitario = round((float) $prod['precio'], 2);
            $subtotalLinea = round($precioUnitario * $cantidadTotal, 2);

            $productosPreparados[] = [
                'producto_id' => $productoId,
                'cantidad' => $cantidadTotal,
                'precio_unitario' => $precioUnitario,
                'subtotal' => $subtotalLinea
            ];
        }

        // 1. Insertar cabecera de venta en estado 'I'
        $stmtCab = $this->db->prepare(
            "INSERT INTO ventas (cliente_id, fecha_venta, estado, subtotal, iva, descuento, total)
             VALUES (?, NOW(), 'I', 0.00, 0.00, 0.00, 0.00)"
        );
        $stmtCab->execute([$clienteId]);
        $ventaId = (int) $this->db->lastInsertId();

        // 2. Guardar detalle y restar stock en consultas separadas (sin transacciones)
        $subtotalVenta = 0.00;
        $stmtDet = $this->db->prepare(
            "INSERT INTO detalle_venta (venta_id, producto_id, cantidad, precio_unitario, subtotal)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmtStock = $this->db->prepare(
            "UPDATE productos SET stock = stock - ? WHERE producto_id = ?"
        );

        foreach ($productosPreparados as $linea) {
            $stmtDet->execute([
                $ventaId,
                $linea['producto_id'],
                $linea['cantidad'],
                $linea['precio_unitario'],
                $linea['subtotal']
            ]);

            $stmtStock->execute([
                $linea['cantidad'],
                $linea['producto_id']
            ]);

            $subtotalVenta = round($subtotalVenta + $linea['subtotal'], 2);
        }

        // 3. Calcular IVA (15%), validar descuento y total en PHP, y actualizar cabecera
        $iva = round($subtotalVenta * 0.15, 2);
        $montoConIva = round($subtotalVenta + $iva, 2);

        $descuento = round($descuentoSolicitado, 2);
        if ($descuento < 0 || $descuento > $montoConIva) {
            $descuento = 0.00;
        }

        $total = round($montoConIva - $descuento, 2);
        if ($total < 0) {
            $total = 0.00;
        }

        $stmtUpd = $this->db->prepare(
            "UPDATE ventas SET subtotal = ?, iva = ?, descuento = ?, total = ? WHERE venta_id = ?"
        );
        $stmtUpd->execute([
            $subtotalVenta,
            $iva,
            $descuento,
            $total,
            $ventaId
        ]);

        return $ventaId;
    }

    public function marcarPagada(int $ventaId): void {
        $venta = $this->getById($ventaId);
        if (!$venta) {
            throw new RuntimeException("La venta no existe.");
        }

        if ($venta->getEstado() === 'A') {
            throw new RuntimeException("Una venta anulada (A) no puede modificarse ni marcarse como pagada.");
        }

        if ($venta->getEstado() === 'P') {
            return;
        }

        $stmt = $this->db->prepare("UPDATE ventas SET estado = 'P' WHERE venta_id = ? AND estado = 'I'");
        $stmt->execute([$ventaId]);
    }

    public function anularVenta(int $ventaId): void {
        $venta = $this->getById($ventaId);
        if (!$venta) {
            throw new RuntimeException("La venta no existe.");
        }

        if ($venta->getEstado() === 'A') {
            throw new RuntimeException("La venta ya se encuentra anulada (A) y no puede modificarse.");
        }

        $detalles = $this->getDetallesByVentaId($ventaId);

        $stmtEstado = $this->db->prepare("UPDATE ventas SET estado = 'A' WHERE venta_id = ?");
        $stmtEstado->execute([$ventaId]);

        $stmtRestablecer = $this->db->prepare(
            "UPDATE productos SET stock = stock + ? WHERE producto_id = ?"
        );

        foreach ($detalles as $detalle) {
            $stmtRestablecer->execute([
                $detalle->getCantidad(),
                $detalle->getProductoId()
            ]);
        }
    }

    private function mapearVenta(array $fila): Venta {
        return new Venta(
            (int) $fila['venta_id'],
            (int) $fila['cliente_id'],
            (string) $fila['fecha_venta'],
            (string) $fila['estado'],
            (float) $fila['subtotal'],
            (float) $fila['iva'],
            (float) $fila['descuento'],
            (float) $fila['total'],
            (string) ($fila['cliente_nombre'] ?? '')
        );
    }
}
