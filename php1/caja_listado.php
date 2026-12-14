<?php
// Lista y búsqueda de cajas (lo usan caja_lista.php y caja_buscar.php)
// Espera: $modo = 'lista' | 'buscar'
$q = trim($_GET['q'] ?? '');
$base = $modo === 'lista' ? 'caja_lista.php' : 'caja_buscar.php';
$mostrar = $modo === 'lista' || $q !== '';
$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;

if ($mostrar) {
    $where = '';
    $params = [];
    if ($q !== '') {
        $where = 'WHERE caja_nombre LIKE ? OR CAST(caja_numero AS CHAR) LIKE ?';
        $params = ['%' . $q . '%', '%' . $q . '%'];
    }
    $st = $pdo->prepare("SELECT COUNT(*) FROM caja $where");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare("SELECT * FROM caja $where ORDER BY caja_numero LIMIT " . POR_PAGINA . " OFFSET $offset");
    $st->execute($params);
    $filas = $st->fetchAll();
}
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="caja_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="100" required autofocus
                   placeholder="¿Qué caja estás buscando?" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($q !== ''): ?>
        <p class="resultado-busqueda">Resultados para «<strong><?= e($q) ?></strong>»: <?= $total ?> caja(s) encontrada(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($mostrar): ?>
    <div class="tabla-caja">
        <table class="tabla tabla-oscura">
            <thead>
                <tr>
                    <th>Número de caja</th><th>Nombre / Código</th><th>Efectivo</th>
                    <th>Estado</th><th>Actualizar</th><th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr><td colspan="6" style="padding:24px;color:#78909c;">No hay cajas para mostrar.</td></tr>
            <?php endif; ?>
            <?php foreach ($filas as $c): ?>
                <tr>
                    <td><?= (int) $c['caja_numero'] ?></td>
                    <td><?= e($c['caja_nombre']) ?></td>
                    <td><?= soles($c['caja_efectivo']) ?></td>
                    <td><span class="insignia <?= $c['caja_estado'] === 'Habilitada' ? 'insignia-ok' : 'insignia-no' ?>"><?= e($c['caja_estado']) ?></span></td>
                    <td><a href="caja_editar.php?id=<?= (int) $c['caja_id'] ?>" class="btn btn-celeste btn-chico">Actualizar</a></td>
                    <td>
                        <form method="post" action="caja_eliminar.php" style="display:inline;"
                              onsubmit="return confirm('¿Eliminar esta caja? Esta acción no se puede deshacer.');">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="id" value="<?= (int) $c['caja_id'] ?>">
                            <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="ayuda"><?= $total ?> caja(s) en total.</p>
    <?= nav_paginas($pagina, $paginas, $base, ['q' => $q]) ?>
<?php endif; ?>
