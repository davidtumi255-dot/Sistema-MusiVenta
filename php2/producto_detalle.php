<?php
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare(
    "SELECT p.*, c.categoria_nombre, pr.proveedor_nombre,
            (SELECT COALESCE(SUM(d.venta_detalle_cantidad), 0) FROM venta_detalle d INNER JOIN venta vv ON vv.venta_codigo = d.venta_codigo WHERE d.producto_id = p.producto_id AND vv.venta_estado <> 'Anulada') AS vendidos
     FROM producto p
     INNER JOIN categoria c ON c.categoria_id = p.categoria_id
     LEFT JOIN proveedor pr ON pr.proveedor_id = p.proveedor_id
     WHERE p.producto_id = ?"
);
$st->execute([$id]);
$p = $st->fetch();
if (!$p) {
    flash('error', 'El producto no existe.');
    ir('producto_lista.php');
}

$vence = (int) $p['producto_vence'] === 1 && $p['producto_fecha_vencimiento'] !== null;
$garantia = $p['producto_garantia_unidad'] === 'N/A' ? 'Sin garantía' : (int) $p['producto_garantia'] . ' ' . mb_strtolower($p['producto_garantia_unidad']);
$datos = [
    'Código de barras' => $p['producto_codigo'],
    'SKU' => $p['producto_sku'] !== '' ? $p['producto_sku'] : '—',
    'Categoría' => $p['categoria_nombre'],
    'Proveedor' => $p['proveedor_nombre'] ?? '—',
    'Marca' => $p['producto_marca'],
    'Modelo' => $p['producto_modelo'] !== '' ? $p['producto_modelo'] : '—',
    'Color' => $p['producto_color'] !== '' ? $p['producto_color'] : '—',
    'Presentación' => $p['producto_tipo_unidad'],
    'Stock disponible' => (int) $p['producto_stock_total'],
    'Stock mínimo' => (int) $p['producto_stock_minimo'],
    'Unidades vendidas' => (int) $p['vendidos'],
    'Precio de compra' => soles($p['producto_precio_compra']),
    'Precio de venta' => soles($p['producto_precio_venta']),
    'Precio por mayoreo' => soles($p['producto_precio_mayoreo']),
    'Descuento en venta' => (int) $p['producto_descuento'] . ' %',
    'Vencimiento' => $vence ? fecha_pe($p['producto_fecha_vencimiento']) : 'No tiene',
    'Garantía de fábrica' => $garantia,
    'Estado' => $p['producto_estado'],
];

$titulo = 'Detalle del producto';
$activo = 'productos';
$mod = 'productos';
$tab = 'almacen';
$tituloPestana = 'Detalle del producto';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
?>
<div class="panel-caja">
    <div class="detalle-prod">
        <div class="prod-img" style="width:200px;height:200px;">
            <?php if ($p['producto_foto'] !== ''): ?>
                <img src="<?= e($p['producto_foto']) ?>" alt="">
            <?php else: ?>
                <?= $iconos['productos'] ?>
            <?php endif; ?>
        </div>
        <div style="flex:1;min-width:260px;">
            <h2 style="margin-bottom:14px;"><?= (int) $p['producto_id'] ?> - <?= e($p['producto_nombre']) ?></h2>
            <div class="detalle-grid">
                <?php foreach ($datos as $etiqueta => $valor): ?>
                    <div><small><?= e($etiqueta) ?></small><strong><?= e($valor) ?></strong></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="acciones-centro">
        <a href="producto_lista.php" class="btn btn-gris">Volver</a>
        <a href="producto_editar.php?id=<?= (int) $p['producto_id'] ?>" class="btn btn-celeste">Actualizar</a>
    </div>
</div>
<?php require __DIR__ . '/../php1/pie.php'; ?>
