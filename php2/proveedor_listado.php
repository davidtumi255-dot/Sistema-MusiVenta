<?php
// Lista y búsqueda de proveedores (lo usan proveedor_lista.php y proveedor_buscar.php)
// Espera: $modo = 'lista' | 'buscar'
$q = trim($_GET['q'] ?? '');
$base = $modo === 'lista' ? 'proveedor_lista.php' : 'proveedor_buscar.php';
$mostrar = $modo === 'lista' || $q !== '';
$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;

if ($mostrar) {
    $where = '';
    $params = [];
    if ($q !== '') {
        $where = 'WHERE proveedor_nombre LIKE ? OR proveedor_numero_documento LIKE ? OR proveedor_telefono LIKE ? OR proveedor_email LIKE ?';
        $like = '%' . $q . '%';
        $params = [$like, $like, $like, $like];
    }
    $st = $pdo->prepare("SELECT COUNT(*) FROM proveedor $where");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare("SELECT * FROM proveedor $where ORDER BY proveedor_id DESC LIMIT " . POR_PAGINA . " OFFSET $offset");
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="proveedor_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="100" required autofocus
                   placeholder="¿Qué proveedor estás buscando?" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($q !== ''): ?>
        <p class="resultado-busqueda">Resultados para «<strong><?= e($q) ?></strong>»: <?= $total ?> proveedor(es) encontrado(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura">
            <thead>
                <tr>
                    <th>#</th><th>Documento</th><th class="izq">Nombre</th><th>Teléfono</th>
                    <th>Email</th><th>Estado</th><th>Actualizar</th><th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="8" style="padding:24px;color:#78909c;">No hay proveedores para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $p): ?>
                <tr>
                    <td><?= (int) $p['proveedor_id'] ?></td>
                    <td><?= e($p['proveedor_tipo_documento']) ?>: <?= e($p['proveedor_numero_documento']) ?></td>
                    <td class="izq"><?= e($p['proveedor_nombre']) ?></td>
                    <td><?= e($p['proveedor_telefono']) ?></td>
                    <td><?= e($p['proveedor_email']) ?></td>
                    <td><span class="insignia <?= $p['proveedor_estado'] === 'Habilitado' ? 'insignia-ok' : 'insignia-no' ?>"><?= e($p['proveedor_estado']) ?></span></td>
                    <td><a href="proveedor_editar.php?id=<?= (int) $p['proveedor_id'] ?>" class="btn btn-celeste btn-chico">Actualizar</a></td>
                    <td>
                        <form method="post" action="proveedor_eliminar.php" style="display:inline;"
                              onsubmit="return confirm('¿Eliminar este proveedor? Esta acción no se puede deshacer.');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id" value="<?= (int) $p['proveedor_id'] ?>">
                            <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> proveedor(es) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['q' => $q]) ?>
<?php endif; ?>
