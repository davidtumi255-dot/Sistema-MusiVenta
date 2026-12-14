<?php
require __DIR__ . '/../php1/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('venta_lista.php');
}
csrf_validar();
if (($_SESSION['cargo'] ?? '') !== 'Administrador') {
    flash('error', 'Solo un administrador puede anular ventas.');
    ir('venta_lista.php');
}

$id = (int) ($_POST['id'] ?? 0);
try {
    $pdo->beginTransaction();
    $st = $pdo->prepare('SELECT * FROM venta WHERE venta_id = ? FOR UPDATE');
    $st->execute([$id]);
    $v = $st->fetch();
    if (!$v) {
        $pdo->rollBack();
        flash('error', 'La venta no existe.');
        ir('venta_lista.php');
    }
    if ($v['venta_estado'] === 'Anulada') {
        $pdo->rollBack();
        flash('error', 'La venta ya estaba anulada.');
        ir('venta_anuladas.php');
    }

    // Si ya tiene devoluciones, anularla duplicaría el regreso de productos y dinero
    $st = $pdo->prepare('SELECT COUNT(*) FROM devolucion WHERE venta_id = ?');
    $st->execute([$id]);
    if ($st->fetchColumn() > 0) {
        $pdo->rollBack();
        flash('error', 'La venta tiene devoluciones registradas, por eso ya no se puede anular.');
        ir('venta_lista.php');
    }

    // Los productos vuelven al stock
    $st = $pdo->prepare('SELECT producto_id, venta_detalle_cantidad FROM venta_detalle WHERE venta_codigo = ?');
    $st->execute([$v['venta_codigo']]);
    $sube = $pdo->prepare('UPDATE producto SET producto_stock_total = producto_stock_total + ? WHERE producto_id = ?');
    foreach ($st->fetchAll() as $l) {
        $sube->execute([(int) $l['venta_detalle_cantidad'], (int) $l['producto_id']]);
    }

    // El dinero cobrado sale de cada caja donde entró: primero lo del momento de la venta, luego cada pago posterior
    $st = $pdo->prepare('SELECT caja_id, pago_monto FROM venta_pago WHERE venta_id = ?');
    $st->execute([$id]);
    $pagos = $st->fetchAll();
    $sumaPagos = 0;
    $baja = $pdo->prepare('UPDATE caja SET caja_efectivo = caja_efectivo - ? WHERE caja_id = ?');
    foreach ($pagos as $p) {
        $sumaPagos += (float) $p['pago_monto'];
        $baja->execute([$p['pago_monto'], (int) $p['caja_id']]);
    }
    $inicial = (float) $v['venta_pagado'] - (float) $v['venta_cambio'] - $sumaPagos;
    if ($inicial > 0) {
        $baja->execute([round($inicial, 2), (int) $v['caja_id']]);
    }

    $pdo->prepare("UPDATE venta SET venta_estado = 'Anulada' WHERE venta_id = ?")->execute([$id]);
    $pdo->commit();
    flash('ok', 'Venta anulada. Los productos volvieron al stock y el dinero salió de la caja.');
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'No se pudo anular la venta.');
}
ir('venta_anuladas.php');
