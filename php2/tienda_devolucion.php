<?php
// Devolución de un producto de una compra del cliente (la envía tienda_compras.php)
require __DIR__ . '/tienda_inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('tienda_compras.php');
}
csrf_validar();

$id     = (int) ($_POST['id'] ?? 0);
$pid    = (int) ($_POST['producto_id'] ?? 0);
$cantTx = trim($_POST['cantidad'] ?? '');
$motivo = trim($_POST['motivo'] ?? '');
$volver = 'tienda_compras.php?id=' . $id;

if (!ctype_digit($cantTx) || (int) $cantTx < 1 || (int) $cantTx > 999999) {
    flash('error', 'La cantidad a devolver debe ser un número entero mayor a 0.');
    ir($volver);
}
if (mb_strlen($motivo) > 200) {
    flash('error', 'El motivo es demasiado largo (máximo 200 caracteres).');
    ir($volver);
}
$cant = (int) $cantTx;

try {
    $pdo->beginTransaction();

    // Solo se pueden devolver productos de compras propias
    $st = $pdo->prepare('SELECT * FROM venta WHERE venta_id = ? AND usuario_id = ? FOR UPDATE');
    $st->execute([$id, $_SESSION['usuario_id']]);
    $v = $st->fetch();
    if (!$v) {
        throw new RuntimeException('La compra no existe.');
    }
    if ($v['venta_estado'] === 'Anulada') {
        throw new RuntimeException('No se puede devolver productos de una compra anulada.');
    }
    $st = $pdo->prepare('SELECT SUM(venta_detalle_cantidad) AS cant, MAX(venta_detalle_precio_venta) AS precio FROM venta_detalle WHERE venta_codigo = ? AND producto_id = ?');
    $st->execute([$v['venta_codigo'], $pid]);
    $l = $st->fetch();
    $vendida = (int) ($l['cant'] ?? 0);
    if ($vendida < 1) {
        throw new RuntimeException('El producto no pertenece a esta compra.');
    }
    $st = $pdo->prepare("SELECT COALESCE(SUM(devolucion_cantidad), 0) FROM devolucion WHERE venta_id = ? AND producto_id = ? AND devolucion_tipo = 'Devolución de venta'");
    $st->execute([$id, $pid]);
    $yaDevuelta = (int) $st->fetchColumn();
    if ($cant > $vendida - $yaDevuelta) {
        throw new RuntimeException('Solo puede devolver ' . ($vendida - $yaDevuelta) . ' unidad(es) de este producto.');
    }

    // Dinero que se devuelve al cliente (igual que en el panel)
    $precioCents = (int) round((float) $l['precio'] * 100 * (100 - (int) $v['venta_descuento']) / 100);
    $totalCents  = $cant * $precioCents;
    $pagadoNeto  = (int) round(((float) $v['venta_pagado'] - (float) $v['venta_cambio']) * 100);
    $st = $pdo->prepare('SELECT COALESCE(SUM(devolucion_reembolso), 0) FROM devolucion WHERE venta_id = ?');
    $st->execute([$id]);
    $yaReembolsado = (int) round((float) $st->fetchColumn() * 100);
    $reembolso = max(0, min($totalCents, $pagadoNeto - $yaReembolsado));

    $cajaId = null;
    if ($reembolso > 0) {
        $st = $pdo->prepare('SELECT * FROM caja WHERE caja_id = ? FOR UPDATE');
        $st->execute([(int) $v['caja_id']]);
        $caja = $st->fetch();
        if (!$caja || $caja['caja_estado'] !== 'Habilitada' || (int) round((float) $caja['caja_efectivo'] * 100) < $reembolso) {
            throw new RuntimeException('No se pudo procesar el reembolso en este momento. Comuníquese con la tienda.');
        }
        $pdo->prepare('UPDATE caja SET caja_efectivo = caja_efectivo - ? WHERE caja_id = ?')->execute([$reembolso / 100, (int) $caja['caja_id']]);
        $cajaId = (int) $caja['caja_id'];
    }
    $pdo->prepare('UPDATE producto SET producto_stock_total = producto_stock_total + ? WHERE producto_id = ?')->execute([$cant, $pid]);
    $pdo->prepare(
        'INSERT INTO devolucion (devolucion_fecha, devolucion_hora, devolucion_tipo, producto_id, devolucion_cantidad, devolucion_precio,
                                 devolucion_total, devolucion_reembolso, devolucion_motivo, venta_id, compra_id, usuario_id, caja_id)
         VALUES (?,?,?,?,?,?,?,?,?,?,NULL,?,?)'
    )->execute([date('Y-m-d'), date('h:i a'), 'Devolución de venta', $pid, $cant, $precioCents / 100, $totalCents / 100, $reembolso / 100, $motivo, $id, $_SESSION['usuario_id'], $cajaId]);
    $pdo->commit();
    flash('ok', 'Devolución registrada. Se le reembolsan ' . soles($reembolso / 100) . '.');
    ir('tienda_devoluciones.php');
} catch (RuntimeException $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    flash('error', $ex->getMessage());
    ir($volver);
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    flash('error', 'No se pudo registrar la devolución. Intente de nuevo.');
    ir($volver);
}
