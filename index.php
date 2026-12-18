<?php

require_once __DIR__ . '/controllers/ClienteController.php';
require_once __DIR__ . '/controllers/ProductoController.php';
require_once __DIR__ . '/controllers/VentaController.php';

$modulo = $_GET['modulo'] ?? 'ventas';
$accion = $_GET['accion'] ?? 'index';
$id = isset($_GET['id']) && filter_var($_GET['id'], FILTER_VALIDATE_INT) ? (int) $_GET['id'] : 0;

try {
    switch ($modulo) {
        case 'clientes':
            $controlador = new ClienteController();
            switch ($accion) {
                case 'index':
                    $controlador->index();
                    break;
                case 'crear':
                    $controlador->crear();
                    break;
                case 'actualizar':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=clientes&accion=index&err=no_encontrado');
                        exit;
                    }
                    $controlador->actualizar($id);
                    break;
                case 'eliminar':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=clientes&accion=index&err=no_encontrado');
                        exit;
                    }
                    $controlador->eliminar($id);
                    break;
                default:
                    $controlador->index();
                    break;
            }
            break;

        case 'productos':
            $controlador = new ProductoController();
            switch ($accion) {
                case 'index':
                    $controlador->index();
                    break;
                case 'crear':
                    $controlador->crear();
                    break;
                case 'actualizar':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=productos&accion=index&err=no_encontrado');
                        exit;
                    }
                    $controlador->actualizar($id);
                    break;
                case 'eliminar':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=productos&accion=index&err=no_encontrado');
                        exit;
                    }
                    $controlador->eliminar($id);
                    break;
                default:
                    $controlador->index();
                    break;
            }
            break;

        case 'ventas':
            $controlador = new VentaController();
            switch ($accion) {
                case 'index':
                    $controlador->index();
                    break;
                case 'crear':
                    $controlador->crear();
                    break;
                case 'ver':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=ventas&accion=index&err=no_encontrada');
                        exit;
                    }
                    $controlador->ver($id);
                    break;
                case 'pagar':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=ventas&accion=index&err=no_encontrada');
                        exit;
                    }
                    $controlador->pagar($id);
                    break;
                case 'anular':
                    if ($id <= 0) {
                        header('Location: index.php?modulo=ventas&accion=index&err=no_encontrada');
                        exit;
                    }
                    $controlador->anular($id);
                    break;
                default:
                    $controlador->index();
                    break;
            }
            break;

        default:
            $controlador = new ClienteController();
            $controlador->index();
            break;
    }
} catch (Throwable $e) {
    echo 'Error en la aplicación: ' . htmlspecialchars($e->getMessage());
}
