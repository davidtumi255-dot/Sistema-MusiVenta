<?php
require __DIR__ . '/inicio.php';
$mayoreo = true;
require __DIR__ . '/cotizacion_proceso.php';

$titulo = 'Cotización por mayoreo';
$activo = 'cotizaciones';
$mod = 'cotizaciones';
$tab = 'cmayoreo';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/cotizacion_pos.php';
require __DIR__ . '/pie.php';
