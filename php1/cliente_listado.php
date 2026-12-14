<?php
// Lista y búsqueda de clientes (lo usan cliente_lista.php y cliente_buscar.php)
// Espera: $modo = 'lista' | 'buscar'
$q = trim($_GET['q'] ?? '');
$base = $modo === 'lista' ? 'cliente_lista.php' : 'cliente_buscar.php';
$mostrar = $modo === 'lista' || $q !== '';
$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;

if ($mostrar) {
    $where = '';
    $params = [];
    if ($q !== '') {
        $where = "WHERE cliente_numero_documento LIKE ? OR CONCAT(cliente_nombre, ' ', cliente_apellido) LIKE ?
                  OR cliente_telefono LIKE ? OR cliente_ciudad LIKE ? OR cliente_email LIKE ?";
        $like = '%' . $q . '%';
        $params = [$like, $like, $like, $like, $like];
    }
    $st = $pdo->prepare("SELECT COUNT(*) FROM cliente $where");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare("SELECT * FROM cliente $where ORDER BY cliente_id LIMIT " . POR_PAGINA . " OFFSET $offset");
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="cliente_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="100" required autofocus
                   placeholder="¿Qué cliente estás buscando?" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($q !== ''): ?>
        <p class="resultado-busqueda">Resultados para «<strong><?= e($q) ?></strong>»: <?= $total ?> cliente(s) encontrado(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura">
            <thead>
                <tr>
                    <th>#</th><th>Documento</th><th class="izq">Nombre</th><th>Estado</th>
                    <th>Ciudad</th><th>Teléfono</th><th>Actualizar</th><th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="8" style="padding:24px;color:#78909c;">No hay clientes para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $c): ?>
                <?php $protegido = (int) $c['cliente_id'] === 1; ?>
                <tr>
                    <td><?= (int) $c['cliente_id'] ?></td>
                    <td><?= e($c['cliente_tipo_documento']) ?>: <?= e($c['cliente_numero_documento']) ?></td>
                    <td class="izq"><?= e($c['cliente_nombre'] . ' ' . $c['cliente_apellido']) ?></td>
                    <td><?= e($c['cliente_provincia']) ?></td>
                    <td><?= e($c['cliente_ciudad']) ?></td>
                    <td><?= e($c['cliente_telefono']) ?></td>
                    <?php if ($protegido): ?>
                        <td colspan="2"><small style="color:#78909c;">Cliente del sistema</small></td>
                    <?php else: ?>
                        <td><a href="cliente_editar.php?id=<?= (int) $c['cliente_id'] ?>" class="btn btn-celeste btn-chico">Actualizar</a></td>
                        <td>
                            <form method="post" action="cliente_eliminar.php" style="display:inline;"
                                  onsubmit="return confirm('¿Eliminar este cliente? Esta acción no se puede deshacer.');">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $c['cliente_id'] ?>">
                                <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                            </form>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> cliente(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['q' => $q]) ?>
<?php endif; ?>
