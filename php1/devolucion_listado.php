<?php
// Lista y búsqueda de devoluciones (las usan devolucion_lista.php y devolucion_buscar.php)
// Espera: $modo = lista | buscar
$base  = $modo === 'lista' ? 'devolucion_lista.php' : 'devolucion_buscar.php';
$desde = trim($_GET['desde'] ?? '');
$hasta = trim($_GET['hasta'] ?? '');
$errorFecha = '';
$where = [];
$params = [];
$mostrar = true;
if ($modo === 'buscar') {
    $mostrar = $desde !== '' || $hasta !== '';
    if (($desde !== '' && !fecha_valida($desde)) || ($hasta !== '' && !fecha_valida($hasta))) {
        $errorFecha = 'Ingrese fechas válidas.';
    } elseif ($desde !== '' && $hasta !== '' && $desde > $hasta) {
        $errorFecha = 'La fecha inicial no puede ser mayor que la final.';
    }
    if ($errorFecha) { $mostrar = false; }
    if ($desde !== '') { $where[] = 'd.devolucion_fecha >= ?'; $params[] = $desde; }
    if ($hasta !== '') { $where[] = 'd.devolucion_fecha <= ?'; $params[] = $hasta; }
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;
$offset = 0;
if ($mostrar) {
    $st = $pdo->prepare("SELECT COUNT(*) FROM devolucion d $sqlWhere");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT d.*, p.producto_nombre, u.usuario_nombre, u.usuario_apellido
         FROM devolucion d
         INNER JOIN producto p ON p.producto_id = d.producto_id
         INNER JOIN usuario u ON u.usuario_id = d.usuario_id
         $sqlWhere
         ORDER BY d.devolucion_id DESC
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="devolucion_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <div class="form-grid">
                <div class="campo"><label for="desde">Fecha inicial (día/mes/año)</label><input type="date" id="desde" name="desde" value="<?= e($desde) ?>"></div>
                <div class="campo"><label for="hasta">Fecha final (día/mes/año)</label><input type="date" id="hasta" name="hasta" value="<?= e($hasta) ?>"></div>
            </div>
        </div>
        <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
    </form>
    <?php if ($errorFecha): ?><div class="aviso aviso-error" style="margin-top:16px;"><?= e($errorFecha) ?></div><?php endif; ?>
    <?php if ($mostrar): ?><p class="resultado-busqueda"><?= $total ?> devolución(es) encontrada(s).</p><?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura tabla-azul">
            <thead>
                <tr><th>#</th><th>Fecha</th><th>Tipo</th><th class="izq">Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th><th class="izq">Vendedor</th><th>Opciones</th></tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="9" style="padding:24px;color:#78909c;">No hay devoluciones para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $i => $d): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><?= e(fecha_hora_pe($d['devolucion_fecha'], $d['devolucion_hora'])) ?></td>
                    <td><?= e($d['devolucion_tipo']) ?></td>
                    <td class="izq"><?= e($d['producto_nombre']) ?></td>
                    <td><?= (int) $d['devolucion_cantidad'] ?></td>
                    <td><?= soles($d['devolucion_precio']) ?></td>
                    <td><?= soles($d['devolucion_total']) ?></td>
                    <td class="izq"><?= e($d['usuario_nombre'] . ' ' . $d['usuario_apellido']) ?></td>
                    <td class="opciones">
                        <?php if ($d['venta_id']): ?>
                            <a href="venta_detalle.php?id=<?= (int) $d['venta_id'] ?>" class="btn btn-celeste btn-chico">Ver venta</a>
                        <?php elseif ($d['compra_id']): ?>
                            <a href="compra_detalle.php?id=<?= (int) $d['compra_id'] ?>" class="btn btn-celeste btn-chico">Ver compra</a>
                        <?php endif; ?>
                        <?= boton_motivo($d['devolucion_motivo']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> devolución(es) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['desde' => $desde, 'hasta' => $hasta]) ?>
<?php endif; ?>
