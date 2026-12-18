<?php
$tituloPagina = 'Editar Producto';
$tituloH1 = 'Editar Producto';
$actionUrl = 'index.php?modulo=productos&accion=actualizar&id=' . ($producto ? $producto->getProductoId() : '');
$botonTexto = 'Actualizar';

include __DIR__ . '/formulario.php';
