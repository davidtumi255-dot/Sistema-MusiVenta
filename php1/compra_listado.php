<?php
// Compras realizadas y búsqueda por fechas (lo usan compra_lista.php y compra_buscar.php)
// Espera: $modo = 'lista' | 'buscar'
$desde = trim($_GET['desde'] ?? '');
$hasta = trim($_GET['hasta'] ?? '');
$base  = $modo === 'lista' ? 'compra_lista.php' : 'compra_buscar.php';
$errorFecha = '';
$buscando = $modo === 'buscar' && ($desde !== '' || $hasta !== '');

if ($buscando) {
    if (($desde !== '' && !fecha_valida($desde)) || ($hasta !== '' && !fecha_valida($hasta))) {
        $errorFecha = 'Ingrese fechas válidas.';
    } elseif ($desde !== '' && $hasta !== '' && $desde > $hasta) {
        $errorFecha = 'La fecha inicial no puede ser mayor que la final.';
    }
}
$mostrar = ($modo === 'lista') || ($buscando && $errorFecha === '');

$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;
if ($mostrar) {
    $where = [];
    $params = [];
    if ($desde !== '') { $where[] = 'c.compra_fecha >= ?'; $params[] = $desde; }
    if ($hasta !== '') { $where[] = 'c.compra_fecha <= ?'; $params[] = $hasta; }
    $sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $st = $pdo->prepare("SELECT COUNT(*) FROM compra c $sqlWhere");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT c.*, p.proveedor_nombre, u.usuario_nombre, u.usuario_apellido
         FROM compra c
         INNER JOIN proveedor p ON p.proveedor_id = c.proveedor_id
         INNER JOIN usuario u ON u.usuario_id = c.usuario_id
         $sqlWhere
         ORDER BY c.compra_fecha DESC, c.compra_id DESC
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="compra_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <div class="form-grid">
                <div class="campo">
                    <label for="desde">Fecha inicial (día/mes/año)</label>
                    <input type="date" id="desde" name="desde" value="<?= e($desde) ?>">
                </div>
                <div class="campo">
                    <label for="hasta">Fecha final (día/mes/año)</label>
                    <input type="date" id="hasta" name="hasta" value="<?= e($hasta) ?>">
                </div>
            </div>
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($errorFecha): ?>
        <div class="aviso aviso-error" style="margin-top:16px;"><?= e($errorFecha) ?></div>
    <?php elseif ($buscando): ?>
        <p class="resultado-busqueda"><?= $total ?> compra(s) encontrada(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura">
            <thead>
                <tr><th>#</th><th>Fecha</th><th>Total</th><th>Proveedor</th><th>Usuario</th><th>Opciones</th></tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="6" style="padding:24px;color:#78909c;">No hay compras para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $c): ?>
                <tr>
                    <td><?= (int) $c['compra_id'] ?></td>
                    <td><?= e(fecha_pe($c['compra_fecha'])) ?></td>
                    <td><?= soles($c['compra_total']) ?></td>
                    <td><?= e($c['proveedor_nombre']) ?></td>
                    <td><?= e($c['usuario_nombre'] . ' ' . $c['usuario_apellido']) ?></td>
                    <td><a href="compra_detalle.php?id=<?= (int) $c['compra_id'] ?>" class="btn btn-celeste btn-chico">Ver detalle</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> compra(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['desde' => $desde, 'hasta' => $hasta]) ?>
<?php endif; ?>
