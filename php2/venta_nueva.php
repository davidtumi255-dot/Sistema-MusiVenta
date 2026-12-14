<?php
require __DIR__ . '/../php1/inicio.php';
$mayoreo = false;
require __DIR__ . '/venta_proceso.php';

$titulo = 'Nueva venta';
$activo = 'ventas';
$mod = 'ventas';
$tab = 'vnueva';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/venta_pos.php';
require __DIR__ . '/../php1/pie.php';
