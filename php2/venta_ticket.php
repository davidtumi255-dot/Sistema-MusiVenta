<?php
// Ticket de venta listo para imprimir (se abre en otra pestaña)
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare(
    'SELECT v.*, c.cliente_nombre, c.cliente_apellido, c.cliente_numero_documento, u.usuario_nombre, u.usuario_apellido
     FROM venta v
     INNER JOIN cliente c ON c.cliente_id = v.cliente_id
     INNER JOIN usuario u ON u.usuario_id = v.usuario_id
     WHERE v.venta_id = ?'
);
$st->execute([$id]);
$v = $st->fetch();
if (!$v) {
    http_response_code(404);
    exit('La venta no existe.');
}
$st = $pdo->prepare('SELECT * FROM venta_detalle WHERE venta_codigo = ? ORDER BY venta_detalle_id');
$st->execute([$v['venta_codigo']]);
$detalle = $st->fetchAll();
$emp = $pdo->query('SELECT * FROM empresa ORDER BY empresa_id LIMIT 1')->fetch();
$verImpuesto = !$emp || !isset($emp['empresa_mostrar_impuesto']) || (int) $emp['empresa_mostrar_impuesto'] === 1;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket <?= e($v['venta_codigo']) ?></title>
    <style>
        body { font-family: "Courier New", monospace; font-size: 13px; max-width: 320px; margin: 16px auto; color: #000; }
        h1 { font-size: 16px; text-align: center; margin: 0 0 4px; }
        .c { text-align: center; } .d { border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; } td { padding: 2px 0; vertical-align: top; } td.r { text-align: right; }
        .tot td { font-weight: bold; } button { display: block; margin: 14px auto; padding: 8px 18px; }
        @media print { button { display: none; } }
    </style>
</head>
<body>
    <?php if (!empty($emp['empresa_logo']) && is_file(dirname(__DIR__) . '/' . $emp['empresa_logo'])): ?>
        <div class="c"><img src="<?= e($emp['empresa_logo']) ?>" alt="Logo" style="max-width:110px;max-height:90px;"></div>
    <?php endif; ?>
    <h1><?= e($emp['empresa_nombre'] ?? 'MusiVenta') ?></h1>
    <?php if (!empty($emp['empresa_ruc'])): ?><div class="c"><?= e($emp['empresa_tipo_documento'] ?? 'RUC') ?>: <?= e($emp['empresa_ruc']) ?></div><?php endif; ?>
    <?php if (!empty($emp['empresa_direccion'])): ?><div class="c"><?= e($emp['empresa_direccion']) ?></div><?php endif; ?>
    <?php if (!empty($emp['empresa_telefono'])): ?><div class="c">Tel: <?= e($emp['empresa_telefono']) ?></div><?php endif; ?>
    <?php if (!empty($emp['empresa_email'])): ?><div class="c"><?= e($emp['empresa_email']) ?></div><?php endif; ?>
    <div class="d"></div>
    <div>Código: <?= e($v['venta_codigo']) ?></div>
    <div>Fecha: <?= e(fecha_hora_pe($v['venta_fecha'], $v['venta_hora'])) ?></div>
    <div>Cliente: <?= e($v['cliente_nombre'] . ' ' . $v['cliente_apellido']) ?></div>
    <div>Vendedor: <?= e($v['usuario_nombre'] . ' ' . $v['usuario_apellido']) ?></div>
    <div>Tipo: <?= e($v['venta_tipo']) ?> — <?= e($v['venta_estado']) ?></div>
    <div class="d"></div>
    <table>
        <?php foreach ($detalle as $l): ?>
            <tr><td colspan="2"><?= e($l['venta_detalle_descripcion']) ?></td></tr>
            <tr><td><?= (int) $l['venta_detalle_cantidad'] ?> x <?= soles($l['venta_detalle_precio_venta']) ?></td><td class="r"><?= soles($l['venta_detalle_total']) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <div class="d"></div>
    <table>
        <?php if ($verImpuesto): ?>
            <tr><td>Subtotal</td><td class="r"><?= soles($v['venta_subtotal']) ?></td></tr>
            <tr><td><?= e(IMPUESTO_NOMBRE) ?> (<?= rtrim(rtrim(number_format(IGV * 100, 2, '.', ''), '0'), '.') ?>%)</td><td class="r"><?= soles($v['venta_igv']) ?></td></tr>
        <?php endif; ?>
        <tr><td>Descuento (<?= (int) $v['venta_descuento'] ?>%)</td><td class="r">- <?= soles($v['venta_descuento_monto']) ?></td></tr>
        <tr class="tot"><td>TOTAL</td><td class="r"><?= soles($v['venta_total']) ?></td></tr>
        <tr><td>Pagado</td><td class="r"><?= soles($v['venta_pagado']) ?></td></tr>
        <?php if ($v['venta_tipo'] === 'Contado'): ?>
            <tr><td>Cambio</td><td class="r"><?= soles($v['venta_cambio']) ?></td></tr>
        <?php else: ?>
            <tr><td>Saldo</td><td class="r"><?= soles(max(0, (float) $v['venta_total'] - (float) $v['venta_pagado'])) ?></td></tr>
        <?php endif; ?>
    </table>
    <div class="d"></div>
    <div class="c">¡Gracias por su compra!</div>
    <button onclick="window.print()">Imprimir</button>
</body>
</html>
