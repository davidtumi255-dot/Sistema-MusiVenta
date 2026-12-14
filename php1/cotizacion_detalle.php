<?php
require __DIR__ . '/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare(
    'SELECT c.*, cl.cliente_nombre, cl.cliente_apellido, cl.cliente_tipo_documento, cl.cliente_numero_documento,
            u.usuario_nombre, u.usuario_apellido
     FROM cotizacion c
     INNER JOIN cliente cl ON cl.cliente_id = c.cliente_id
     INNER JOIN usuario u ON u.usuario_id = c.usuario_id
     WHERE c.cotizacion_id = ?'
);
$st->execute([$id]);
$c = $st->fetch();
if (!$c) {
    flash('error', 'La cotización no existe.');
    ir('cotizacion_lista.php');
}
$st = $pdo->prepare('SELECT * FROM cotizacion_detalle WHERE cotizacion_id = ? ORDER BY cotizacion_detalle_id');
$st->execute([$id]);
$detalle = $st->fetchAll();

$titulo = 'Detalle de la cotización';
$activo = 'cotizaciones';
$mod = 'cotizaciones';
$tab = 'crealizadas';
$tituloPestana = 'Cotización N.° ' . $id;
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<div class="panel-caja">
    <div class="form-grid">
        <div><strong>Código:</strong> <?= e($c['cotizacion_codigo']) ?></div>
        <div><strong>Fecha:</strong> <?= e(fecha_hora_pe($c['cotizacion_fecha'], $c['cotizacion_hora'])) ?></div>
        <div><strong>Precios:</strong> <?= e($c['cotizacion_precio']) ?></div>
        <div><strong>Cliente:</strong> <?= e($c['cliente_nombre'] . ' ' . $c['cliente_apellido']) ?>
            <small>(<?= e($c['cliente_tipo_documento'] . ' ' . $c['cliente_numero_documento']) ?>)</small></div>
        <div><strong>Vendedor:</strong> <?= e($c['usuario_nombre'] . ' ' . $c['usuario_apellido']) ?></div>
    </div>
</div>

<div class="tabla-caja" style="margin-top:16px;">
    <table class="tabla tabla-oscura tabla-azul">
        <thead><tr><th>#</th><th>Código</th><th class="izq">Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
        <tbody>
        <?php foreach ($detalle as $i => $l): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($l['cotizacion_detalle_codigo']) ?></td>
                <td class="izq"><?= e($l['cotizacion_detalle_descripcion']) ?></td>
                <td><?= (int) $l['cotizacion_detalle_cantidad'] ?></td>
                <td><?= soles($l['cotizacion_detalle_precio']) ?></td>
                <td><?= soles($l['cotizacion_detalle_total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="panel-caja" style="margin-top:16px;max-width:380px;margin-left:auto;">
    <div class="totales" style="margin-top:0;border-top:0;">
        <div><span>Subtotal</span><strong>+ <?= soles($c['cotizacion_subtotal']) ?></strong></div>
        <div><span><?= e(IMPUESTO_NOMBRE) ?> (<?= (int) round(IGV * 100) ?>%)</span><strong>+ <?= soles($c['cotizacion_igv']) ?></strong></div>
        <div><span>Descuento (<?= (int) $c['cotizacion_descuento'] ?>%)</span><strong>- <?= soles($c['cotizacion_descuento_monto']) ?></strong></div>
        <div class="total"><span>Total</span><strong><?= soles($c['cotizacion_total']) ?></strong></div>
    </div>
</div>
<div class="acciones">
    <a href="cotizacion_lista.php" class="btn btn-gris">Volver a la lista</a>
    <button type="button" class="btn btn-celeste" onclick="window.print()">Imprimir</button>
    <a href="venta_nueva.php?cotizacion=<?= (int) $c['cotizacion_id'] ?>" class="btn btn-verde">Crear venta</a>
</div>
<?php require __DIR__ . '/pie.php'; ?>
