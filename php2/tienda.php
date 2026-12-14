<?php
// Productos: catálogo para el cliente (puede filtrar por categoría y buscar)
$titulo = 'Productos';
$activo = 'productos';
require __DIR__ . '/tienda_cabecera.php';

$categoriaId = (int) ($_GET['categoria'] ?? 0);
$q = trim($_GET['q'] ?? '');

$vend = "(SELECT COALESCE(SUM(d.venta_detalle_cantidad), 0) FROM venta_detalle d INNER JOIN venta vv ON vv.venta_codigo = d.venta_codigo WHERE d.producto_id = p.producto_id AND vv.venta_estado <> 'Anulada')";
$where = "p.producto_estado = 'Habilitado' AND c.categoria_estado = 'Habilitada'";
$par = [];
if ($categoriaId > 0) {
    $where .= ' AND p.categoria_id = ?';
    $par[] = $categoriaId;
}
if ($q !== '') {
    $where .= ' AND (p.producto_nombre LIKE ? OR p.producto_marca LIKE ? OR p.producto_modelo LIKE ? OR p.producto_codigo LIKE ?)';
    $like = '%' . $q . '%';
    array_push($par, $like, $like, $like, $like);
}
$st = $pdo->prepare("SELECT COUNT(*) FROM producto p INNER JOIN categoria c ON c.categoria_id = p.categoria_id WHERE $where");
$st->execute($par);
$total = (int) $st->fetchColumn();
[$pagina, $paginas, $offset] = paginar($total);

$st = $pdo->prepare(
    "SELECT p.*, c.categoria_nombre, $vend AS vendidos
     FROM producto p
     INNER JOIN categoria c ON c.categoria_id = p.categoria_id
     WHERE $where
     ORDER BY c.categoria_nombre, p.producto_nombre
     LIMIT " . POR_PAGINA . " OFFSET $offset"
);
$st->execute($par);
$productos = $st->fetchAll();

$categorias = $pdo->query("SELECT categoria_id, categoria_nombre FROM categoria WHERE categoria_estado = 'Habilitada' ORDER BY categoria_nombre")->fetchAll();
$volver = 'tienda.php' . ($_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '');
?>
<h1>Nuestros instrumentos</h1>
<p class="tienda-sub">Elija un producto y agréguelo al carrito para comprarlo.</p>

<form method="get" class="tienda-filtros">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Buscar producto, marca o modelo">
    <select name="categoria">
        <option value="0">Todas las categorías</option>
        <?php foreach ($categorias as $c): ?>
            <option value="<?= (int) $c['categoria_id'] ?>"<?= $categoriaId === (int) $c['categoria_id'] ? ' selected' : '' ?>><?= e($c['categoria_nombre']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-celeste">Buscar</button>
</form>

<?php if (!$productos): ?>
    <div class="vacio-grande"><p>No se encontraron instrumentos.</p></div>
<?php endif; ?>

<?php foreach ($productos as $p):
    $final = precio_unitario_cents($p, false) / 100;
    $stock = (int) $p['producto_stock_total'];
    $vence = (int) $p['producto_vence'] === 1 && $p['producto_fecha_vencimiento'] !== null;
?>
<article class="prod-card">
    <div class="prod-img">
        <?php if ($p['producto_foto'] !== ''): ?>
            <img src="<?= e($p['producto_foto']) ?>" alt="">
        <?php else: ?>
            <?= $iconos['productos'] ?>
        <?php endif; ?>
    </div>
    <div class="prod-cuerpo">
        <h3><?= (int) $p['producto_id'] ?> - <?= e(mb_strtoupper($p['producto_nombre'])) ?></h3>
        <div class="prod-datos">
            <div>Código de barras: <span><?= e($p['producto_codigo']) ?></span></div>
            <div>SKU: <span><?= e($p['producto_sku']) ?></span></div>
            <div>Precio: <span><?= e(soles($final)) ?></span>
                <?php if ((int) $p['producto_descuento'] > 0): ?>
                    <em class="descuento"><?= (int) $p['producto_descuento'] ?>% de descuento</em>
                <?php endif; ?>
            </div>
            <div>Estado: <span><?= e($p['producto_estado']) ?></span></div>
            <div class="<?= $stock < 1 ? 'texto-rojo' : '' ?>">Disponibles: <span><?= $stock ?></span></div>
            <div>Vendidos: <span><?= (int) $p['vendidos'] ?></span></div>
            <div>Vencimiento: <span><?= $vence ? e(fecha_pe($p['producto_fecha_vencimiento'])) : 'No tiene' ?></span></div>
            <div>Categoría: <span><?= e($p['categoria_nombre']) ?></span></div>
        </div>
        <div class="prod-opciones">
            <strong>Opciones:</strong>
            <?php if ($stock > 0): ?>
            <form method="post" action="tienda_carrito.php" class="tienda-agregar">
                <?= csrf_campo() ?>
                <input type="hidden" name="accion" value="agregar">
                <input type="hidden" name="id" value="<?= (int) $p['producto_id'] ?>">
                <input type="hidden" name="volver" value="<?= e($volver) ?>">
                <input type="number" name="cantidad" value="1" min="1" max="<?= $stock ?>" aria-label="Cantidad">
                <button type="submit" class="btn btn-gris btn-chico">Agregar al carrito</button>
                <button type="submit" name="comprar" value="1" class="btn btn-celeste btn-chico">Comprar</button>
            </form>
            <?php else: ?>
                <span class="texto-rojo">Agotado</span>
            <?php endif; ?>
        </div>
    </div>
</article>
<?php endforeach; ?>

<?php if ($total > 0): ?>
    <p class="ayuda" style="text-align:right;">
        Mostrando productos <?= $offset + 1 ?> al <?= $offset + count($productos) ?> de un total de <?= $total ?>
    </p>
    <?= nav_paginas($pagina, $paginas, 'tienda.php', ['q' => $q, 'categoria' => $categoriaId ?: '']) ?>
<?php endif; ?>
<?php require __DIR__ . '/tienda_pie.php'; ?>
