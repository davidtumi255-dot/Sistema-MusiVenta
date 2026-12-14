<?php
require __DIR__ . '/inicio.php';
$id = (int) ($_GET['id'] ?? 0);
$mes = (int) ($_GET['mes'] ?? 0);
$anio = (int) ($_GET['anio'] ?? 0);

$st = $pdo->prepare('SELECT * FROM producto WHERE producto_id = ?');
$st->execute([$id]);
$prod = $st->fetch();
if (!$prod || $mes < 1 || $mes > 12 || $anio < 2000 || $anio > 2100) {
    flash('error', 'No se encontró el producto o el mes del kardex.');
    ir('kardex_general.php');
}
[$ini, $fin] = rango_mes($mes, $anio);
$st = $pdo->prepare('SELECT m.* FROM (' . KARDEX_MOV . ') m WHERE m.producto_id = ? AND m.fecha BETWEEN ? AND ? ORDER BY m.fecha, m.mov DESC');
$st->execute([$id, $ini, $fin]);
$movs = $st->fetchAll();

$titulo = 'Detalle del kardex';
$activo = 'kardex';
$mod = 'kardex';
$tab = 'kgeneral';
$tituloPestana = 'Detalle del kardex';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<div class="panel-caja">
    <div class="form-grid">
        <div><strong>Producto:</strong> <?= e($prod['producto_nombre']) ?></div>
        <div><strong>Código:</strong> <?= e($prod['producto_codigo']) ?></div>
        <div><strong>Mes:</strong> <?= e(mes_anio($mes, $anio)) ?></div>
    </div>
</div>
<div class="tabla-caja" style="margin-top:16px;">
    <table class="tabla tabla-oscura tabla-azul">
        <thead><tr><th>#</th><th>Fecha</th><th>Movimiento</th><th class="izq">Origen</th><th>Cantidad</th><th>Importe</th><th>Ver</th></tr></thead>
        <tbody>
        <?php if (!$movs): ?><tr><td colspan="7" style="padding:24px;color:#78909c;">Sin movimientos en este mes.</td></tr><?php endif; ?>
        <?php foreach ($movs as $i => $m): ?>
            <?php
            $enlace = '';
            if ($m['origen'] === 'Compra' || $m['origen'] === 'Devolución de compra') { $enlace = 'compra_detalle.php?id=' . (int) $m['ref']; }
            elseif ($m['origen'] === 'Venta' || $m['origen'] === 'Devolución de venta') { $enlace = 'venta_detalle.php?id=' . (int) $m['ref']; }
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e(fecha_pe($m['fecha'])) ?></td>
                <td><?= $m['mov'] === 'E' ? 'Entrada' : 'Salida' ?></td>
                <td class="izq"><?= e($m['origen']) ?></td>
                <td><?= (int) $m['cant'] ?></td>
                <td><?= soles($m['imp']) ?></td>
                <td><?= $enlace ? '<a class="btn btn-celeste btn-chico" href="' . e($enlace) . '">Ver</a>' : '' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="acciones"><a href="kardex_general.php" class="btn btn-gris">Volver al kardex</a></div>
<?php require __DIR__ . '/pie.php'; ?>
