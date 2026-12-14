<?php
// Categorías: listado en tabla; "Ingresar" abre los productos de la categoría
$titulo = 'Categorías';
$activo = 'categorias';
require __DIR__ . '/tienda_cabecera.php';

$categorias = $pdo->query(
    "SELECT c.categoria_id, c.categoria_nombre, c.categoria_ubicacion, COUNT(p.producto_id) AS total
     FROM categoria c
     LEFT JOIN producto p ON p.categoria_id = c.categoria_id AND p.producto_estado = 'Habilitado'
     WHERE c.categoria_estado = 'Habilitada'
     GROUP BY c.categoria_id, c.categoria_nombre, c.categoria_ubicacion
     ORDER BY c.categoria_nombre"
)->fetchAll();
?>
<h1>Categorías</h1>
<p class="tienda-sub">Pulse «Ingresar» para ver los productos de una categoría.</p>

<div class="tabla-caja">
    <table class="tabla tabla-oscura">
        <thead>
            <tr><th>#</th><th class="izq">Categoría</th><th class="izq">Ubicación</th><th>Productos</th><th>Ingresar</th></tr>
        </thead>
        <tbody>
        <?php if (!$categorias): ?>
            <tr><td colspan="5" style="padding:24px;color:#78909c;">No hay categorías para mostrar.</td></tr>
        <?php endif; ?>
        <?php foreach ($categorias as $i => $c): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td class="izq"><?= e($c['categoria_nombre']) ?></td>
                <td class="izq"><?= e($c['categoria_ubicacion']) ?></td>
                <td><?= (int) $c['total'] ?></td>
                <td><a href="tienda.php?categoria=<?= (int) $c['categoria_id'] ?>" class="btn btn-celeste btn-chico">Ingresar</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<p class="ayuda"><?= count($categorias) ?> categoría(s) en total.</p>
<?php require __DIR__ . '/tienda_pie.php'; ?>
