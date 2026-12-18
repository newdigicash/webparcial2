<?php
$tituloPagina = 'Eliminar Producto';
$tituloH1 = 'Eliminar Producto';
$actionUrl = 'index.php?modulo=productos&accion=eliminar&id=' . ($producto ? $producto->getProductoId() : '');
$botonTexto = 'Eliminar';

include __DIR__ . '/formulario.php';
