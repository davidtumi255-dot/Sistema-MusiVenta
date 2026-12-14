<?php
// Registra una devolución de venta o de compra (la envían venta_detalle.php y compra_detalle.php)
require __DIR__ . '/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('devolucion_lista.php');
}
csrf_validar();

$tipo   = $_POST['tipo'] ?? '';
$id     = (int) ($_POST['id'] ?? 0);
$pid    = (int) ($_POST['producto_id'] ?? 0);
$cantTx = trim($_POST['cantidad'] ?? '');
$motivo = trim($_POST['motivo'] ?? '');
$volver = $tipo === 'compra' ? 'compra_detalle.php?id=' . $id : 'venta_detalle.php?id=' . $id;
$esAdmin = ($_SESSION['cargo'] ?? '') === 'Administrador';

if (!in_array($tipo, ['venta', 'compra'], true)) {
    ir('devolucion_lista.php');
}
if ($tipo === 'compra' && !$esAdmin) {
    flash('error', 'Solo un administrador puede registrar devoluciones de compras.');
    ir($volver);
}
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
    $hoy  = date('Y-m-d');
    $hora = date('h:i a');

    if ($tipo === 'venta') {
        $st = $pdo->prepare('SELECT * FROM venta WHERE venta_id = ? FOR UPDATE');
        $st->execute([$id]);
        $v = $st->fetch();
        if (!$v) {
            throw new RuntimeException('La venta no existe.');
        }
        if ($v['venta_estado'] === 'Anulada') {
            throw new RuntimeException('No se puede devolver productos de una venta anulada.');
        }
        $st = $pdo->prepare('SELECT SUM(venta_detalle_cantidad) AS cant, MAX(venta_detalle_precio_venta) AS precio FROM venta_detalle WHERE venta_codigo = ? AND producto_id = ?');
        $st->execute([$v['venta_codigo'], $pid]);
        $l = $st->fetch();
        $vendida = (int) ($l['cant'] ?? 0);
        if ($vendida < 1) {
            throw new RuntimeException('El producto no pertenece a esta venta.');
        }
        $st = $pdo->prepare("SELECT COALESCE(SUM(devolucion_cantidad), 0) FROM devolucion WHERE venta_id = ? AND producto_id = ? AND devolucion_tipo = 'Devolución de venta'");
        $st->execute([$id, $pid]);
        $yaDevuelta = (int) $st->fetchColumn();
        if ($cant > $vendida - $yaDevuelta) {
            throw new RuntimeException('Solo se pueden devolver ' . ($vendida - $yaDevuelta) . ' unidad(es) de este producto.');
        }

        // Precio realmente cobrado (con el descuento de la venta) y dinero que se devuelve al cliente
        $precioCents = (int) round((float) $l['precio'] * 100 * (100 - (int) $v['venta_descuento']) / 100);
        $totalCents  = $cant * $precioCents;
        $pagadoNeto  = (int) round(((float) $v['venta_pagado'] - (float) $v['venta_cambio']) * 100);
        $st = $pdo->prepare('SELECT COALESCE(SUM(devolucion_reembolso), 0) FROM devolucion WHERE venta_id = ?');
        $st->execute([$id]);
        $yaReembolsado = (int) round((float) $st->fetchColumn() * 100);
        $reembolso = max(0, min($totalCents, $pagadoNeto - $yaReembolsado));

        $cajaId = null;
        if ($reembolso > 0) {
            $st = $pdo->prepare("SELECT * FROM caja WHERE caja_id = ? AND caja_estado = 'Habilitada' FOR UPDATE");
            $st->execute([(int) ($_SESSION['caja_id'] ?? 0)]);
            $caja = $st->fetch();
            if (!$caja) {
                throw new RuntimeException('Su caja no está disponible para devolver el dinero.');
            }
            if ((int) round((float) $caja['caja_efectivo'] * 100) < $reembolso) {
                throw new RuntimeException('Su caja no tiene efectivo suficiente (' . soles($caja['caja_efectivo']) . ') para devolver ' . soles($reembolso / 100) . ' al cliente.');
            }
            $pdo->prepare('UPDATE caja SET caja_efectivo = caja_efectivo - ? WHERE caja_id = ?')->execute([$reembolso / 100, (int) $caja['caja_id']]);
            $cajaId = (int) $caja['caja_id'];
        }
        $pdo->prepare('UPDATE producto SET producto_stock_total = producto_stock_total + ? WHERE producto_id = ?')->execute([$cant, $pid]);
        $pdo->prepare(
            'INSERT INTO devolucion (devolucion_fecha, devolucion_hora, devolucion_tipo, producto_id, devolucion_cantidad, devolucion_precio,
                                     devolucion_total, devolucion_reembolso, devolucion_motivo, venta_id, compra_id, usuario_id, caja_id)
             VALUES (?,?,?,?,?,?,?,?,?,?,NULL,?,?)'
        )->execute([$hoy, $hora, 'Devolución de venta', $pid, $cant, $precioCents / 100, $totalCents / 100, $reembolso / 100, $motivo, $id, $_SESSION['usuario_id'], $cajaId]);
        $mensaje = 'Devolución de venta registrada. El producto volvió al stock'
                 . ($reembolso > 0 ? ' y ' . soles($reembolso / 100) . ' salieron de su caja.' : '.');
    } else {
        $st = $pdo->prepare('SELECT compra_id FROM compra WHERE compra_id = ? FOR UPDATE');
        $st->execute([$id]);
        if (!$st->fetch()) {
            throw new RuntimeException('La compra no existe.');
        }
        $st = $pdo->prepare('SELECT SUM(compra_detalle_cantidad) AS cant, MAX(compra_detalle_precio) AS precio FROM compra_detalle WHERE compra_id = ? AND producto_id = ?');
        $st->execute([$id, $pid]);
        $l = $st->fetch();
        $comprada = (int) ($l['cant'] ?? 0);
        if ($comprada < 1) {
            throw new RuntimeException('El producto no pertenece a esta compra.');
        }
        $st = $pdo->prepare("SELECT COALESCE(SUM(devolucion_cantidad), 0) FROM devolucion WHERE compra_id = ? AND producto_id = ? AND devolucion_tipo = 'Devolución de compra'");
        $st->execute([$id, $pid]);
        $yaDevuelta = (int) $st->fetchColumn();
        if ($cant > $comprada - $yaDevuelta) {
            throw new RuntimeException('Solo se pueden devolver ' . ($comprada - $yaDevuelta) . ' unidad(es) de este producto.');
        }
        $st = $pdo->prepare('SELECT producto_stock_total FROM producto WHERE producto_id = ? FOR UPDATE');
        $st->execute([$pid]);
        $stock = (int) $st->fetchColumn();
        if ($cant > $stock) {
            throw new RuntimeException('No hay stock suficiente para devolver al proveedor (stock actual: ' . $stock . ').');
        }
        $precioCents = (int) round((float) $l['precio'] * 100);
        $pdo->prepare('UPDATE producto SET producto_stock_total = producto_stock_total - ? WHERE producto_id = ?')->execute([$cant, $pid]);
        $pdo->prepare(
            'INSERT INTO devolucion (devolucion_fecha, devolucion_hora, devolucion_tipo, producto_id, devolucion_cantidad, devolucion_precio,
                                     devolucion_total, devolucion_reembolso, devolucion_motivo, venta_id, compra_id, usuario_id, caja_id)
             VALUES (?,?,?,?,?,?,?,0,?,NULL,?,?,NULL)'
        )->execute([$hoy, $hora, 'Devolución de compra', $pid, $cant, $precioCents / 100, ($cant * $precioCents) / 100, $motivo, $id, $_SESSION['usuario_id']]);
        $mensaje = 'Devolución de compra registrada. El producto salió del stock.';
    }
    $pdo->commit();
    flash('ok', $mensaje);
    ir('devolucion_lista.php');
} catch (RuntimeException $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    flash('error', $ex->getMessage());
    ir($volver);
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    flash('error', 'No se pudo registrar la devolución. Intente de nuevo.');
    ir($volver);
}
