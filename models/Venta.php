<?php

class Venta {
    private int $ventaId = 0;
    private int $clienteId = 0;
    private string $clienteNombre = '';
    private string $fechaVenta = '';
    private string $estado = 'I';
    private float $subtotal = 0.00;
    private float $iva = 0.00;
    private float $descuento = 0.00;
    private float $total = 0.00;

    public function __construct(
        int $ventaId = 0,
        int $clienteId = 0,
        string $fechaVenta = '',
        string $estado = 'I',
        float $subtotal = 0.00,
        float $iva = 0.00,
        float $descuento = 0.00,
        float $total = 0.00,
        string $clienteNombre = ''
    ) {
        $this->ventaId = $ventaId;
        $this->clienteId = $clienteId;
        $this->fechaVenta = $fechaVenta;
        $this->estado = $estado;
        $this->subtotal = $subtotal;
        $this->iva = $iva;
        $this->descuento = $descuento;
        $this->total = $total;
        $this->clienteNombre = $clienteNombre;
    }

    public function getVentaId(): int {
        return $this->ventaId;
    }

    public function setVentaId(int $ventaId): void {
        $this->ventaId = $ventaId;
    }

    public function getClienteId(): int {
        return $this->clienteId;
    }

    public function setClienteId(int $clienteId): void {
        $this->clienteId = $clienteId;
    }

    public function getClienteNombre(): string {
        return $this->clienteNombre;
    }

    public function setClienteNombre(string $clienteNombre): void {
        $this->clienteNombre = $clienteNombre;
    }

    public function getFechaVenta(): string {
        return $this->fechaVenta;
    }

    public function setFechaVenta(string $fechaVenta): void {
        $this->fechaVenta = $fechaVenta;
    }

    public function getEstado(): string {
        return $this->estado;
    }

    public function setEstado(string $estado): void {
        $this->estado = $estado;
    }

    public function getSubtotal(): float {
        return $this->subtotal;
    }

    public function setSubtotal(float $subtotal): void {
        $this->subtotal = $subtotal;
    }

    public function getIva(): float {
        return $this->iva;
    }

    public function setIva(float $iva): void {
        $this->iva = $iva;
    }

    public function getDescuento(): float {
        return $this->descuento;
    }

    public function setDescuento(float $descuento): void {
        $this->descuento = $descuento;
    }

    public function getTotal(): float {
        return $this->total;
    }

    public function setTotal(float $total): void {
        $this->total = $total;
    }
}
