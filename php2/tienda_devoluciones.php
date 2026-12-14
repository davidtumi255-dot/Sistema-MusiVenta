<?php
// Devoluciones: lista de las devoluciones que hizo el cliente
$titulo = 'Devoluciones';
$activo = 'devoluciones';
require __DIR__ . '/tienda_cabecera.php';

$st = $pdo->prepare(
    "SELECT d.devolucion_fecha, d.devolucion_hora, d.devolucion_cantidad, d.devolucion_total, d.devolucion_reembolso,
            d.devolucion_motivo, p.producto_nombre, v.venta_codigo, v.venta_id
     FROM devolucion d
     INNER JOIN venta v ON v.venta_id = d.venta_id
     INNER JOIN producto p ON p.producto_id = d.producto_id
     WHERE v.usuario_id = ? AND d.devolucion_tipo = 'Devolución de venta'
     ORDER BY d.devolucion_id DESC"
);
$st->execute([$_SESSION['usuario_id']]);
$devoluciones = $st->fetchAll();
?>
<h1>Mis devoluciones</h1>
<p class="tienda-sub">Para devolver un producto, abra la compra en <a href="tienda_compras.php">Mis compras</a> y use el botón «Devolver».</p>

<?php if (!$devoluciones): ?>
    <p class="tienda-vacio">Todavía no ha hecho devoluciones.</p>
<?php else: ?>
<div class="tabla-caja">
<table class="tabla tabla-oscura">
    <thead><tr><th>Fecha</th><th>Producto</th><th>Cantidad</th><th>Reembolso</th><th>Motivo</th><th>Compra</th></tr></thead>
    <tbody>
    <?php foreach ($devoluciones as $d): ?>
        <tr>
            <td><?= e(fecha_hora_pe($d['devolucion_fecha'], $d['devolucion_hora'])) ?></td>
            <td><?= e($d['producto_nombre']) ?></td>
            <td><?= (int) $d['devolucion_cantidad'] ?></td>
            <td><?= e(soles($d['devolucion_reembolso'])) ?></td>
            <td><?= e($d['devolucion_motivo'] !== '' ? $d['devolucion_motivo'] : '—') ?></td>
            <td><a href="tienda_compras.php?id=<?= (int) $d['venta_id'] ?>"><?= e($d['venta_codigo']) ?></a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<p class="ayuda"><?= count($devoluciones) ?> devolución(es) en total.</p>
<?php endif; ?>
<?php require __DIR__ . '/tienda_pie.php'; ?>
