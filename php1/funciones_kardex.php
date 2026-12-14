<?php
// Kardex: entradas y salidas de productos calculadas con las compras, ventas y devoluciones ya registradas.
// Entrada = compra o devolución de venta. Salida = venta (no anulada) o devolución de compra.

// Subconsulta con todos los movimientos de inventario: producto_id, fecha, mov (E/S), cant, imp, origen, ref
const KARDEX_MOV = "
    SELECT d.producto_id, c.compra_fecha AS fecha, 'E' AS mov, d.compra_detalle_cantidad AS cant,
           d.compra_detalle_subtotal AS imp, 'Compra' AS origen, c.compra_id AS ref
    FROM compra_detalle d INNER JOIN compra c ON c.compra_id = d.compra_id
    UNION ALL
    SELECT v2.producto_id, v2.devolucion_fecha, 'E', v2.devolucion_cantidad, v2.devolucion_total, 'Devolución de venta', v2.venta_id
    FROM devolucion v2 WHERE v2.devolucion_tipo = 'Devolución de venta'
    UNION ALL
    SELECT d.producto_id, v.venta_fecha, 'S', d.venta_detalle_cantidad, d.venta_detalle_total, 'Venta', v.venta_id
    FROM venta_detalle d INNER JOIN venta v ON v.venta_codigo = d.venta_codigo
    WHERE v.venta_estado <> 'Anulada'
    UNION ALL
    SELECT c2.producto_id, c2.devolucion_fecha, 'S', c2.devolucion_cantidad, c2.devolucion_total, 'Devolución de compra', c2.compra_id
    FROM devolucion c2 WHERE c2.devolucion_tipo = 'Devolución de compra'
";

// "noviembre de 2026"
function mes_anio(int $mes, int $anio): string
{
    return (MESES[$mes] ?? '') . ' de ' . $anio;
}

// Primer y último día del mes
function rango_mes(int $mes, int $anio): array
{
    $ini = sprintf('%04d-%02d-01', $anio, $mes);
    return [$ini, date('Y-m-t', strtotime($ini))];
}

// Kardex general de un mes: una fila por producto que tuvo movimientos ese mes.
function kardex_mes(PDO $pdo, int $mes, int $anio): array
{
    [$ini, $fin] = rango_mes($mes, $anio);

    $st = $pdo->prepare(
        "SELECT p.producto_id, p.producto_nombre, p.producto_stock_total, p.producto_precio_compra,
                SUM(CASE WHEN m.mov = 'E' THEN m.cant ELSE 0 END) AS ue,
                SUM(CASE WHEN m.mov = 'E' THEN m.imp ELSE 0 END)  AS ie,
                SUM(CASE WHEN m.mov = 'S' THEN m.cant ELSE 0 END) AS us,
                SUM(CASE WHEN m.mov = 'S' THEN m.imp ELSE 0 END)  AS isal
         FROM (" . KARDEX_MOV . ") m
         INNER JOIN producto p ON p.producto_id = m.producto_id
         WHERE m.fecha BETWEEN ? AND ?
         GROUP BY p.producto_id, p.producto_nombre, p.producto_stock_total, p.producto_precio_compra
         ORDER BY p.producto_nombre"
    );
    $st->execute([$ini, $fin]);
    $filas = $st->fetchAll();

    // Movimiento neto de los meses posteriores, para saber cuánto había al cierre de este mes
    $st = $pdo->prepare(
        "SELECT m.producto_id,
                SUM(CASE WHEN m.mov = 'E' THEN m.cant ELSE -m.cant END) AS neto
         FROM (" . KARDEX_MOV . ") m
         WHERE m.fecha > ?
         GROUP BY m.producto_id"
    );
    $st->execute([$fin]);
    $despues = array_column($st->fetchAll(), 'neto', 'producto_id');

    foreach ($filas as &$f) {
        $f['mes'] = $mes;
        $f['anio'] = $anio;
        $f['ac'] = (int) $f['producto_stock_total'] - (int) ($despues[$f['producto_id']] ?? 0);
        $f['ini'] = $f['ac'] - (int) $f['ue'] + (int) $f['us'];
        $f['cue'] = (float) $f['ue'] > 0 ? (float) $f['ie'] / (float) $f['ue'] : 0;
        $f['cus'] = (float) $f['us'] > 0 ? (float) $f['isal'] / (float) $f['us'] : 0;
        $f['costo_inv'] = $f['ac'] * (float) $f['producto_precio_compra'];
    }
    unset($f);
    return $filas;
}

// Kardex de un producto: una fila por cada mes con movimientos (del más reciente al más antiguo).
function kardex_producto(PDO $pdo, array $prod): array
{
    $st = $pdo->prepare(
        "SELECT YEAR(m.fecha) AS anio, MONTH(m.fecha) AS mes,
                SUM(CASE WHEN m.mov = 'E' THEN m.cant ELSE 0 END) AS ue,
                SUM(CASE WHEN m.mov = 'E' THEN m.imp ELSE 0 END)  AS ie,
                SUM(CASE WHEN m.mov = 'S' THEN m.cant ELSE 0 END) AS us,
                SUM(CASE WHEN m.mov = 'S' THEN m.imp ELSE 0 END)  AS isal
         FROM (" . KARDEX_MOV . ") m
         WHERE m.producto_id = ?
         GROUP BY YEAR(m.fecha), MONTH(m.fecha)
         ORDER BY anio DESC, mes DESC"
    );
    $st->execute([(int) $prod['producto_id']]);
    $filas = $st->fetchAll();

    $acumulado = (int) $prod['producto_stock_total'];   // inventario al cierre del mes que se va recorriendo
    foreach ($filas as &$f) {
        $f['producto_id'] = $prod['producto_id'];
        $f['producto_nombre'] = $prod['producto_nombre'];
        $f['ac'] = $acumulado;
        $f['ini'] = $acumulado - (int) $f['ue'] + (int) $f['us'];
        $f['cue'] = (float) $f['ue'] > 0 ? (float) $f['ie'] / (float) $f['ue'] : 0;
        $f['cus'] = (float) $f['us'] > 0 ? (float) $f['isal'] / (float) $f['us'] : 0;
        $f['costo_inv'] = $f['ac'] * (float) $prod['producto_precio_compra'];
        $acumulado = $f['ini'];
    }
    unset($f);
    return $filas;
}

// Tabla del kardex (la usan kardex_general, kardex_buscar y kardex_producto)
function kardex_tabla(array $filas): void
{
    ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura tabla-azul">
            <thead>
                <tr>
                    <th>#</th><th>Fecha</th><th class="izq">Producto</th><th>U. entrada</th><th>C.U. entrada</th>
                    <th>U. salida</th><th>C.U. salida</th><th>Inventario ini.</th><th>Inventario ac.</th><th>C. inventario</th><th>Det.</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="11" style="padding:24px;color:#78909c;">No hay movimientos de productos para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $i => $f): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e(mes_anio((int) $f['mes'], (int) $f['anio'])) ?></td>
                    <td class="izq"><?= e($f['producto_nombre']) ?></td>
                    <td><?= (int) $f['ue'] ?></td>
                    <td><?= soles($f['cue']) ?></td>
                    <td><?= (int) $f['us'] ?></td>
                    <td><?= soles($f['cus']) ?></td>
                    <td><?= (int) $f['ini'] ?></td>
                    <td><?= (int) $f['ac'] ?></td>
                    <td><?= soles($f['costo_inv']) ?></td>
                    <td><a class="btn btn-celeste btn-chico" href="kardex_detalle.php?id=<?= (int) $f['producto_id'] ?>&amp;mes=<?= (int) $f['mes'] ?>&amp;anio=<?= (int) $f['anio'] ?>">Ver</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
