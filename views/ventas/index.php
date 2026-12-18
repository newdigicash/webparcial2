<?php
$mensaje = $mensaje ?? '';
$error = $error ?? '';
$errParam = $_GET['err'] ?? '';

if ($error === '' && $errParam === 'no_encontrada') {
    $error = 'La venta solicitada no existe.';
}

$estadosTexto = [
    'I' => 'Ingresada',
    'P' => 'Pagada',
    'A' => 'Anulada'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Ventas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <section class="header-section">
            <h1>Listado de Ventas</h1>
            <a href="index.php?modulo=clientes" class="btn-cancelar">Clientes</a>
            <a href="index.php?modulo=productos" class="btn-cancelar">Productos</a>
            <a href="index.php?modulo=ventas&accion=crear" class="btn-add">Nueva Venta</a>
        </section>

        <?php if ($mensaje !== ''): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <hr>

        <section class="table-container">
            <table class="client-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Subtotal</th>
                        <th>IVA (15%)</th>
                        <th>Descuento</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($ventas)): ?>
                        <?php foreach ($ventas as $venta): ?>
                            <?php $estadoCod = $venta->getEstado(); ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $venta->getVentaId()) ?></td>
                                <td><?= htmlspecialchars($venta->getClienteNombre()) ?></td>
                                <td><?= htmlspecialchars($venta->getFechaVenta()) ?></td>
                                <td><?= htmlspecialchars($estadosTexto[$estadoCod] ?? $estadoCod) ?></td>
                                <td><?= htmlspecialchars(number_format($venta->getSubtotal(), 2, '.', '')) ?></td>
                                <td><?= htmlspecialchars(number_format($venta->getIva(), 2, '.', '')) ?></td>
                                <td><?= htmlspecialchars(number_format($venta->getDescuento(), 2, '.', '')) ?></td>
                                <td><?= htmlspecialchars(number_format($venta->getTotal(), 2, '.', '')) ?></td>
                                <td>
                                    <a href="index.php?modulo=ventas&accion=ver&id=<?= urlencode((string) $venta->getVentaId()) ?>" class="btn-edit">Ver</a>
                                    <?php if ($estadoCod === 'I'): ?>
                                        <a href="index.php?modulo=ventas&accion=pagar&id=<?= urlencode((string) $venta->getVentaId()) ?>" onclick="return confirm('¿Desea pagar la orden ingresada?');" class="btn-pagar">Pagar</a>
                                    <?php endif; ?>
                                    <?php if ($estadoCod !== 'A'): ?>
                                        <a href="index.php?modulo=ventas&accion=anular&id=<?= urlencode((string) $venta->getVentaId()) ?>" onclick="return confirm('¿Desea anular la venta?');" class="btn-anular">Anular</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center">No hay ventas registradas</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
