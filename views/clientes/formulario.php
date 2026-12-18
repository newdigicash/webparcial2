<?php
$cliente = $cliente ?? null;
$clienteId = $cliente ? $cliente->getClienteId() : '';
$nombre = $cliente ? $cliente->getNombre() : '';
$apellido = $cliente ? $cliente->getApellido() : '';
$email = $cliente ? $cliente->getEmail() : '';
$telefono = $cliente ? $cliente->getTelefono() : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tituloPagina ?? 'Gestión de Clientes') ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1><?= htmlspecialchars($tituloH1 ?? 'Formulario de Cliente') ?></h1>

        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($actionUrl ?? 'index.php?modulo=clientes&accion=crear') ?>" method="POST">
            <div>
                <label for="cliente_id">Código Cliente:</label><br>
                <input type="text" id="cliente_id" name="cliente_id" value="<?= htmlspecialchars((string) $clienteId) ?>" readonly disabled>
            </div>
            <br>

            <div>
                <label for="nombre">Nombre:</label><br>
                <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre) ?>" required>
            </div>
            <br>

            <div>
                <label for="apellido">Apellido:</label><br>
                <input type="text" id="apellido" name="apellido" value="<?= htmlspecialchars($apellido) ?>" required>
            </div>
            <br>

            <div>
                <label for="email">Correo electrónico:</label><br>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <br>

            <div>
                <label for="telefono">Teléfono:</label><br>
                <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($telefono) ?>">
            </div>
            <br>

            <div>
                <button type="submit"><?= htmlspecialchars($botonTexto ?? 'Guardar') ?></button>
                <a href="index.php?modulo=clientes&accion=index" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
