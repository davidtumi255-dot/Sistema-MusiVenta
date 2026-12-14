<?php
// Lógica de "Nueva venta" y "Nueva venta (Mayoreo)". Espera: $mayoreo (bool)
$esAdmin  = ($_SESSION['cargo'] ?? '') === 'Administrador';
$clientes = lista_clientes($pdo);
$caja     = caja_actual($pdo);
$d = ['cliente_id' => '1', 'tipo' => 'Contado', 'descuento' => '0', 'pagado' => '', 'comentario' => ''];
$itemsIniciales = [];
$errores = [];

// Venta a partir de una cotización: carga sus productos con los precios y el stock de hoy
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['cotizacion'])) {
    $st = $pdo->prepare('SELECT * FROM cotizacion WHERE cotizacion_id = ?');
    $st->execute([(int) $_GET['cotizacion']]);
    $cot = $st->fetch();
    if (!$cot) {
        flash('error', 'La cotización no existe.');
        ir('cotizacion_lista.php');
    }
    if (($cot['cotizacion_precio'] === 'Mayoreo') !== $mayoreo) {
        ir(($cot['cotizacion_precio'] === 'Mayoreo' ? 'venta_mayoreo.php' : 'venta_nueva.php') . '?cotizacion=' . (int) $cot['cotizacion_id']);
    }
    $d['cliente_id'] = (string) $cot['cliente_id'];
    $d['descuento']  = (string) $cot['cotizacion_descuento'];
    $st = $pdo->prepare(
        'SELECT p.*, c.cotizacion_detalle_cantidad AS cant
         FROM cotizacion_detalle c INNER JOIN producto p ON p.producto_id = c.producto_id
         WHERE c.cotizacion_id = ? ORDER BY c.cotizacion_detalle_id'
    );
    $st->execute([$cot['cotizacion_id']]);
    $omitidos = 0;
    foreach ($st->fetchAll() as $p) {
        if ($p['producto_estado'] !== 'Habilitado' || (int) $p['producto_stock_total'] < 1) {
            $omitidos++;
            continue;
        }
        $itemsIniciales[] = [
            'id' => (int) $p['producto_id'], 'codigo' => $p['producto_codigo'], 'nombre' => $p['producto_nombre'],
            'cantidad' => min((int) $p['cant'], (int) $p['producto_stock_total']),
            'precio' => precio_unitario_cents($p, $mayoreo) / 100, 'stock' => (int) $p['producto_stock_total'],
        ];
    }
    if ($omitidos > 0) {
        flash('error', "$omitidos producto(s) de la cotización no se cargaron porque están deshabilitados o sin stock.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $d['cliente_id']  = trim($_POST['cliente_id'] ?? '');
    $d['tipo']        = $_POST['tipo'] ?? '';
    $d['descuento']   = trim($_POST['descuento'] ?? '0');
    $d['pagado']      = str_replace(',', '.', trim($_POST['pagado'] ?? ''));
    $d['comentario']  = trim($_POST['comentario'] ?? '');
    $itemsJson = is_string($_POST['items'] ?? null) ? $_POST['items'] : '[]';
    $itemsIniciales = json_decode($itemsJson, true);
    if (!is_array($itemsIniciales)) {
        $itemsIniciales = [];
    }

    if (!$caja) {
        $errores[] = 'Su usuario no tiene una caja asignada.';
    } elseif ($caja['caja_estado'] !== 'Habilitada') {
        $errores[] = 'Su caja está deshabilitada. Pida a un administrador que la habilite.';
    }
    $st = $pdo->prepare('SELECT COUNT(*) FROM cliente WHERE cliente_id = ?');
    $st->execute([(int) $d['cliente_id']]);
    if (!ctype_digit($d['cliente_id']) || $st->fetchColumn() == 0) {
        $errores[] = 'Seleccione un cliente.';
    }
    if (!in_array($d['tipo'], ['Contado', 'Crédito'], true)) {
        $errores[] = 'Seleccione el tipo de venta.';
    } elseif ($d['tipo'] === 'Crédito' && $d['cliente_id'] === '1') {
        $errores[] = 'Las ventas al crédito necesitan un cliente registrado (no «Público General»).';
    }
    if (!ctype_digit($d['descuento']) || (int) $d['descuento'] > 100) {
        $errores[] = 'El descuento debe ser un número entero entre 0 y 100.';
    }
    $pagadoCents = 0;
    if ($d['pagado'] !== '') {
        if (!is_numeric($d['pagado']) || (float) $d['pagado'] < 0 || (float) $d['pagado'] > 999999999) {
            $errores[] = 'El total pagado por el cliente no es válido.';
        } else {
            $pagadoCents = (int) round((float) $d['pagado'] * 100);
        }
    }
    if (mb_strlen($d['comentario']) > 200) {
        $errores[] = 'Los comentarios son demasiado largos (máximo 200 caracteres).';
    }

    if (!$errores) {
        try {
            $pdo->beginTransaction();
            [$lineas, $errs] = leer_items_pos($pdo, $itemsJson, $mayoreo, $esAdmin, true, true);
            $errores = $errs;
            if (!$errores) {
                $base = 0;
                foreach ($lineas as $l) {
                    $base += $l['cantidad'] * $l['cents'];
                }
                $t = totales_pos($base, (int) $d['descuento']);
                if ($t['total'] <= 0) {
                    $errores[] = 'El total de la venta debe ser mayor a 0.';
                } elseif ($d['tipo'] === 'Contado' && $pagadoCents < $t['total']) {
                    $errores[] = 'El total pagado por el cliente es menor al total de la venta.';
                } elseif ($d['tipo'] === 'Crédito' && $pagadoCents > $t['total']) {
                    $errores[] = 'El pago inicial no puede ser mayor al total de la venta.';
                }
            }
            if ($errores) {
                $pdo->rollBack();
            } else {
                $contado = $d['tipo'] === 'Contado';
                $cambio  = $contado ? $pagadoCents - $t['total'] : 0;
                $estado  = $pagadoCents >= $t['total'] ? 'Pagada' : 'Pendiente';
                $neto    = $contado ? $t['total'] : $pagadoCents;   // lo que realmente entra a la caja

                $pdo->prepare(
                    'INSERT INTO venta (venta_codigo, venta_fecha, venta_hora, venta_total, venta_pagado, venta_cambio,
                        usuario_id, cliente_id, caja_id, venta_tipo, venta_precio, venta_estado, venta_descuento,
                        venta_descuento_monto, venta_subtotal, venta_igv, venta_comentario)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
                )->execute([
                    'T' . bin2hex(random_bytes(8)), date('Y-m-d'), date('h:i a'), $t['total'] / 100, $pagadoCents / 100, $cambio / 100,
                    $_SESSION['usuario_id'], (int) $d['cliente_id'], (int) $caja['caja_id'], $d['tipo'],
                    $mayoreo ? 'Mayoreo' : 'Regular', $estado, (int) $d['descuento'], $t['descuento'] / 100,
                    $t['subtotal'] / 100, $t['igv'] / 100, $d['comentario'],
                ]);
                $ventaId = (int) $pdo->lastInsertId();
                $codigo = codigo_aleatorio() . '-' . $ventaId;
                $pdo->prepare('UPDATE venta SET venta_codigo = ? WHERE venta_id = ?')->execute([$codigo, $ventaId]);

                $insDet = $pdo->prepare(
                    'INSERT INTO venta_detalle (venta_detalle_cantidad, venta_detalle_precio_compra, venta_detalle_precio_venta,
                        venta_detalle_total, venta_detalle_descripcion, venta_codigo, producto_id)
                     VALUES (?,?,?,?,?,?,?)'
                );
                $bajaStock = $pdo->prepare('UPDATE producto SET producto_stock_total = producto_stock_total - ? WHERE producto_id = ? AND producto_stock_total >= ?');
                foreach ($lineas as $l) {
                    $insDet->execute([$l['cantidad'], $l['compra_cents'] / 100, $l['cents'] / 100, ($l['cantidad'] * $l['cents']) / 100, $l['nombre'], $codigo, $l['id']]);
                    $bajaStock->execute([$l['cantidad'], $l['id'], $l['cantidad']]);
                    if ($bajaStock->rowCount() !== 1) {
                        throw new RuntimeException('Stock insuficiente');
                    }
                }
                $pdo->prepare('UPDATE caja SET caja_efectivo = caja_efectivo + ? WHERE caja_id = ?')->execute([$neto / 100, (int) $caja['caja_id']]);
                $pdo->commit();
                flash('ok', 'Venta registrada correctamente.');
                ir('venta_detalle.php?id=' . $ventaId);
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = 'No se pudo registrar la venta. Revise el stock e intente de nuevo.';
        }
    }
}
