<?php
// Mis compras: lista de compras del cliente y detalle (desde aquí se piden las devoluciones)
require __DIR__ . '/tienda_inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$venta = null;
if ($id > 0) {
    $st = $pdo->prepare('SELECT * FROM venta WHERE venta_id = ? AND usuario_id = ?');
    $st->execute([$id, $_SESSION['usuario_id']]);
    $venta = $st->fetch();
    if (!$venta) {
        flash('error', 'La compra no existe.');
        ir('tienda_compras.php');
    }
}

$titulo = 'Mis compras';
$activo = 'compras';
require __DIR__ . '/tienda_cabecera.php';
?>
<?php if ($venta): ?>
<?php
    $st = $pdo->prepare(
        'SELECT d.producto_id, d.venta_detalle_descripcion AS nombre, d.venta_detalle_precio_venta AS precio,
                SUM(d.venta_detalle_cantidad) AS cantidad, SUM(d.venta_detalle_total) AS total
         FROM venta_detalle d WHERE d.venta_codigo = ?
         GROUP BY d.producto_id, d.venta_detalle_descripcion, d.venta_detalle_precio_venta
         ORDER BY d.producto_id'
    );
    $st->execute([$venta['venta_codigo']]);
    $lineas = $st->fetchAll();
    $st = $pdo->prepare("SELECT producto_id, SUM(devolucion_cantidad) AS cant FROM devolucion WHERE venta_id = ? AND devolucion_tipo = 'Devolución de venta' GROUP BY producto_id");
    $st->execute([$venta['venta_id']]);
    $devueltas = array_column($st->fetchAll(), 'cant', 'producto_id');
    $anulada = $venta['venta_estado'] === 'Anulada';
?>
<h1>Compra <?= e($venta['venta_codigo']) ?></h1>
<p class="tienda-sub"><?= e(fecha_hora_pe($venta['venta_fecha'], $venta['venta_hora'])) ?> · <?= e($venta['venta_estado']) ?> · Total <?= e(soles($venta['venta_total'])) ?></p>

<div class="tabla-caja">
<table class="tabla tabla-oscura">
    <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Total</th><th>Devolver</th></tr></thead>
    <tbody>
    <?php foreach ($lineas as $l):
        $pid = (int) $l['producto_id'];
        $yaDev = (int) ($devueltas[$pid] ?? 0);
        $quedan = (int) $l['cantidad'] - $yaDev;
    ?>
        <tr>
            <td><?= e($l['nombre']) ?></td>
            <td><?= e(soles($l['precio'])) ?></td>
            <td><?= (int) $l['cantidad'] ?><?= $yaDev > 0 ? ' <small>(' . $yaDev . ' devuelta/s)</small>' : '' ?></td>
            <td><?= e(soles($l['total'])) ?></td>
            <td>
                <?php if (!$anulada && $quedan > 0): ?>
                <form method="post" action="tienda_devolucion.php" class="tienda-devolver">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="id" value="<?= (int) $venta['venta_id'] ?>">
                    <input type="hidden" name="producto_id" value="<?= $pid ?>">
                    <input type="number" name="cantidad" value="1" min="1" max="<?= $quedan ?>" aria-label="Cantidad a devolver">
                    <input type="text" name="motivo" maxlength="200" placeholder="Motivo (opcional)" aria-label="Motivo">
                    <button type="submit" class="btn btn-celeste btn-chico">Devolver</button>
                </form>
                <?php else: ?>
                    <small>—</small>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><td colspan="3">Total</td><td colspan="2"><strong><?= e(soles($venta['venta_total'])) ?></strong></td></tr></tfoot>
</table>
</div>
<p class="tienda-acciones">
    <a class="btn btn-celeste" href="tienda_ticket.php?id=<?= (int) $venta['venta_id'] ?>" target="_blank" rel="noopener">Ver ticket de pago</a>
    <a class="btn btn-gris" href="tienda_compras.php">Volver a mis compras</a>
</p>

<?php else: ?>
<?php
    $st = $pdo->prepare('SELECT venta_id, venta_codigo, venta_fecha, venta_hora, venta_total, venta_estado FROM venta WHERE usuario_id = ? ORDER BY venta_id DESC');
    $st->execute([$_SESSION['usuario_id']]);
    $compras = $st->fetchAll();
?>
<h1>Mis compras</h1>
<?php if (!$compras): ?>
    <p class="tienda-vacio">Todavía no ha realizado compras. <a href="tienda.php">Ver productos</a></p>
<?php else: ?>
<div class="tabla-caja">
<table class="tabla tabla-oscura">
    <thead><tr><th>#</th><th>Código</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach ($compras as $c): ?>
        <tr>
            <td><?= (int) $c['venta_id'] ?></td>
            <td><?= e($c['venta_codigo']) ?></td>
            <td><?= e(fecha_hora_pe($c['venta_fecha'], $c['venta_hora'])) ?></td>
            <td><?= e(soles($c['venta_total'])) ?></td>
            <td><?= e($c['venta_estado']) ?></td>
            <td>
                <a class="btn btn-celeste btn-chico" href="tienda_compras.php?id=<?= (int) $c['venta_id'] ?>">Ver / devolver</a>
                <a class="btn btn-gris btn-chico" href="tienda_ticket.php?id=<?= (int) $c['venta_id'] ?>" target="_blank" rel="noopener">Ver ticket de pago</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<p class="ayuda"><?= count($compras) ?> compra(s) en total.</p>
<?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/tienda_pie.php'; ?>
