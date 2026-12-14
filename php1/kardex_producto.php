<?php
require __DIR__ . '/inicio.php';
$q = trim($_GET['q'] ?? '');
$prod = null;
$filas = [];
$noExiste = false;
if ($q !== '') {
    $st = $pdo->prepare('SELECT * FROM producto WHERE producto_codigo = ?');
    $st->execute([$q]);
    $prod = $st->fetch() ?: null;
    if ($prod) {
        $filas = kardex_producto($pdo, $prod);
    } else {
        $noExiste = true;
    }
}

$titulo = 'Kardex por producto';
$activo = 'kardex';
$mod = 'kardex';
$tab = 'kproducto';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<form method="get" action="kardex_producto.php" class="panel-caja" autocomplete="off">
    <div class="buscar-panel">
        <input type="search" name="q" maxlength="77" required autofocus placeholder="Introduzca el código de barras del producto" value="<?= e($q) ?>">
    </div>
    <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
</form>
<?php if ($noExiste): ?>
    <div class="aviso aviso-error" style="margin-top:16px;">No existe un producto con el código «<?= e($q) ?>».</div>
<?php elseif ($prod): ?>
    <p class="resultado-busqueda">Kardex de <strong><?= e($prod['producto_nombre']) ?></strong> — stock actual: <?= (int) $prod['producto_stock_total'] ?>.</p>
    <?php kardex_tabla($filas); ?>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
