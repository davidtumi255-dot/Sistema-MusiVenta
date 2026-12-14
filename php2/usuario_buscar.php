<?php
require __DIR__ . '/../php1/inicio.php';
exigir_admin();
$titulo = 'Buscar usuario';
$activo = 'usuarios';
$mod = 'usuarios';
$tab = 'buscar';
$modo = 'buscar';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/usuario_listado.php';
require __DIR__ . '/../php1/pie.php';
