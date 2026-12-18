<?php

class Cliente {
    private int $clienteId = 0;
    private string $nombre = '';
    private string $apellido = '';
    private string $email = '';
    private string $telefono = '';

    public function __construct(
        int $clienteId = 0,
        string $nombre = '',
        string $apellido = '',
        string $email = '',
        string $telefono = ''
    ) {
        $this->clienteId = $clienteId;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->telefono = $telefono;
    }

    public function getClienteId(): int {
        return $this->clienteId;
    }

    public function setClienteId(int $clienteId): void {
        $this->clienteId = $clienteId;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void {
        $this->nombre = $nombre;
    }

    public function getApellido(): string {
        return $this->apellido;
    }

    public function setApellido(string $apellido): void {
        $this->apellido = $apellido;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getTelefono(): string {
        return $this->telefono;
    }

    public function setTelefono(string $telefono): void {
        $this->telefono = $telefono;
    }
}
