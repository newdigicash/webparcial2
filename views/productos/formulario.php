<?php
$producto = $producto ?? null;
$productoId = $producto ? $producto->getProductoId() : '';
$nombre = $producto ? $producto->getNombre() : '';
$descripcion = $producto ? $producto->getDescripcion() : '';
$precio = $producto ? number_format($producto->getPrecio(), 2, '.', '') : '0.00';
$stock = $producto ? (string) $producto->getStock() : '0';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina ?? 'Gestión de Productos') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1><?= htmlspecialchars($tituloH1 ?? 'Formulario de Producto') ?></h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($actionUrl ?? 'index.php?modulo=productos&accion=crear') ?>" method="POST">
            <div>
                <label for="producto_id">Código Producto:</label><br>
                <input type="text" id="producto_id" name="producto_id" value="<?= htmlspecialchars((string) $productoId) ?>" readonly disabled>
            </div>
            <br>

            <div>
                <label for="nombre">Nombre:</label><br>
                <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>
            </div>
            <br>

            <div>
                <label for="descripcion">Descripción:</label><br>
                <input type="text" id="descripcion" name="descripcion" value="<?= htmlspecialchars($descripcion) ?>">
            </div>
            <br>

            <div>
                <label for="precio">Precio:</label><br>
                <input type="number" step="0.01" min="0" id="precio" name="precio" value="<?= htmlspecialchars($precio) ?>" required>
            </div>
            <br>

            <div>
                <label for="stock">Stock:</label><br>
                <input type="number" step="1" min="0" id="stock" name="stock" value="<?= htmlspecialchars($stock) ?>" required>
            </div>
            <br>

            <div>
                <button type="submit"><?= htmlspecialchars($botonTexto ?? 'Guardar') ?></button>
                <a href="index.php?modulo=productos&accion=index" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
