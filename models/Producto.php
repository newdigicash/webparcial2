<?php

class Producto {
    private int $productoId = 0;
    private string $nombre = '';
    private string $descripcion = '';
    private float $precio = 0.00;
    private int $stock = 0;

    public function __construct(
        int $productoId = 0,
        string $nombre = '',
        string $descripcion = '',
        float $precio = 0.00,
        int $stock = 0
    ) {
        $this->productoId = $productoId;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function getProductoId(): int {
        return $this->productoId;
    }

    public function setProductoId(int $productoId): void {
        $this->productoId = $productoId;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function getDescripcion(): string {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): void {
        $this->descripcion = $descripcion;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function setPrecio(float $precio): void {
        $this->precio = $precio;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function setStock(int $stock): void {
        $this->stock = $stock;
    }
}
