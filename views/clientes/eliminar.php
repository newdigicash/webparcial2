<?php
$tituloPagina = 'Eliminar Cliente';
$tituloH1 = 'Eliminar Cliente';
$actionUrl = 'index.php?modulo=clientes&accion=eliminar&id=' . ($cliente ? $cliente->getClienteId() : '');
$botonTexto = 'Eliminar';

include __DIR__ . '/formulario.php';
