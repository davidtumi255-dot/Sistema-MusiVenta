<?php
// Cotizaciones realizadas y búsquedas (las usan cotizacion_lista, _buscar_fecha y _buscar_codigo)
// Espera: $modo = realizadas | fecha | codigo
$bases = ['realizadas' => 'cotizacion_lista.php', 'fecha' => 'cotizacion_buscar_fecha.php', 'codigo' => 'cotizacion_buscar_codigo.php'];
$base  = $bases[$modo];
$desde = trim($_GET['desde'] ?? '');
$hasta = trim($_GET['hasta'] ?? '');
$q     = trim($_GET['q'] ?? '');
$errorFecha = '';
$where = [];
$params = [];
$mostrar = true;

if ($modo === 'fecha') {
    $mostrar = $desde !== '' || $hasta !== '';
    if (($desde !== '' && !fecha_valida($desde)) || ($hasta !== '' && !fecha_valida($hasta))) {
        $errorFecha = 'Ingrese fechas válidas.';
    } elseif ($desde !== '' && $hasta !== '' && $desde > $hasta) {
        $errorFecha = 'La fecha inicial no puede ser mayor que la final.';
    }
    if ($errorFecha) { $mostrar = false; }
    if ($desde !== '') { $where[] = 'c.cotizacion_fecha >= ?'; $params[] = $desde; }
    if ($hasta !== '') { $where[] = 'c.cotizacion_fecha <= ?'; $params[] = $hasta; }
} elseif ($modo === 'codigo') {
    $mostrar = $q !== '';
    $where[] = 'c.cotizacion_codigo LIKE ?';
    $params[] = '%' . $q . '%';
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;
$offset = 0;
if ($mostrar) {
    $st = $pdo->prepare("SELECT COUNT(*) FROM cotizacion c $sqlWhere");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT c.*, cl.cliente_nombre, cl.cliente_apellido, u.usuario_nombre, u.usuario_apellido
         FROM cotizacion c
         INNER JOIN cliente cl ON cl.cliente_id = c.cliente_id
         INNER JOIN usuario u ON u.usuario_id = c.usuario_id
         $sqlWhere
         ORDER BY c.cotizacion_id DESC
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'fecha'): ?>
    <form method="get" action="cotizacion_buscar_fecha.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <div class="form-grid">
                <div class="campo"><label for="desde">Fecha inicial (día/mes/año)</label><input type="date" id="desde" name="desde" value="<?= e($desde) ?>"></div>
                <div class="campo"><label for="hasta">Fecha final (día/mes/año)</label><input type="date" id="hasta" name="hasta" value="<?= e($hasta) ?>"></div>
            </div>
        </div>
        <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
    </form>
    <?php if ($errorFecha): ?><div class="aviso aviso-error" style="margin-top:16px;"><?= e($errorFecha) ?></div><?php endif; ?>
<?php elseif ($modo === 'codigo'): ?>
    <form method="get" action="cotizacion_buscar_codigo.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="60" required autofocus placeholder="Introduzca el código de la cotización" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
    </form>
<?php endif; ?>
<?php if ($mostrar && $modo !== 'realizadas'): ?>
    <p class="resultado-busqueda"><?= $total ?> cotización(es) encontrada(s).</p>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura tabla-azul">
            <thead>
                <tr><th>#</th><th>Nro.</th><th>Código</th><th>Fecha</th><th>Precio</th><th class="izq">Cliente</th><th class="izq">Vendedor</th><th>Total</th><th>Opciones</th></tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="9" style="padding:24px;color:#78909c;">No hay cotizaciones para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $i => $c): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><?= (int) $c['cotizacion_id'] ?></td>
                    <td><?= e($c['cotizacion_codigo']) ?></td>
                    <td><?= e(fecha_hora_pe($c['cotizacion_fecha'], $c['cotizacion_hora'])) ?></td>
                    <td><?= e($c['cotizacion_precio']) ?></td>
                    <td class="izq"><?= e($c['cliente_nombre'] . ' ' . $c['cliente_apellido']) ?></td>
                    <td class="izq"><?= e($c['usuario_nombre'] . ' ' . $c['usuario_apellido']) ?></td>
                    <td><?= soles($c['cotizacion_total']) ?></td>
                    <td class="opciones">
                        <a href="venta_nueva.php?cotizacion=<?= (int) $c['cotizacion_id'] ?>" class="btn btn-verde btn-chico" title="Crear una venta con estos productos">Vender</a>
                        <a href="cotizacion_detalle.php?id=<?= (int) $c['cotizacion_id'] ?>" class="btn btn-celeste btn-chico">Ver</a>
                        <form method="post" action="cotizacion_eliminar.php" style="display:inline;"
                              onsubmit="return confirm('¿Eliminar esta cotización? Esta acción no se puede deshacer.');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['cotizacion_id'] ?>">
                            <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> cotización(es) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['desde' => $desde, 'hasta' => $hasta, 'q' => $q]) ?>
<?php endif; ?>
