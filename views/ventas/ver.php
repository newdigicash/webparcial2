<?php
$venta = $venta ?? null;
$detalles = $detalles ?? [];
$mensaje = $mensaje ?? '';
$error = $error ?? '';

$estadosTexto = [
    'I' => 'Ingresada',
    'P' => 'Pagada',
    'A' => 'Anulada'
];
$estadoCod = $venta ? $venta->getEstado() : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Venta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Detalle de Venta N° <?= htmlspecialchars((string) ($venta ? $venta->getVentaId() : '')) ?></h1>

        <?php if ($mensaje !== ''): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($venta): ?>
            <p><strong>Cliente:</strong> <?= htmlspecialchars($venta->getClienteNombre()) ?></p>
            <p><strong>Fecha:</strong> <?= htmlspecialchars($venta->getFechaVenta()) ?></p>
            <p><strong>Estado:</strong> <?= htmlspecialchars($estadosTexto[$estadoCod] ?? $estadoCod) ?></p>

            <h2>Productos</h2>
            <table class="client-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($detalles)): ?>
                        <?php foreach ($detalles as $detalle): ?>
                            <tr>
                                <td><?= htmlspecialchars($detalle->getProductoNombre()) ?></td>
                                <td><?= htmlspecialchars((string) $detalle->getCantidad()) ?></td>
                                <td><?= htmlspecialchars(number_format($detalle->getPrecioUnitario(), 2, '.', '')) ?></td>
                                <td><?= htmlspecialchars(number_format($detalle->getSubtotal(), 2, '.', '')) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Sin detalles registrados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <br>
            <p><strong>Subtotal:</strong> <?= htmlspecialchars(number_format($venta->getSubtotal(), 2, '.', '')) ?></p>
            <p><strong>IVA (15%):</strong> <?= htmlspecialchars(number_format($venta->getIva(), 2, '.', '')) ?></p>
            <p><strong>Descuento:</strong> <?= htmlspecialchars(number_format($venta->getDescuento(), 2, '.', '')) ?></p>
            <p><strong>Total:</strong> <?= htmlspecialchars(number_format($venta->getTotal(), 2, '.', '')) ?></p>

            <div>
                <?php if ($estadoCod === 'I'): ?>
                    <a href="index.php?modulo=ventas&accion=pagar&id=<?= urlencode((string) $venta->getVentaId()) ?>" onclick="return confirm('¿Desea pagar la orden ingresada?');" class="btn-pagar">Pagar</a>
                <?php endif; ?>
                <?php if ($estadoCod !== 'A'): ?>
                    <a href="index.php?modulo=ventas&accion=anular&id=<?= urlencode((string) $venta->getVentaId()) ?>" onclick="return confirm('¿Desea anular la orden?');" class="btn-anular">Anular</a>
                <?php endif; ?>
                <a href="index.php?modulo=ventas&accion=index" class="btn-cancelar">Volver al listado</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
