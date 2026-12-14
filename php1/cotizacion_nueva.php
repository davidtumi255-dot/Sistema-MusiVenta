<?php
require __DIR__ . '/inicio.php';
$mayoreo = false;
require __DIR__ . '/cotizacion_proceso.php';

$titulo = 'Nueva cotización';
$activo = 'cotizaciones';
$mod = 'cotizaciones';
$tab = 'cnueva';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/cotizacion_pos.php';
require __DIR__ . '/pie.php';
