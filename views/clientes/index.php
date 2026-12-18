<?php
$mensaje = $mensaje ?? '';
$error = $error ?? '';
$msgParam = $_GET['msg'] ?? '';
$errParam = $_GET['err'] ?? '';

if ($mensaje === '' && $msgParam !== '') {
    $mensajesMapa = [
        'creado' => 'Cliente registrado correctamente.',
        'actualizado' => 'Cliente actualizado correctamente.',
        'eliminado' => 'Cliente eliminado correctamente.'
    ];
    $mensaje = $mensajesMapa[$msgParam] ?? '';
}

if ($error === '' && $errParam === 'no_encontrado') {
    $error = 'El cliente solicitado no existe.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <section class="header-section">
            <h1>Listado de Clientes</h1>
            <a href="index.php?modulo=ventas" class="btn-cancelar">Ventas</a>
            <a href="index.php?modulo=clientes&accion=crear" class="btn-add">Nuevo Cliente</a>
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
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($clientes)): ?>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $cliente->getClienteId()) ?></td>
                                <td><?= htmlspecialchars($cliente->getNombre()) ?></td>
                                <td><?= htmlspecialchars($cliente->getApellido()) ?></td>
                                <td><?= htmlspecialchars($cliente->getEmail()) ?></td>
                                <td><?= htmlspecialchars($cliente->getTelefono()) ?></td>
                                <td>
                                    <a href="index.php?modulo=clientes&accion=actualizar&id=<?= urlencode((string) $cliente->getClienteId()) ?>" class="btn-edit">Editar</a>
                                    <a href="index.php?modulo=clientes&accion=eliminar&id=<?= urlencode((string) $cliente->getClienteId()) ?>" class="btn-delete" onclick="return confirm('¿Está seguro de eliminar el cliente?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No hay clientes registrados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>
</body>
</html>
