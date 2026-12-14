<?php
require __DIR__ . '/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare(
    'SELECT c.*, p.proveedor_nombre, p.proveedor_tipo_documento, p.proveedor_numero_documento,
            u.usuario_nombre, u.usuario_apellido
     FROM compra c
     INNER JOIN proveedor p ON p.proveedor_id = c.proveedor_id
     INNER JOIN usuario u ON u.usuario_id = c.usuario_id
     WHERE c.compra_id = ?'
);
$st->execute([$id]);
$compra = $st->fetch();
if (!$compra) {
    flash('error', 'La compra no existe.');
    ir('compra_lista.php');
}

$st = $pdo->prepare(
    'SELECT d.*, p.producto_codigo, p.producto_nombre
     FROM compra_detalle d
     INNER JOIN producto p ON p.producto_id = d.producto_id
     WHERE d.compra_id = ?
     ORDER BY d.compra_detalle_id'
);
$st->execute([$id]);
$detalle = $st->fetchAll();

$st = $pdo->prepare("SELECT producto_id, SUM(devolucion_cantidad) AS c FROM devolucion WHERE compra_id = ? AND devolucion_tipo = 'Devolución de compra' GROUP BY producto_id");
$st->execute([$id]);
$devueltas = array_column($st->fetchAll(), 'c', 'producto_id');
$puedeDevolver = ($_SESSION['cargo'] ?? '') === 'Administrador';

$titulo = 'Detalle de compra';
$activo = 'compras';
$mod = 'compras';
$tab = 'lista';
$tituloPestana = 'Detalle de la compra N.° ' . $id;
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<div class="panel-caja">
    <div class="form-grid">
        <div><strong>Fecha:</strong> <?= e(fecha_pe($compra['compra_fecha'])) ?></div>
        <div><strong>Proveedor:</strong> <?= e($compra['proveedor_nombre']) ?>
            <small>(<?= e($compra['proveedor_tipo_documento'] . ' ' . $compra['proveedor_numero_documento']) ?>)</small></div>
        <div><strong>Registrada por:</strong> <?= e($compra['usuario_nombre'] . ' ' . $compra['usuario_apellido']) ?></div>
    </div>
</div>

<div class="tabla-caja" style="margin-top:16px;">
    <table class="tabla tabla-oscura">
        <thead>
            <tr><th>#</th><th>Código</th><th class="izq">Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><?php if ($puedeDevolver): ?><th>Devolver</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php foreach ($detalle as $i => $l): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($l['producto_codigo']) ?></td>
                <td class="izq"><?= e($l['producto_nombre']) ?></td>
                <td><?= (int) $l['compra_detalle_cantidad'] ?></td>
                <td><?= soles($l['compra_detalle_precio']) ?></td>
                <td><?= soles($l['compra_detalle_subtotal']) ?></td>
                <?php if ($puedeDevolver): ?>
                    <?php $resta = (int) $l['compra_detalle_cantidad'] - (int) ($devueltas[$l['producto_id']] ?? 0); ?>
                    <td>
                    <?php if ($resta > 0): ?>
                        <form method="post" action="devolucion_proceso.php" class="dev-form" onsubmit="return confirm('¿Registrar esta devolución al proveedor? El producto saldrá del stock.');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="tipo" value="compra">
                            <input type="hidden" name="id" value="<?= (int) $compra['compra_id'] ?>">
                            <input type="hidden" name="producto_id" value="<?= (int) $l['producto_id'] ?>">
                            <input type="number" name="cantidad" min="1" max="<?= $resta ?>" value="1" required title="Máximo <?= $resta ?>">
                            <input type="text" name="motivo" maxlength="200" placeholder="Motivo">
                            <button type="submit" class="btn btn-rojo btn-chico">Devolver</button>
                        </form>
                    <?php else: ?>
                        <small>Devuelto</small>
                    <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="panel-caja" style="margin-top:16px;max-width:360px;margin-left:auto;">
    <div class="totales" style="margin-top:0;border-top:0;">
        <div><span>Subtotal</span><strong><?= soles($compra['compra_subtotal']) ?></strong></div>
        <div><span><?= e(IMPUESTO_NOMBRE) ?> (<?= (int) round(IGV * 100) ?>%)</span><strong><?= soles($compra['compra_igv']) ?></strong></div>
        <div class="total"><span>Total</span><strong><?= soles($compra['compra_total']) ?></strong></div>
    </div>
</div>
<div class="acciones"><a href="compra_lista.php" class="btn btn-gris">Volver a la lista</a></div>
<?php require __DIR__ . '/pie.php'; ?>
