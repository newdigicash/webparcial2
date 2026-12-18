<?php

require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';

class VentaController {
    private VentaModel $ventaModel;
    private ClienteModel $clienteModel;
    private ProductoModel $productoModel;

    public function __construct() {
        $this->ventaModel = new VentaModel();
        $this->clienteModel = new ClienteModel();
        $this->productoModel = new ProductoModel();
    }

    public function index(string $mensaje = '', string $error = ''): void {
        $ventas = $this->ventaModel->getAll();
        include __DIR__ . '/../views/ventas/index.php';
    }

    public function crear(): void {
        $error = '';
        $clientes = $this->clienteModel->getAll();
        $productos = $this->productoModel->getAll();

        $clienteIdSeleccionado = 0;
        $descuentoIngresado = '0.00';
        $lineasEnviadas = [
            ['producto_id' => 0, 'cantidad' => 1]
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $clienteIdSeleccionado = isset($_POST['cliente_id']) ? (int) $_POST['cliente_id'] : 0;
            $descuentoRaw = $_POST['descuento'] ?? '0';
            $descuentoIngresado = is_numeric($descuentoRaw) ? (string) $descuentoRaw : '0.00';
            $descuentoSolicitado = is_numeric($descuentoRaw) ? (float) $descuentoRaw : 0.0;

            $prodIds = $_POST['producto_id'] ?? [];
            $cantidades = $_POST['cantidad'] ?? [];

            $lineasEnviadas = [];
            $itemsParaRegistrar = [];

            $totalFilas = max(count($prodIds), count($cantidades));
            for ($i = 0; $i < $totalFilas; $i++) {
                $pId = isset($prodIds[$i]) ? (int) $prodIds[$i] : 0;
                $cant = isset($cantidades[$i]) ? (int) $cantidades[$i] : 0;

                $lineasEnviadas[] = [
                    'producto_id' => $pId,
                    'cantidad' => $cant > 0 ? $cant : 1
                ];

                if ($pId > 0 || $cant > 0) {
                    $itemsParaRegistrar[] = [
                        'producto_id' => $pId,
                        'cantidad' => $cant
                    ];
                }
            }

            if (empty($lineasEnviadas)) {
                $lineasEnviadas[] = ['producto_id' => 0, 'cantidad' => 1];
            }

            try {
                if ($clienteIdSeleccionado <= 0 || $this->clienteModel->getById($clienteIdSeleccionado) === null) {
                    throw new InvalidArgumentException("Debe seleccionar un cliente válido.");
                }

                $ventaId = $this->ventaModel->registrarVenta(
                    $clienteIdSeleccionado,
                    $itemsParaRegistrar,
                    $descuentoSolicitado
                );

                header('Location: index.php?modulo=ventas&accion=ver&id=' . urlencode((string) $ventaId) . '&msg=creada');
                exit;
            } catch (Throwable $e) {
                $error = $e->getMessage();
            }
        }

        include __DIR__ . '/../views/ventas/crear.php';
    }

    public function ver(int $ventaId): void {
        $venta = $this->ventaModel->getById($ventaId);
        if (!$venta) {
            header('Location: index.php?modulo=ventas&accion=index&err=no_encontrada');
            exit;
        }

        $detalles = $this->ventaModel->getDetallesByVentaId($ventaId);
        $mensaje = '';
        $error = '';

        if (($_GET['msg'] ?? '') === 'creada') {
            $mensaje = 'Venta ingresada correctamente';
        } elseif (($_GET['msg'] ?? '') === 'pagada') {
            $mensaje = 'Venta pagada correctamente';
        } elseif (($_GET['msg'] ?? '') === 'anulada') {
            $mensaje = 'Venta anulada correctamente';
        }

        include __DIR__ . '/../views/ventas/ver.php';
    }

    public function pagar(int $ventaId): void {
        try {
            $this->ventaModel->marcarPagada($ventaId);
            header('Location: index.php?modulo=ventas&accion=ver&id=' . urlencode((string) $ventaId) . '&msg=pagada');
            exit;
        } catch (Throwable $e) {
            $venta = $this->ventaModel->getById($ventaId);
            if ($venta) {
                $detalles = $this->ventaModel->getDetallesByVentaId($ventaId);
                $mensaje = '';
                $error = $e->getMessage();
                include __DIR__ . '/../views/ventas/ver.php';
                return;
            }
            $this->index('', $e->getMessage());
        }
    }

    public function anular(int $ventaId): void {
        try {
            $this->ventaModel->anularVenta($ventaId);
            header('Location: index.php?modulo=ventas&accion=ver&id=' . urlencode((string) $ventaId) . '&msg=anulada');
            exit;
        } catch (Throwable $e) {
            $venta = $this->ventaModel->getById($ventaId);
            if ($venta) {
                $detalles = $this->ventaModel->getDetallesByVentaId($ventaId);
                $mensaje = '';
                $error = $e->getMessage();
                include __DIR__ . '/../views/ventas/ver.php';
                return;
            }
            $this->index('', $e->getMessage());
        }
    }
}
