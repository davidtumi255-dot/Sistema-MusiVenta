<?php
// Listas y búsquedas de ventas (las usan venta_lista, _contado, _credito, _pendientes, _anuladas, _buscar_fecha y _buscar_codigo)
// Espera: $modo = realizadas | contado | credito | pendientes | anuladas | fecha | codigo
$bases = [
    'realizadas' => 'venta_lista.php', 'contado' => 'venta_contado.php', 'credito' => 'venta_credito.php',
    'pendientes' => 'venta_pendientes.php', 'anuladas' => 'venta_anuladas.php',
    'fecha' => 'venta_buscar_fecha.php', 'codigo' => 'venta_buscar_codigo.php',
];
$base  = $bases[$modo];
$desde = trim($_GET['desde'] ?? '');
$hasta = trim($_GET['hasta'] ?? '');
$q     = trim($_GET['q'] ?? '');
$esAdmin = ($_SESSION['cargo'] ?? '') === 'Administrador';
$errorFecha = '';

$where = [];
$params = [];
$mostrar = true;
switch ($modo) {
    case 'realizadas':
        $where[] = "v.venta_estado <> 'Anulada'";
        break;
    case 'contado':
        $where[] = "v.venta_tipo = 'Contado' AND v.venta_estado <> 'Anulada'";
        break;
    case 'credito':
        $where[] = "v.venta_tipo = 'Crédito' AND v.venta_estado <> 'Anulada'";
        break;
    case 'pendientes':
        $where[] = "v.venta_tipo = 'Crédito' AND v.venta_estado = 'Pendiente'";
        break;
    case 'anuladas':
        $where[] = "v.venta_estado = 'Anulada'";
        break;
    case 'fecha':
        $mostrar = $desde !== '' || $hasta !== '';
        if (($desde !== '' && !fecha_valida($desde)) || ($hasta !== '' && !fecha_valida($hasta))) {
            $errorFecha = 'Ingrese fechas válidas.';
        } elseif ($desde !== '' && $hasta !== '' && $desde > $hasta) {
            $errorFecha = 'La fecha inicial no puede ser mayor que la final.';
        }
        if ($errorFecha) { $mostrar = false; }
        if ($desde !== '') { $where[] = 'v.venta_fecha >= ?'; $params[] = $desde; }
        if ($hasta !== '') { $where[] = 'v.venta_fecha <= ?'; $params[] = $hasta; }
        break;
    case 'codigo':
        $mostrar = $q !== '';
        $where[] = 'v.venta_codigo LIKE ?';
        $params[] = '%' . $q . '%';
        break;
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;
$offset = 0;
if ($mostrar) {
    $st = $pdo->prepare("SELECT COUNT(*) FROM venta v $sqlWhere");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT v.*, c.cliente_nombre, c.cliente_apellido, u.usuario_nombre, u.usuario_apellido
         FROM venta v
         INNER JOIN cliente c ON c.cliente_id = v.cliente_id
         INNER JOIN usuario u ON u.usuario_id = v.usuario_id
         $sqlWhere
         ORDER BY v.venta_id DESC
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'fecha'): ?>
    <form method="get" action="venta_buscar_fecha.php" class="panel-caja" autocomplete="off">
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
    <form method="get" action="venta_buscar_codigo.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="60" required autofocus placeholder="Introduzca el código de la venta" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
    </form>
<?php endif; ?>
<?php if ($mostrar && in_array($modo, ['fecha', 'codigo'], true)): ?>
    <p class="resultado-busqueda"><?= $total ?> venta(s) encontrada(s).</p>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura tabla-azul">
            <thead>
                <tr><th>#</th><th>Tipo</th><th>Código</th><th>Fecha</th><th class="izq">Cliente</th><th class="izq">Vendedor</th><th>Total</th><th>Estado</th><th>Opciones</th></tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="9" style="padding:24px;color:#78909c;">No hay ventas para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $i => $v): ?>
                <tr>
                    <td><?= $offset + $i + 1 ?></td>
                    <td><?= e($v['venta_tipo']) ?></td>
                    <td><?= e($v['venta_codigo']) ?></td>
                    <td><?= e(fecha_hora_pe($v['venta_fecha'], $v['venta_hora'])) ?></td>
                    <td class="izq"><?= e($v['cliente_nombre'] . ' ' . $v['cliente_apellido']) ?></td>
                    <td class="izq"><?= e($v['usuario_nombre'] . ' ' . $v['usuario_apellido']) ?></td>
                    <td><?= soles($v['venta_total']) ?></td>
                    <td><?= insignia_estado($v['venta_estado']) ?></td>
                    <td class="opciones">
                        <a href="venta_detalle.php?id=<?= (int) $v['venta_id'] ?>" class="btn btn-celeste btn-chico">Detalle</a>
                        <a href="venta_ticket.php?id=<?= (int) $v['venta_id'] ?>" target="_blank" rel="noopener" class="btn btn-gris btn-chico">Ticket</a>
                        <?php if ($v['venta_estado'] === 'Pendiente'): ?>
                            <a href="venta_pago.php?id=<?= (int) $v['venta_id'] ?>" class="btn btn-verde btn-chico">Pagar</a>
                        <?php endif; ?>
                        <?php if ($esAdmin && $v['venta_estado'] !== 'Anulada'): ?>
                            <form method="post" action="venta_anular.php" style="display:inline;"
                                  onsubmit="return confirm('¿Anular esta venta? Los productos volverán al stock y se descontará el dinero cobrado de la caja.');">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $v['venta_id'] ?>">
                                <button type="submit" class="btn btn-rojo btn-chico">Anular</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> venta(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['desde' => $desde, 'hasta' => $hasta, 'q' => $q]) ?>
<?php endif; ?>
