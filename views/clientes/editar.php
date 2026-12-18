<?php
$tituloPagina = 'Editar Cliente';
$tituloH1 = 'Editar Cliente';
$actionUrl = 'index.php?modulo=clientes&accion=actualizar&id=' . ($cliente ? $cliente->getClienteId() : '');
$botonTexto = 'Actualizar';

include __DIR__ . '/formulario.php';
