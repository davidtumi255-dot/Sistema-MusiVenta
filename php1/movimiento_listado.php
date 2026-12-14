<?php
// Listas y búsquedas de movimientos de efectivo (las usan movimiento_lista, _buscar_fecha y _buscar_caja)
// Espera: $modo = lista | fecha | caja
$bases = ['lista' => 'movimiento_lista.php', 'fecha' => 'movimiento_buscar_fecha.php', 'caja' => 'movimiento_buscar_caja.php'];
$base  = $bases[$modo];
$desde = trim($_GET['desde'] ?? '');
$hasta = trim($_GET['hasta'] ?? '');
$cajaId = (int) ($_GET['caja'] ?? 0);
$errorFecha = '';
$cajaSel = null;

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
    if ($desde !== '') { $where[] = 'm.movimiento_fecha >= ?'; $params[] = $desde; }
    if ($hasta !== '') { $where[] = 'm.movimiento_fecha <= ?'; $params[] = $hasta; }
} elseif ($modo === 'caja') {
    $st = $pdo->prepare('SELECT * FROM caja WHERE caja_id = ?');
    $st->execute([$cajaId]);
    $cajaSel = $st->fetch() ?: null;
    $mostrar = $cajaSel !== null;
    $where[] = 'm.caja_id = ?';
    $params[] = $cajaId;
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;
$offset = 0;
if ($mostrar) {
    $st = $pdo->prepare("SELECT COUNT(*) FROM movimiento m $sqlWhere");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT m.*, c.caja_numero, u.usuario_nombre, u.usuario_apellido
         FROM movimiento m
         INNER JOIN caja c ON c.caja_id = m.caja_id
         INNER JOIN usuario u ON u.usuario_id = m.usuario_id
         $sqlWhere
         ORDER BY m.movimiento_id DESC
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'fecha'): ?>
    <form method="get" action="movimiento_buscar_fecha.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <div class="form-grid">
                <div class="campo"><label for="desde">Fecha inicial (día/mes/año)</label><input type="date" id="desde" name="desde" value="<?= e($desde) ?>"></div>
                <div class="campo"><label for="hasta">Fecha final (día/mes/año)</label><input type="date" id="hasta" name="hasta" value="<?= e($hasta) ?>"></div>
            </div>
        </div>
        <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
    </form>
    <?php if ($errorFecha): ?><div class="aviso aviso-error" style="margin-top:16px;"><?= e($errorFecha) ?></div><?php endif; ?>
<?php elseif ($modo === 'caja'): ?>
    <?php $cajasTodas = $pdo->query('SELECT caja_id, caja_numero, caja_nombre FROM caja ORDER BY caja_numero')->fetchAll(); ?>
    <div class="panel-caja" style="text-align:center;">
        <p>Para buscar los movimientos por caja primero debe de seleccionar una caja, haga clic en el botón «BUSCAR CAJA» para seleccionar una caja</p>
        <?php if ($cajaSel): ?>
            <p><strong>Caja seleccionada:</strong> N.<?= (int) $cajaSel['caja_numero'] ?> - <?= e($cajaSel['caja_nombre']) ?></p>
        <?php endif; ?>
        <div class="acciones-centro">
            <button type="button" class="btn btn-celeste" onclick="document.getElementById('dlg-caja').showModal()">Buscar caja</button>
        </div>
    </div>
    <dialog id="dlg-caja" class="dlg">
        <h3>Seleccione una caja</h3>
        <div class="tabla-caja">
            <table class="tabla tabla-oscura">
                <thead><tr><th>Número</th><th class="izq">Nombre / Código</th><th>Seleccionar</th></tr></thead>
                <tbody>
                <?php if (!$cajasTodas): ?><tr><td colspan="3" style="padding:16px;">No hay cajas registradas.</td></tr><?php endif; ?>
                <?php foreach ($cajasTodas as $c): ?>
                    <tr>
                        <td><?= (int) $c['caja_numero'] ?></td>
                        <td class="izq"><?= e($c['caja_nombre']) ?></td>
                        <td><a class="btn btn-celeste btn-chico" href="movimiento_buscar_caja.php?caja=<?= (int) $c['caja_id'] ?>">Seleccionar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="acciones-centro"><button type="button" class="btn btn-gris" onclick="this.closest('dialog').close()">Cerrar</button></div>
    </dialog>
<?php endif; ?>
<?php if ($mostrar && $modo !== 'lista'): ?>
    <p class="resultado-busqueda"><?= $total ?> movimiento(s) encontrado(s).</p>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura tabla-azul">
            <thead>
                <tr><th>#</th><th>Caja</th><th>Fecha y hora</th><th>Tipo</th><th>E. anterior</th><th>Cantidad</th><th>E. actual</th><th class="izq">Usuario</th><th>Motivo</th></tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="9" style="padding:24px;color:#78909c;">No hay movimientos para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $i => $m): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td>Caja N.<?= (int) $m['caja_numero'] ?></td>
                    <td><?= e(fecha_hora_pe($m['movimiento_fecha'], $m['movimiento_hora'])) ?></td>
                    <td><?= e($m['movimiento_tipo']) ?></td>
                    <td><?= soles($m['movimiento_anterior']) ?></td>
                    <td><?= soles($m['movimiento_cantidad']) ?></td>
                    <td><?= soles($m['movimiento_actual']) ?></td>
                    <td class="izq"><?= e($m['usuario_nombre'] . ' ' . $m['usuario_apellido']) ?></td>
                    <td><?= boton_motivo($m['movimiento_motivo']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> movimiento(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['desde' => $desde, 'hasta' => $hasta, 'caja' => $cajaId ?: '']) ?>
<?php endif; ?>
