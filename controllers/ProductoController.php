<?php

require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/Producto.php';

class ProductoController {
    private ProductoModel $modelo;

    public function __construct() {
        $this->modelo = new ProductoModel();
    }

    public function index(string $mensaje = '', string $error = ''): void {
        $productos = $this->modelo->getAll();
        include __DIR__ . '/../views/productos/index.php';
    }

    public function crear(): void {
        $error = '';
        $producto = new Producto();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $precioRaw = $_POST['precio'] ?? '';
            $stockRaw = $_POST['stock'] ?? '';

            $precio = is_numeric($precioRaw) ? (float) $precioRaw : -1.0;
            $stock = filter_var($stockRaw, FILTER_VALIDATE_INT);

            $producto = new Producto(
                0,
                $nombre,
                $descripcion,
                $precio >= 0 ? $precio : 0.0,
                $stock !== false && $stock >= 0 ? $stock : 0
            );

            if ($nombre === '') {
                $error = 'El nombre del producto es obligatorio.';
            } elseif (!is_numeric($precioRaw) || $precio < 0) {
                $error = 'El precio debe ser un número mayor o igual a 0.';
            } elseif ($stock === false || $stock < 0) {
                $error = 'El stock debe ser un número entero mayor o igual a 0.';
            } else {
                $this->modelo->crear($producto);
                header('Location: index.php?modulo=productos&accion=index&msg=creado');
                exit;
            }
        }

        include __DIR__ . '/../views/productos/crear.php';
    }

    public function actualizar(int $productoId): void {
        $producto = $this->modelo->getById($productoId);

        if (!$producto) {
            header('Location: index.php?modulo=productos&accion=index&err=no_encontrado');
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $precioRaw = $_POST['precio'] ?? '';
            $stockRaw = $_POST['stock'] ?? '';

            $precio = is_numeric($precioRaw) ? (float) $precioRaw : -1.0;
            $stock = filter_var($stockRaw, FILTER_VALIDATE_INT);

            $producto->setNombre($nombre);
            $producto->setDescripcion($descripcion);
            if ($precio >= 0) {
                $producto->setPrecio($precio);
            }
            if ($stock !== false && $stock >= 0) {
                $producto->setStock($stock);
            }

            if ($nombre === '') {
                $error = 'El nombre del producto es obligatorio.';
            } elseif (!is_numeric($precioRaw) || $precio < 0) {
                $error = 'El precio debe ser un número mayor o igual a 0.';
            } elseif ($stock === false || $stock < 0) {
                $error = 'El stock debe ser un número entero mayor o igual a 0.';
            } else {
                $this->modelo->actualizar($producto);
                header('Location: index.php?modulo=productos&accion=index&msg=actualizado');
                exit;
            }
        }

        include __DIR__ . '/../views/productos/editar.php';
    }

    public function eliminar(int $productoId): void {
        try {
            $this->modelo->eliminar($productoId);
            header('Location: index.php?modulo=productos&accion=index&msg=eliminado');
            exit;
        } catch (RuntimeException $e) {
            $this->index('', $e->getMessage());
        } catch (PDOException $e) {
            $this->index('', 'No se pudo eliminar el producto por restricciones de integridad en la base de datos.');
        }
    }
}
