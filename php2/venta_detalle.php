<?php
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare(
    'SELECT v.*, c.cliente_nombre, c.cliente_apellido, c.cliente_tipo_documento, c.cliente_numero_documento,
            u.usuario_nombre, u.usuario_apellido, ca.caja_numero, ca.caja_nombre
     FROM venta v
     INNER JOIN cliente c ON c.cliente_id = v.cliente_id
     INNER JOIN usuario u ON u.usuario_id = v.usuario_id
     INNER JOIN caja ca ON ca.caja_id = v.caja_id
     WHERE v.venta_id = ?'
);
$st->execute([$id]);
$v = $st->fetch();
if (!$v) {
    flash('error', 'La venta no existe.');
    ir('venta_lista.php');
}
$st = $pdo->prepare('SELECT * FROM venta_detalle WHERE venta_codigo = ? ORDER BY venta_detalle_id');
$st->execute([$v['venta_codigo']]);
$detalle = $st->fetchAll();
$st = $pdo->prepare(
    'SELECT p.*, u.usuario_nombre, u.usuario_apellido FROM venta_pago p
     INNER JOIN usuario u ON u.usuario_id = p.usuario_id WHERE p.venta_id = ? ORDER BY p.pago_id'
);
$st->execute([$id]);
$pagos = $st->fetchAll();
// Unidades ya devueltas por producto
$st = $pdo->prepare("SELECT producto_id, SUM(devolucion_cantidad) AS c FROM devolucion WHERE venta_id = ? AND devolucion_tipo = 'Devolución de venta' GROUP BY producto_id");
$st->execute([$id]);
$devueltas = array_column($st->fetchAll(), 'c', 'producto_id');
$puedeDevolver = $v['venta_estado'] !== 'Anulada';
$saldo = max(0, (float) $v['venta_total'] - (float) $v['venta_pagado']);

$titulo = 'Detalle de la venta';
$activo = 'ventas';
$mod = 'ventas';
$tab = 'vrealizadas';
$tituloPestana = 'Detalle de la venta';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
?>
<div class="panel-caja">
    <div class="form-grid">
        <div><strong>Código:</strong> <?= e($v['venta_codigo']) ?></div>
        <div><strong>Fecha:</strong> <?= e(fecha_hora_pe($v['venta_fecha'], $v['venta_hora'])) ?></div>
        <div><strong>Estado:</strong> <?= insignia_estado($v['venta_estado']) ?></div>
        <div><strong>Tipo:</strong> <?= e($v['venta_tipo']) ?> (precio <?= e(mb_strtolower($v['venta_precio'])) ?>)</div>
        <div><strong>Cliente:</strong> <?= e($v['cliente_nombre'] . ' ' . $v['cliente_apellido']) ?>
            <small>(<?= e($v['cliente_tipo_documento'] . ' ' . $v['cliente_numero_documento']) ?>)</small></div>
        <div><strong>Vendedor:</strong> <?= e($v['usuario_nombre'] . ' ' . $v['usuario_apellido']) ?></div>
        <div><strong>Caja:</strong> #<?= (int) $v['caja_numero'] ?> - <?= e($v['caja_nombre']) ?></div>
        <?php if ($v['venta_comentario'] !== ''): ?><div><strong>Comentarios:</strong> <?= e($v['venta_comentario']) ?></div><?php endif; ?>
    </div>
</div>

<div class="tabla-caja" style="margin-top:16px;">
    <table class="tabla tabla-oscura tabla-azul">
        <thead><tr><th>#</th><th class="izq">Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><?php if ($puedeDevolver): ?><th>Devolver</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($detalle as $i => $l): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td class="izq"><?= e($l['venta_detalle_descripcion']) ?></td>
                <td><?= (int) $l['venta_detalle_cantidad'] ?></td>
                <td><?= soles($l['venta_detalle_precio_venta']) ?></td>
                <td><?= soles($l['venta_detalle_total']) ?></td>
                <?php if ($puedeDevolver): ?>
                    <?php $resta = (int) $l['venta_detalle_cantidad'] - (int) ($devueltas[$l['producto_id']] ?? 0); ?>
                    <td>
                    <?php if ($resta > 0): ?>
                        <form method="post" action="devolucion_proceso.php" class="dev-form" onsubmit="return confirm('¿Registrar esta devolución? El producto volverá al stock.');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="tipo" value="venta">
                            <input type="hidden" name="id" value="<?= (int) $v['venta_id'] ?>">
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

<div class="panel-caja" style="margin-top:16px;max-width:380px;margin-left:auto;">
    <div class="totales" style="margin-top:0;border-top:0;">
        <div><span>Subtotal</span><strong>+ <?= soles($v['venta_subtotal']) ?></strong></div>
        <div><span><?= e(IMPUESTO_NOMBRE) ?> (<?= (int) round(IGV * 100) ?>%)</span><strong>+ <?= soles($v['venta_igv']) ?></strong></div>
        <div><span>Descuento (<?= (int) $v['venta_descuento'] ?>%)</span><strong>- <?= soles($v['venta_descuento_monto']) ?></strong></div>
        <div class="total"><span>Total</span><strong><?= soles($v['venta_total']) ?></strong></div>
        <div><span>Pagado</span><strong><?= soles($v['venta_pagado']) ?></strong></div>
        <?php if ($v['venta_tipo'] === 'Contado'): ?>
            <div><span>Cambio devuelto</span><strong><?= soles($v['venta_cambio']) ?></strong></div>
        <?php elseif ($v['venta_estado'] !== 'Anulada'): ?>
            <div><span>Saldo pendiente</span><strong><?= soles($saldo) ?></strong></div>
        <?php endif; ?>
    </div>
</div>

<?php if ($pagos): ?>
    <h2 style="margin:22px 0 8px;font-weight:300;">Pagos posteriores</h2>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura tabla-azul">
            <thead><tr><th>#</th><th>Fecha</th><th>Monto</th><th>Registrado por</th></tr></thead>
            <tbody>
            <?php foreach ($pagos as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e(fecha_hora_pe($p['pago_fecha'], $p['pago_hora'])) ?></td>
                    <td><?= soles($p['pago_monto']) ?></td>
                    <td><?= e($p['usuario_nombre'] . ' ' . $p['usuario_apellido']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<div class="acciones">
    <a href="venta_lista.php" class="btn btn-gris">Volver a la lista</a>
    <a href="venta_ticket.php?id=<?= (int) $v['venta_id'] ?>" target="_blank" rel="noopener" class="btn btn-celeste">Imprimir ticket</a>
    <?php if ($v['venta_estado'] === 'Pendiente'): ?>
        <a href="venta_pago.php?id=<?= (int) $v['venta_id'] ?>" class="btn btn-verde">Registrar pago</a>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../php1/pie.php'; ?>
