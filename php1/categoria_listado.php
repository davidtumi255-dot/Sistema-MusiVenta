<?php
// Lista y búsqueda de categorías (lo usan categoria_lista.php y categoria_buscar.php)
// Espera: $modo = 'lista' | 'buscar'
$q = trim($_GET['q'] ?? '');
$base = $modo === 'lista' ? 'categoria_lista.php' : 'categoria_buscar.php';
$mostrar = $modo === 'lista' || $q !== '';
$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;

if ($mostrar) {
    $where = '';
    $params = [];
    if ($q !== '') {
        $where = 'WHERE c.categoria_nombre LIKE ? OR c.categoria_ubicacion LIKE ?';
        $params = ['%' . $q . '%', '%' . $q . '%'];
    }
    $st = $pdo->prepare("SELECT COUNT(*) FROM categoria c $where");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT c.*, (SELECT COUNT(*) FROM producto p WHERE p.categoria_id = c.categoria_id) AS n_productos
         FROM categoria c $where
         ORDER BY c.categoria_id
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="categoria_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="100" required autofocus
                   placeholder="¿Qué categoría estás buscando?" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($q !== ''): ?>
        <p class="resultado-busqueda">Resultados para «<strong><?= e($q) ?></strong>»: <?= $total ?> categoría(s) encontrada(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura">
            <thead>
                <tr>
                    <th>#</th><th>Nombre</th><th>Ubicación</th><th>Estado</th>
                    <th>Productos</th><th>Actualizar</th><th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="7" style="padding:24px;color:#78909c;">No hay categorías para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $c): ?>
                <tr>
                    <td><?= (int) $c['categoria_id'] ?></td>
                    <td><?= e($c['categoria_nombre']) ?></td>
                    <td><?= e($c['categoria_ubicacion']) ?></td>
                    <td><span class="insignia <?= $c['categoria_estado'] === 'Habilitada' ? 'insignia-ok' : 'insignia-no' ?>"><?= e($c['categoria_estado']) ?></span></td>
                    <td><a href="producto_categoria.php?cat=<?= (int) $c['categoria_id'] ?>" class="btn btn-gris btn-chico">Ver (<?= (int) $c['n_productos'] ?>)</a></td>
                    <td><a href="categoria_editar.php?id=<?= (int) $c['categoria_id'] ?>" class="btn btn-celeste btn-chico">Actualizar</a></td>
                    <td>
                        <form method="post" action="categoria_eliminar.php" style="display:inline;"
                              onsubmit="return confirm('¿Eliminar esta categoría? Esta acción no se puede deshacer.');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['categoria_id'] ?>">
                            <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> categoría(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['q' => $q]) ?>
<?php endif; ?>
