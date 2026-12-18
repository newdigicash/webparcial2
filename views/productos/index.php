<?php
$mensaje = $mensaje ?? '';
$error = $error ?? '';
$msgParam = $_GET['msg'] ?? '';
$errParam = $_GET['err'] ?? '';

if ($mensaje === '' && $msgParam !== '') {
    $mensajesMapa = [
        'creado' => 'Producto registrado correctamente.',
        'actualizado' => 'Producto actualizado correctamente.',
        'eliminado' => 'Producto eliminado correctamente.'
    ];
    $mensaje = $mensajesMapa[$msgParam] ?? '';
}

if ($error === '' && $errParam === 'no_encontrado') {
    $error = 'El producto solicitado no existe.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <section class="header-section">
            <h1>Listado de Productos</h1>
            <a href="index.php?modulo=ventas" class="btn-cancelar">Ventas</a>
            <a href="index.php?modulo=productos&accion=crear" class="btn-add">Nuevo Producto</a>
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
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($productos)): ?>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $producto->getProductoId()) ?></td>
                                <td><?= htmlspecialchars($producto->getNombre()) ?></td>
                                <td><?= htmlspecialchars($producto->getDescripcion()) ?></td>
                                <td><?= htmlspecialchars(number_format($producto->getPrecio(), 2, '.', '')) ?></td>
                                <td><?= htmlspecialchars((string) $producto->getStock()) ?></td>
                                <td>
                                    <a href="index.php?modulo=productos&accion=actualizar&id=<?= urlencode((string) $producto->getProductoId()) ?>" class="btn-edit">Editar</a>
                                    <a href="index.php?modulo=productos&accion=eliminar&id=<?= urlencode((string) $producto->getProductoId()) ?>" class="btn-delete" onclick="return confirm('¿Está seguro de eliminar el producto?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No hay productos registrados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
