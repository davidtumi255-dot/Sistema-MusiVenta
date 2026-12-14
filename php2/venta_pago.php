<?php
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$st = $pdo->prepare(
    'SELECT v.*, c.cliente_nombre, c.cliente_apellido FROM venta v
     INNER JOIN cliente c ON c.cliente_id = v.cliente_id WHERE v.venta_id = ?'
);
$st->execute([$id]);
$v = $st->fetch();
if (!$v) {
    flash('error', 'La venta no existe.');
    ir('venta_pendientes.php');
}
if ($v['venta_estado'] !== 'Pendiente') {
    flash('error', 'Esta venta no tiene pagos pendientes.');
    ir('venta_detalle.php?id=' . $id);
}
$caja = caja_actual($pdo);
$errores = [];
$monto = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $monto = str_replace(',', '.', trim($_POST['monto'] ?? ''));
    if (!$caja || $caja['caja_estado'] !== 'Habilitada') {
        $errores[] = 'Su caja no está disponible para registrar pagos.';
    }
    if (!is_numeric($monto) || (float) $monto <= 0) {
        $errores[] = 'Ingrese un monto mayor a 0.';
    }
    if (!$errores) {
        try {
            $pdo->beginTransaction();
            // Se vuelve a leer la venta bloqueada para que dos pagos a la vez no se pisen
            $st = $pdo->prepare('SELECT venta_total, venta_pagado, venta_estado FROM venta WHERE venta_id = ? FOR UPDATE');
            $st->execute([$id]);
            $actual = $st->fetch();
            $saldoCents = (int) round(((float) $actual['venta_total'] - (float) $actual['venta_pagado']) * 100);
            $montoCents = (int) round((float) $monto * 100);
            if ($actual['venta_estado'] !== 'Pendiente') {
                $errores[] = 'Esta venta ya no tiene pagos pendientes.';
            } elseif ($montoCents > $saldoCents) {
                $errores[] = 'El monto no puede ser mayor al saldo pendiente (' . soles($saldoCents / 100) . ').';
            }
            if ($errores) {
                $pdo->rollBack();
            } else {
                $pdo->prepare('INSERT INTO venta_pago (venta_id, pago_fecha, pago_hora, pago_monto, usuario_id, caja_id) VALUES (?,?,?,?,?,?)')
                    ->execute([$id, date('Y-m-d'), date('h:i a'), $montoCents / 100, $_SESSION['usuario_id'], (int) $caja['caja_id']]);
                $pdo->prepare('UPDATE venta SET venta_pagado = venta_pagado + ?, venta_estado = ? WHERE venta_id = ?')
                    ->execute([$montoCents / 100, $montoCents >= $saldoCents ? 'Pagada' : 'Pendiente', $id]);
                $pdo->prepare('UPDATE caja SET caja_efectivo = caja_efectivo + ? WHERE caja_id = ?')
                    ->execute([$montoCents / 100, (int) $caja['caja_id']]);
                $pdo->commit();
                flash('ok', $montoCents >= $saldoCents ? 'Pago registrado. La venta quedó pagada.' : 'Pago registrado correctamente.');
                ir('venta_detalle.php?id=' . $id);
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = 'No se pudo registrar el pago. Intente de nuevo.';
        }
    }
    // Se recarga el saldo mostrado
    $st = $pdo->prepare('SELECT * FROM venta WHERE venta_id = ?');
    $st->execute([$id]);
    $v = $st->fetch() ?: $v;
}
$saldo = max(0, (float) $v['venta_total'] - (float) $v['venta_pagado']);

$titulo = 'Registrar pago';
$activo = 'ventas';
$mod = 'ventas';
$tab = 'vpendientes';
$tituloPestana = 'Registrar pago';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
?>
<?php if ($errores): ?>
    <div class="aviso aviso-error"><ul><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<form method="post" class="panel-caja" autocomplete="off" style="max-width:520px;">
    <?= csrf_campo() ?>
    <input type="hidden" name="id" value="<?= (int) $v['venta_id'] ?>">
    <h2>Venta <?= e($v['venta_codigo']) ?></h2>
    <p>Cliente: <strong><?= e($v['cliente_nombre'] . ' ' . $v['cliente_apellido']) ?></strong></p>
    <div class="totales" style="margin-top:0;">
        <div><span>Total de la venta</span><strong><?= soles($v['venta_total']) ?></strong></div>
        <div><span>Pagado hasta ahora</span><strong><?= soles($v['venta_pagado']) ?></strong></div>
        <div class="total"><span>Saldo pendiente</span><strong><?= soles($saldo) ?></strong></div>
    </div>
    <div class="campo" style="margin-top:18px;">
        <label for="monto">Monto del pago (S/) *</label>
        <input type="number" id="monto" name="monto" min="0.01" max="<?= e(number_format($saldo, 2, '.', '')) ?>" step="0.01" required autofocus value="<?= e($monto) ?>">
        <div class="ayuda">El dinero se suma a la caja <?= $caja ? '#' . (int) $caja['caja_numero'] . ' - ' . e($caja['caja_nombre']) : '(sin caja asignada)' ?>.</div>
    </div>
    <div class="acciones-centro">
        <a href="venta_pendientes.php" class="btn btn-gris">Cancelar</a>
        <button type="submit" class="btn btn-celeste">Registrar pago</button>
    </div>
</form>
<?php require __DIR__ . '/../php1/pie.php'; ?>
