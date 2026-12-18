<?php

class DetalleVenta {
    private int $detalleId = 0;
    private int $ventaId = 0;
    private int $productoId = 0;
    private string $productoNombre = '';
    private int $cantidad = 0;
    private float $precioUnitario = 0.00;
    private float $subtotal = 0.00;

    public function __construct(
        int $detalleId = 0,
        int $ventaId = 0,
        int $productoId = 0,
        int $cantidad = 0,
        float $precioUnitario = 0.00,
        float $subtotal = 0.00,
        string $productoNombre = ''
    ) {
        $this->detalleId = $detalleId;
        $this->ventaId = $ventaId;
        $this->productoId = $productoId;
        $this->cantidad = $cantidad;
        $this->precioUnitario = $precioUnitario;
        $this->subtotal = $subtotal;
        $this->productoNombre = $productoNombre;
    }

    public function getDetalleId(): int {
        return $this->detalleId;
    }

    public function setDetalleId(int $detalleId): void {
        $this->detalleId = $detalleId;
    }

    public function getVentaId(): int {
        return $this->ventaId;
    }

    public function setVentaId(int $ventaId): void {
        $this->ventaId = $ventaId;
    }

    public function getProductoId(): int {
        return $this->productoId;
    }

    public function setProductoId(int $productoId): void {
        $this->productoId = $productoId;
    }

    public function getProductoNombre(): string {
        return $this->productoNombre;
    }

    public function setProductoNombre(string $productoNombre): void {
        $this->productoNombre = $productoNombre;
    }

    public function getCantidad(): int {
        return $this->cantidad;
    }

    public function setCantidad(int $cantidad): void {
        $this->cantidad = $cantidad;
    }

    public function getPrecioUnitario(): float {
        return $this->precioUnitario;
    }

    public function setPrecioUnitario(float $precioUnitario): void {
        $this->precioUnitario = $precioUnitario;
    }

    public function getSubtotal(): float {
        return $this->subtotal;
    }

    public function setSubtotal(float $subtotal): void {
        $this->subtotal = $subtotal;
    }
}
