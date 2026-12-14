<?php
// Carrito y compra del cliente
require __DIR__ . '/tienda_inicio.php';

if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'agregar') {
        $pid  = (int) ($_POST['id'] ?? 0);
        $cant = (int) ($_POST['cantidad'] ?? 1);
        // «Comprar» agrega el producto y lleva directo al carrito para confirmar
        $volver = isset($_POST['comprar']) ? 'tienda_carrito.php' : volver_tienda($_POST['volver'] ?? 'tienda.php');
        $st = $pdo->prepare("SELECT producto_nombre, producto_stock_total FROM producto WHERE producto_id = ? AND producto_estado = 'Habilitado'");
        $st->execute([$pid]);
        $p = $st->fetch();
        if (!$p || (int) $p['producto_stock_total'] < 1) {
            flash('error', 'Ese producto no está disponible.');
            ir($volver);
        }
        if ($cant < 1 || $cant > 999) {
            flash('error', 'La cantidad debe ser un número entero mayor a 0.');
            ir($volver);
        }
        $stock = (int) $p['producto_stock_total'];
        $nueva = ($_SESSION['carrito'][$pid] ?? 0) + $cant;
        if ($nueva > $stock) {
            $nueva = $stock;
            flash('error', 'Solo hay ' . $stock . ' unidad(es) de «' . $p['producto_nombre'] . '»; se ajustó la cantidad del carrito.');
        } else {
            flash('ok', '«' . $p['producto_nombre'] . '» se agregó al carrito.');
        }
        $_SESSION['carrito'][$pid] = $nueva;
        ir($volver);
    }

    if ($accion === 'quitar') {
        unset($_SESSION['carrito'][(int) ($_POST['id'] ?? 0)]);
        ir('tienda_carrito.php');
    }

    if ($accion === 'actualizar') {
        $cantidades = is_array($_POST['cantidades'] ?? null) ? $_POST['cantidades'] : [];
        foreach ($cantidades as $pid => $cant) {
            $pid = (int) $pid;
            if (!isset($_SESSION['carrito'][$pid])) {
                continue;
            }
            if (!ctype_digit((string) $cant) || (int) $cant > 999) {
                flash('error', 'Hay cantidades que no son válidas.');
                ir('tienda_carrito.php');
            }
            if ((int) $cant === 0) {
                unset($_SESSION['carrito'][$pid]);
            } else {
                $_SESSION['carrito'][$pid] = (int) $cant;
            }
        }
        flash('ok', 'Carrito actualizado.');
        ir('tienda_carrito.php');
    }

    if ($accion === 'comprar') {
        $items = [];
        foreach ($_SESSION['carrito'] as $pid => $cant) {
            $items[] = ['id' => (int) $pid, 'cantidad' => (int) $cant];
        }
        try {
            $pdo->beginTransaction();
            $clienteId = cliente_id_sesion($pdo);
            $caja = caja_online($pdo);
            if ($caja['caja_estado'] !== 'Habilitada') {
                throw new RuntimeException('Las compras en línea no están disponibles por ahora.');
            }
            // Mismas reglas que en el panel: producto habilitado y stock suficiente (bloquea las filas)
            [$lineas, $errs] = leer_items_pos($pdo, json_encode($items), false, false, true, true);
            if ($errs) {
                throw new RuntimeException($errs[0]);
            }
            $base = 0;
            foreach ($lineas as $l) {
                $base += $l['cantidad'] * $l['cents'];
            }
            $t = totales_pos($base, 0);
            if ($t['total'] <= 0) {
                throw new RuntimeException('El total de la compra debe ser mayor a 0.');
            }
            // Pago: el cliente indica cuánto paga; debe cubrir el total y el resto se devuelve como cambio
            $pagadoTxt = str_replace(',', '.', trim((string) ($_POST['pagado'] ?? '')));
            if ($pagadoTxt === '' || !is_numeric($pagadoTxt)) {
                throw new RuntimeException('Indique el total pagado.');
            }
            $pagadoCents = (int) round(((float) $pagadoTxt) * 100);
            if ($pagadoCents < $t['total']) {
                throw new RuntimeException('El monto pagado no cubre el total de ' . soles($t['total'] / 100) . '.');
            }
            if ($pagadoCents > 100000000) {
                throw new RuntimeException('El monto pagado no es válido.');
            }
            $cambioCents = $pagadoCents - $t['total'];
            $extra = mb_substr(trim((string) ($_POST['comentario'] ?? '')), 0, 150);
            $comentario = 'Compra en línea' . ($extra !== '' ? ' — ' . $extra : '');

            $pdo->prepare(
                'INSERT INTO venta (venta_codigo, venta_fecha, venta_hora, venta_total, venta_pagado, venta_cambio,
                    usuario_id, cliente_id, caja_id, venta_tipo, venta_precio, venta_estado, venta_descuento,
                    venta_descuento_monto, venta_subtotal, venta_igv, venta_comentario)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                'T' . bin2hex(random_bytes(8)), date('Y-m-d'), date('h:i a'), $t['total'] / 100, $pagadoCents / 100, $cambioCents / 100,
                $_SESSION['usuario_id'], $clienteId, (int) $caja['caja_id'], 'Contado',
                'Regular', 'Pagada', 0, 0, $t['subtotal'] / 100, $t['igv'] / 100, $comentario,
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
                    throw new RuntimeException('Stock insuficiente de «' . $l['nombre'] . '».');
                }
            }
            $pdo->prepare('UPDATE caja SET caja_efectivo = caja_efectivo + ? WHERE caja_id = ?')->execute([$t['total'] / 100, (int) $caja['caja_id']]);
            $pdo->commit();
            $_SESSION['carrito'] = [];
            flash('ok', 'Pago confirmado. Gracias por su compra; abajo puede ver su ticket de pago.');
            ir('tienda_compras.php?id=' . $ventaId);
        } catch (RuntimeException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', $ex->getMessage());
            ir('tienda_pago.php');
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            flash('error', 'No se pudo realizar la compra. Revise el stock e intente de nuevo.');
            ir('tienda_carrito.php');
        }
    }
    ir('tienda_carrito.php');
}

$titulo = 'Carrito';
$activo = 'carrito';
require __DIR__ . '/tienda_cabecera.php';
[$lineas, $total] = carrito_detalle($pdo);
?>
<h1>Mi carrito</h1>

<?php if (!$lineas): ?>
    <p class="tienda-vacio">Su carrito está vacío. <a href="tienda.php">Ver productos</a></p>
<?php else: ?>
<form method="post" action="tienda_carrito.php">
    <?= csrf_campo() ?>
    <input type="hidden" name="accion" value="actualizar">
    <div class="tabla-caja">
    <table class="tabla tabla-oscura">
        <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($lineas as $l): $pid = (int) $l['p']['producto_id']; ?>
            <tr>
                <td><?= e($l['p']['producto_nombre']) ?></td>
                <td><?= e(soles($l['cents'] / 100)) ?></td>
                <td><input class="tienda-cant" type="number" name="cantidades[<?= $pid ?>]" value="<?= (int) $l['cantidad'] ?>" min="0" max="<?= (int) $l['p']['producto_stock_total'] ?>" aria-label="Cantidad"></td>
                <td><?= e(soles($l['subtotal'] / 100)) ?></td>
                <td><button type="submit" form="quitar-<?= $pid ?>" class="btn btn-rojo btn-chico">Quitar</button></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="3">Total</td><td colspan="2"><strong><?= e(soles($total / 100)) ?></strong></td></tr></tfoot>
    </table>
    </div>
    <p class="tienda-acciones"><button type="submit" class="btn btn-gris">Actualizar cantidades</button></p>
</form>

<?php foreach ($lineas as $l): $pid = (int) $l['p']['producto_id']; ?>
<form method="post" action="tienda_carrito.php" id="quitar-<?= $pid ?>">
    <?= csrf_campo() ?>
    <input type="hidden" name="accion" value="quitar">
    <input type="hidden" name="id" value="<?= $pid ?>">
</form>
<?php endforeach; ?>

<p class="tienda-acciones">
    <a class="btn btn-celeste" href="tienda_pago.php">Continuar al pago (<?= e(soles($total / 100)) ?>)</a>
</p>
<?php endif; ?>
<?php require __DIR__ . '/tienda_pie.php'; ?>
