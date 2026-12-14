<?php
// Confirmación de pago del cliente: resumen de la compra, monto pagado, cambio y comentarios
require __DIR__ . '/tienda_inicio.php';

[$lineas, $total] = carrito_detalle($pdo);
if (!$lineas) {
    flash('error', 'Su carrito está vacío.');
    ir('tienda_carrito.php');
}
$t = totales_pos($total, 0);

$st = $pdo->prepare('SELECT usuario_nombre, usuario_apellido FROM usuario WHERE usuario_id = ?');
$st->execute([$_SESSION['usuario_id']]);
$u = $st->fetch();
$nombreCliente = $u ? trim($u['usuario_nombre'] . ' ' . $u['usuario_apellido']) : $_SESSION['nombre'];
$pctImpuesto = rtrim(rtrim(number_format(IGV * 100, 2, '.', ''), '0'), '.');

$titulo = 'Confirmar pago';
$activo = 'carrito';
require __DIR__ . '/tienda_cabecera.php';
?>
<h1>Confirmar pago</h1>

<div class="tabla-caja">
<table class="tabla tabla-oscura">
    <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php foreach ($lineas as $l): ?>
        <tr>
            <td><?= e($l['p']['producto_nombre']) ?></td>
            <td><?= e(soles($l['cents'] / 100)) ?></td>
            <td><?= (int) $l['cantidad'] ?></td>
            <td><?= e(soles($l['subtotal'] / 100)) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

<form method="post" action="tienda_carrito.php" id="form-pago" autocomplete="off">
    <?= csrf_campo() ?>
    <input type="hidden" name="accion" value="comprar">
    <div class="form-grid">
        <div class="campo">
            <label>Fecha</label>
            <input type="text" value="<?= e(date('d/m/Y')) ?>" readonly>
        </div>
        <div class="campo">
            <label>Caja</label>
            <input type="text" value="<?= e(CAJA_ONLINE) ?>" readonly>
        </div>
        <div class="campo">
            <label>Cliente</label>
            <input type="text" value="<?= e($nombreCliente) ?>" readonly>
        </div>
        <div class="campo">
            <label>Tipo de venta</label>
            <input type="text" value="Contado" readonly>
        </div>
        <div class="campo">
            <label for="pagado">Total pagado por cliente (S/) *</label>
            <input type="number" id="pagado" name="pagado" min="<?= e(number_format($t['total'] / 100, 2, '.', '')) ?>" step="0.01" required placeholder="0.00" data-total="<?= (int) $t['total'] ?>">
        </div>
        <div class="campo">
            <label for="cambio">Cambio devuelto a cliente (S/)</label>
            <input type="text" id="cambio" value="0.00" readonly>
        </div>
    </div>
    <div class="campo" style="margin-top:14px;">
        <label for="comentario">Comentarios</label>
        <textarea id="comentario" name="comentario" rows="2" maxlength="150" style="width:100%;max-width:520px;"></textarea>
    </div>

    <div class="tabla-caja" style="margin-top:18px;max-width:420px;">
    <table class="tabla tabla-oscura">
        <tbody>
            <tr><td>Subtotal</td><td>+ <?= e(soles($t['subtotal'] / 100)) ?></td></tr>
            <tr><td><?= e(IMPUESTO_NOMBRE) ?> (<?= e($pctImpuesto) ?>%)</td><td>+ <?= e(soles($t['igv'] / 100)) ?></td></tr>
            <tr><td>Descuento</td><td>- <?= e(soles(0)) ?></td></tr>
        </tbody>
        <tfoot><tr><td>Total</td><td><strong><?= e(soles($t['total'] / 100)) ?></strong></td></tr></tfoot>
    </table>
    </div>

    <p class="tienda-acciones">
        <button type="reset" class="btn btn-gris">Limpiar</button>
        <button type="submit" class="btn btn-celeste">Confirmar pago</button>
        <a class="btn btn-gris" href="tienda_carrito.php">Volver al carrito</a>
    </p>
</form>

<script>
(function () {
    var form = document.getElementById('form-pago');
    var pagado = document.getElementById('pagado');
    var cambio = document.getElementById('cambio');
    var total = parseInt(pagado.getAttribute('data-total'), 10);   // en céntimos
    function calcular() {
        var v = Math.round(parseFloat(pagado.value || '0') * 100);
        var c = isNaN(v) ? 0 : Math.max(0, v - total);
        cambio.value = (c / 100).toFixed(2);
    }
    pagado.addEventListener('input', calcular);
    form.addEventListener('reset', function () { setTimeout(calcular, 0); });
})();
</script>
<?php require __DIR__ . '/tienda_pie.php'; ?>
