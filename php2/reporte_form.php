<?php
// Formulario de cada reporte (lo incluyen reporte_general.php, reporte_historial.php, etc.)
// Espera: $rtipo = general | historial | usuarios | clientes | cajas | cajasusuarios | inventario | costo
$subtitulos = [
    'general'       => 'Generar reporte personalizado',
    'historial'     => 'Generar reporte de historial de ventas',
    'usuarios'      => 'Generar reporte de ventas o movimientos por usuario',
    'clientes'      => 'Generar reporte de ventas por cliente',
    'cajas'         => 'Generar reporte de ventas o movimientos por caja',
    'cajasusuarios' => 'Generar reporte de ventas o movimientos por caja & usuario',
    'inventario'    => 'Generar reporte de inventario personalizado',
    'costo'         => 'Generar reporte de costo de inventario personalizado',
];
$usaFechas  = !in_array($rtipo, ['inventario', 'costo'], true);
$usaUsuario = in_array($rtipo, ['usuarios', 'cajasusuarios'], true);
$usaCaja    = in_array($rtipo, ['cajas', 'cajasusuarios'], true);
$usaCliente = $rtipo === 'clientes';
$usaOrden   = in_array($rtipo, ['inventario', 'costo'], true);

if ($usaUsuario) {
    $usuarios = $pdo->query('SELECT usuario_id, usuario_nombre, usuario_apellido, usuario_cargo FROM usuario ORDER BY usuario_nombre, usuario_apellido')->fetchAll();
}
if ($usaCaja) {
    $cajas = $pdo->query('SELECT caja_id, caja_numero, caja_nombre FROM caja ORDER BY caja_numero')->fetchAll();
}
if ($usaCliente) {
    $clientes = lista_clientes($pdo);
}

// Estadísticas de hoy (solo en el reporte general)
if ($rtipo === 'general') {
    $hoy = date('Y-m-d');
    $est = resumen_ventas($pdo, $hoy, $hoy);
    ?>
    <h2 class="subtitulo-reporte">Estadísticas de ventas de hoy (<?= e(date('d-m-Y')) ?>)</h2>
    <?php if ($est['n'] === 0): ?>
        <div class="sin-ventas-hoy">No hay ventas realizadas el día de hoy</div>
    <?php else: ?>
        <div class="stats-hoy">
            <div><span>Ventas realizadas</span><strong><?= $est['n'] ?></strong></div>
            <div><span>Total en ventas</span><strong><?= soles($est['total']) ?></strong></div>
            <div><span>Costo de ventas</span><strong><?= soles($est['costo']) ?></strong></div>
            <div><span>Ganancias</span><strong><?= soles($est['ganancia']) ?></strong></div>
        </div>
    <?php endif; ?>
<?php } ?>

<h2 class="subtitulo-reporte"><?= e($subtitulos[$rtipo]) ?></h2>
<form method="get" action="reporte_pdf.php" target="_blank" class="panel-caja" autocomplete="off">
    <input type="hidden" name="r" value="<?= e($rtipo) ?>">
    <div class="form-grid">
        <?php if ($usaUsuario): ?>
            <div class="campo">
                <label for="usuario">Usuario (Cajero - Administrador)</label>
                <select id="usuario" name="usuario" required>
                    <?php foreach ($usuarios as $u): ?>
                        <option value="<?= (int) $u['usuario_id'] ?>" <?= (int) $u['usuario_id'] === (int) $_SESSION['usuario_id'] ? 'selected' : '' ?>><?= e($u['usuario_nombre'] . ' ' . $u['usuario_apellido'] . ' (' . $u['usuario_cargo'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <?php if ($usaCaja): ?>
            <div class="campo">
                <label for="caja">Caja</label>
                <select id="caja" name="caja" required>
                    <option value="">Sin seleccionar</option>
                    <?php foreach ($cajas as $c): ?>
                        <option value="<?= (int) $c['caja_id'] ?>">Caja N.<?= (int) $c['caja_numero'] ?> - <?= e($c['caja_nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <?php if ($usaCliente): ?>
            <div class="campo">
                <label for="cliente">Cliente</label>
                <select id="cliente" name="cliente" required>
                    <option value="">Sin seleccionar</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= (int) $c['cliente_id'] ?>"><?= e($c['cliente_nombre'] . ' ' . $c['cliente_apellido'] . ' (' . $c['cliente_numero_documento'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <?php if (in_array($rtipo, ['usuarios', 'cajas', 'cajasusuarios'], true)): ?>
            <div class="campo">
                <label for="tipo_rep">Tipo de reporte</label>
                <select id="tipo_rep" name="tipo_rep">
                    <option value="ventas">Reporte de ventas</option>
                    <option value="movimientos">Reporte de movimientos</option>
                </select>
            </div>
        <?php elseif ($rtipo === 'clientes'): ?>
            <div class="campo">
                <label for="tipo_rep">Tipo de reporte</label>
                <select id="tipo_rep" name="tipo_rep"><option value="ventas">Reporte de ventas</option></select>
            </div>
        <?php elseif ($rtipo === 'historial'): ?>
            <div class="campo">
                <label for="tipo_rep">Tipo de reporte</label>
                <select id="tipo_rep" name="tipo_rep">
                    <option value="todas">Todas las ventas (Contado y Crédito)</option>
                    <option value="contado">Solo ventas al contado</option>
                    <option value="credito">Solo ventas al crédito</option>
                </select>
            </div>
        <?php endif; ?>
        <?php if ($usaFechas): ?>
            <div class="campo"><label for="desde">Fecha inicial (día/mes/año)</label><input type="date" id="desde" name="desde" required></div>
            <div class="campo"><label for="hasta">Fecha final (día/mes/año)</label><input type="date" id="hasta" name="hasta" required></div>
        <?php endif; ?>
        <?php if ($usaOrden): ?>
            <div class="campo">
                <label for="orden">Ordenar por</label>
                <select id="orden" name="orden">
                    <?php foreach (ORDEN_INVENTARIO as $clave => [$texto]): ?>
                        <option value="<?= e($clave) ?>"><?= e($texto) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
    </div>
    <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Generar reporte</button></div>
</form>
