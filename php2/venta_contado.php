<?php
require __DIR__ . '/../php1/inicio.php';
$titulo = 'Lista de ventas al contado';
$activo = 'ventas';
$mod = 'ventas';
$tab = 'vcontado';
$modo = 'contado';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/venta_listado.php';
require __DIR__ . '/../php1/pie.php';
