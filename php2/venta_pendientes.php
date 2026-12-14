<?php
require __DIR__ . '/../php1/inicio.php';
$titulo = 'Ventas al crédito (pendientes)';
$activo = 'ventas';
$mod = 'ventas';
$tab = 'vpendientes';
$modo = 'pendientes';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/venta_listado.php';
require __DIR__ . '/../php1/pie.php';
