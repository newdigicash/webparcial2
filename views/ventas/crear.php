<?php
$clientes = $clientes ?? [];
$productos = $productos ?? [];
$error = $error ?? '';
$clienteIdSeleccionado = $clienteIdSeleccionado ?? 0;
$descuentoIngresado = $descuentoIngresado ?? '0.00';
$lineasEnviadas = $lineasEnviadas ?? [['producto_id' => 0, 'cantidad' => 1]];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h1>Registrar Venta</h1>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form action="index.php?modulo=ventas&accion=crear" method="POST">
            <div>
                <label for="cliente_id">Cliente:</label><br>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">Seleccione un cliente </option>
                    <?php foreach ($clientes as $cliente): ?>
                        <?php $cId = $cliente->getClienteId(); ?>
                        <option value="<?= htmlspecialchars((string) $cId) ?>" <?= $clienteIdSeleccionado === $cId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cliente->getNombre() . ' ' . $cliente->getApellido()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <br>

            <div>
                <div class="productos-header">
                    <label>Productos:</label>
                    <button type="button" id="btn-agregar-producto" class="btn-add-producto"> + </button>
                </div>                

                <div id="lineas-productos">
                    <?php foreach ($lineasEnviadas as $linea): ?>
                        <?php
                        $codProdSel = (int) ($linea['producto_id'] ?? 0);
                        $cantidadSel = (int) ($linea['cantidad'] ?? 1);
                        ?>
                        <div class="linea-producto">
                            <select name="producto_id[]" required>
                                <option value="">Seleccione un producto</option>
                                <?php foreach ($productos as $prod): ?>
                                    <?php $pId = $prod->getProductoId(); ?>
                                    <option value="<?= htmlspecialchars((string) $pId) ?>" <?= $codProdSel === $pId ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($prod->getNombre() . ' , PVP: ' . number_format($prod->getPrecio(), 2, '.', '') . ' , Disponibles: ' . $prod->getStock()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <label>Cantidad:</label>
                            <input type="number" name="cantidad[]" min="1" step="1" value="<?= htmlspecialchars((string) $cantidadSel) ?>" required>
                            <button type="button" class="btn-eliminar-linea" title="Quitar producto">✕</button>
                        </div>
                    <?php endforeach; ?>
                </div>
                
            </div>
            <br>

            <div>
                <label for="descuento">Descuento:</label><br>
                <input type="number" id="descuento" name="descuento" step="0.01" min="0" value="<?= htmlspecialchars((string) $descuentoIngresado) ?>">
            </div>
            <br>

            <div>
                <button type="submit">Guardar</button>
                <a href="index.php?modulo=ventas&accion=index" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const contenedor = document.getElementById('lineas-productos');
            const btnAgregar = document.getElementById('btn-agregar-producto');

            function actualizarEstadoBotones() {
                const lineas = contenedor.querySelectorAll('.linea-producto');
                const soloUno = lineas.length <= 1;

                lineas.forEach(linea => {
                    const btnEliminar = linea.querySelector('.btn-eliminar-linea');
                    if (btnEliminar) {
                        if (soloUno) {
                            btnEliminar.disabled = true;
                            btnEliminar.setAttribute('disabled', 'disabled');
                        } else {
                            btnEliminar.disabled = false;
                            btnEliminar.removeAttribute('disabled');
                        }
                    }
                });
            }

            btnAgregar.addEventListener('click', () => {
                const primeraLinea = contenedor.querySelector('.linea-producto');
                if (!primeraLinea) return;

                const nuevaLinea = primeraLinea.cloneNode(true);
                nuevaLinea.querySelector('select[name="producto_id[]"]').value = '';
                nuevaLinea.querySelector('input[name="cantidad[]"]').value = '1';

                const btnNuevo = nuevaLinea.querySelector('.btn-eliminar-linea');
                if (btnNuevo) {
                    btnNuevo.disabled = false;
                    btnNuevo.removeAttribute('disabled');
                }

                contenedor.appendChild(nuevaLinea);
                actualizarEstadoBotones();
            });

            contenedor.addEventListener('click', (e) => {
                const btnEliminar = e.target.closest('.btn-eliminar-linea');
                if (!btnEliminar) return;

                const lineas = contenedor.querySelectorAll('.linea-producto');
                if (lineas.length > 1) {
                    const filaAEliminar = btnEliminar.closest('.linea-producto');
                    if (filaAEliminar) {
                        filaAEliminar.remove();
                        actualizarEstadoBotones();
                    }
                }
            });

            actualizarEstadoBotones();
        });
    </script>
</body>
</html>
