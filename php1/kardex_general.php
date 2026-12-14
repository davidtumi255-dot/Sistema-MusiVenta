<?php
require __DIR__ . '/inicio.php';
$mes = (int) date('n');
$anio = (int) date('Y');
$filas = kardex_mes($pdo, $mes, $anio);

$titulo = 'Kardex general';
$activo = 'kardex';
$mod = 'kardex';
$tab = 'kgeneral';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<p class="resultado-busqueda">Movimientos de <?= e(mes_anio($mes, $anio)) ?>.</p>
<?php kardex_tabla($filas); ?>
<?php require __DIR__ . '/pie.php'; ?>
