<?php
require __DIR__ . '/../php1/inicio.php';
$mayoreo = true;
require __DIR__ . '/venta_proceso.php';

$titulo = 'Nueva venta (Mayoreo)';
$activo = 'ventas';
$mod = 'ventas';
$tab = 'vmayoreo';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/venta_pos.php';
require __DIR__ . '/../php1/pie.php';
