<?php
// Lista y búsqueda de usuarios (lo usan usuario_lista.php y usuario_buscar.php)
// Espera: $modo = 'lista' | 'buscar'
$q = trim($_GET['q'] ?? '');
$base = $modo === 'lista' ? 'usuario_lista.php' : 'usuario_buscar.php';
$mostrar = $modo === 'lista' || $q !== '';
$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;

if ($mostrar) {
    $where = '';
    $params = [];
    if ($q !== '') {
        $where = "WHERE CONCAT(usuario_nombre, ' ', usuario_apellido) LIKE ? OR usuario_usuario LIKE ?
                  OR usuario_numero_documento LIKE ? OR usuario_email LIKE ? OR usuario_telefono LIKE ?";
        $like = '%' . $q . '%';
        $params = [$like, $like, $like, $like, $like];
    }
    $st = $pdo->prepare("SELECT COUNT(*) FROM usuario $where");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare("SELECT * FROM usuario $where ORDER BY usuario_id LIMIT " . POR_PAGINA . " OFFSET $offset");
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="usuario_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="100" required autofocus
                   placeholder="¿Qué usuario estás buscando?" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($q !== ''): ?>
        <p class="resultado-busqueda">Resultados para «<strong><?= e($q) ?></strong>»: <?= $total ?> usuario(s) encontrado(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura">
            <thead>
                <tr>
                    <th>#</th><th>Documento</th><th>Cargo</th><th class="izq">Nombre</th>
                    <th>Usuario</th><th>Teléfono</th><th>Estado</th><th>Actualizar</th><th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="9" style="padding:24px;color:#78909c;">No hay usuarios para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $u): ?>
                <?php $yo = (int) $u['usuario_id'] === (int) $_SESSION['usuario_id']; ?>
                <tr>
                    <td><?= (int) $u['usuario_id'] ?></td>
                    <td><?= $u['usuario_numero_documento'] !== '' ? e($u['usuario_tipo_documento']) . ': ' . e($u['usuario_numero_documento']) : '—' ?></td>
                    <td><?= e($u['usuario_cargo']) ?></td>
                    <td class="izq"><?= e($u['usuario_nombre'] . ' ' . $u['usuario_apellido']) ?></td>
                    <td><?= e($u['usuario_usuario']) ?></td>
                    <td><?= e($u['usuario_telefono']) ?></td>
                    <td><span class="insignia <?= $u['usuario_estado'] === 'Activa' ? 'insignia-ok' : 'insignia-no' ?>"><?= e($u['usuario_estado']) ?></span></td>
                    <td><a href="usuario_editar.php?id=<?= (int) $u['usuario_id'] ?>" class="btn btn-celeste btn-chico">Actualizar</a></td>
                    <td>
                        <?php if ($yo): ?>
                            <small style="color:#78909c;">Su cuenta</small>
                        <?php else: ?>
                            <form method="post" action="usuario_eliminar.php" style="display:inline;"
                                  onsubmit="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="id" value="<?= (int) $u['usuario_id'] ?>">
                                <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> usuario(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['q' => $q]) ?>
<?php endif; ?>
