<?php

require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/Cliente.php';

class ClienteController {
    private ClienteModel $modelo;

    public function __construct() {
        $this->modelo = new ClienteModel();
    }

    public function index(string $mensaje = '', string $error = ''): void {
        $clientes = $this->modelo->getAll();
        include __DIR__ . '/../views/clientes/index.php';
    }

    public function crear(): void {
        $error = '';
        $cliente = new Cliente();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');

            $cliente = new Cliente(0, $nombre, $apellido, $email, $telefono);

            if ($nombre === '' || $apellido === '' || $email === '') {
                $error = 'Nombre, apellido y correo electrónico son obligatorios.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'El formato del correo electrónico no es válido.';
            } else {
                $this->modelo->crear($cliente);
                header('Location: index.php?modulo=clientes&accion=index&msg=creado');
                exit;
            }
        }

        include __DIR__ . '/../views/clientes/crear.php';
    }

    public function actualizar(int $clienteId): void {
        $cliente = $this->modelo->getById($clienteId);

        if (!$cliente) {
            header('Location: index.php?modulo=clientes&accion=index&err=no_encontrado');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $apellido = trim($_POST['apellido'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');

            $cliente->setNombre($nombre);
            $cliente->setApellido($apellido);
            $cliente->setEmail($email);
            $cliente->setTelefono($telefono);

            if ($nombre === '' || $apellido === '' || $email === '') {
                $error = 'Nombre, apellido y correo electrónico son obligatorios.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'El formato del correo electrónico no es válido.';
            } else {
                $this->modelo->actualizar($cliente);
                header('Location: index.php?modulo=clientes&accion=index&msg=actualizado');
                exit;
            }
        }

        include __DIR__ . '/../views/clientes/editar.php';
    }

    public function eliminar(int $clienteId): void {
        try {
            $this->modelo->eliminar($clienteId);
            header('Location: index.php?modulo=clientes&accion=index&msg=eliminado');
            exit;
        } catch (RuntimeException $e) {
            $this->index('', $e->getMessage());
        } catch (PDOException $e) {
            $this->index('', 'No se pudo eliminar el cliente por restricciones de integridad en la base de datos.');
        }
    }
}
