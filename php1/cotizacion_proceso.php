<?php
// Lógica de "Nueva cotización" y "Cotización por mayoreo". Espera: $mayoreo (bool)
$esAdmin  = ($_SESSION['cargo'] ?? '') === 'Administrador';
$clientes = lista_clientes($pdo);
$caja     = caja_actual($pdo);
$d = ['cliente_id' => '1', 'descuento' => '0'];
$itemsIniciales = [];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $d['cliente_id'] = trim($_POST['cliente_id'] ?? '');
    $d['descuento']  = trim($_POST['descuento'] ?? '0');
    $itemsJson = is_string($_POST['items'] ?? null) ? $_POST['items'] : '[]';
    $itemsIniciales = json_decode($itemsJson, true);
    if (!is_array($itemsIniciales)) {
        $itemsIniciales = [];
    }

    if (!$caja) {
        $errores[] = 'Su usuario no tiene una caja asignada.';
    }
    $st = $pdo->prepare('SELECT COUNT(*) FROM cliente WHERE cliente_id = ?');
    $st->execute([(int) $d['cliente_id']]);
    if (!ctype_digit($d['cliente_id']) || $st->fetchColumn() == 0) {
        $errores[] = 'Seleccione un cliente.';
    }
    if (!ctype_digit($d['descuento']) || (int) $d['descuento'] > 100) {
        $errores[] = 'El descuento debe ser un número entero entre 0 y 100.';
    }

    // Una cotización no mueve el stock, por eso no se revisa ni se bloquea
    [$lineas, $errs] = leer_items_pos($pdo, $itemsJson, $mayoreo, $esAdmin, false, false);
    $errores = array_merge($errores, $errs);

    if (!$errores) {
        $base = 0;
        foreach ($lineas as $l) {
            $base += $l['cantidad'] * $l['cents'];
        }
        $t = totales_pos($base, (int) $d['descuento']);
        if ($t['total'] <= 0) {
            $errores[] = 'El total de la cotización debe ser mayor a 0.';
        }
    }

    if (!$errores) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare(
                'INSERT INTO cotizacion (cotizacion_codigo, cotizacion_fecha, cotizacion_hora, cotizacion_precio, cotizacion_descuento,
                    cotizacion_descuento_monto, cotizacion_subtotal, cotizacion_igv, cotizacion_total, usuario_id, cliente_id, caja_id)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                'T' . bin2hex(random_bytes(8)), date('Y-m-d'), date('h:i a'), $mayoreo ? 'Mayoreo' : 'Regular', (int) $d['descuento'],
                $t['descuento'] / 100, $t['subtotal'] / 100, $t['igv'] / 100, $t['total'] / 100,
                $_SESSION['usuario_id'], (int) $d['cliente_id'], (int) $caja['caja_id'],
            ]);
            $cotId = (int) $pdo->lastInsertId();
            $pdo->prepare('UPDATE cotizacion SET cotizacion_codigo = ? WHERE cotizacion_id = ?')
                ->execute([codigo_aleatorio() . '-' . $cotId, $cotId]);

            $ins = $pdo->prepare(
                'INSERT INTO cotizacion_detalle (cotizacion_id, producto_id, cotizacion_detalle_cantidad, cotizacion_detalle_precio,
                    cotizacion_detalle_total, cotizacion_detalle_codigo, cotizacion_detalle_descripcion)
                 VALUES (?,?,?,?,?,?,?)'
            );
            foreach ($lineas as $l) {
                $ins->execute([$cotId, $l['id'], $l['cantidad'], $l['cents'] / 100, ($l['cantidad'] * $l['cents']) / 100, $l['codigo'], $l['nombre']]);
            }
            $pdo->commit();
            flash('ok', 'Cotización registrada correctamente.');
            ir('cotizacion_detalle.php?id=' . $cotId);
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = 'No se pudo registrar la cotización. Intente de nuevo.';
        }
    }
}
