<?php
// Listados de productos en tarjetas (los usan producto_lista, _vendidos, _categoria, _vencimiento, _minimo y _buscar)
// Espera: $modo = almacen | vendidos | categoria | vencimiento | minimo | buscar
$bases = [
    'almacen' => 'producto_lista.php', 'vendidos' => 'producto_vendidos.php', 'categoria' => 'producto_categoria.php',
    'vencimiento' => 'producto_vencimiento.php', 'minimo' => 'producto_minimo.php', 'buscar' => 'producto_buscar.php',
];
$base = $bases[$modo];
$q   = trim($_GET['q'] ?? '');
$cat = (int) ($_GET['cat'] ?? 0);

// Unidades vendidas de cada producto (suma de sus ventas)
$vend = "(SELECT COALESCE(SUM(d.venta_detalle_cantidad), 0) FROM venta_detalle d INNER JOIN venta vv ON vv.venta_codigo = d.venta_codigo WHERE d.producto_id = p.producto_id AND vv.venta_estado <> 'Anulada')";

$where = [];
$params = [];
$orden = 'p.producto_id DESC';
$mostrar = true;

switch ($modo) {
    case 'vendidos':
        $where[] = "$vend > 0";
        $orden = 'vendidos DESC, p.producto_id DESC';
        break;
    case 'vencimiento':
        $where[] = 'p.producto_vence = 1';
        $orden = 'p.producto_fecha_vencimiento ASC, p.producto_id DESC';
        break;
    case 'minimo':
        $where[] = 'p.producto_stock_total <= p.producto_stock_minimo';
        $orden = 'p.producto_stock_total ASC, p.producto_id DESC';
        break;
    case 'categoria':
        $mostrar = $cat > 0;
        $where[] = 'p.categoria_id = ?';
        $params[] = $cat;
        break;
    case 'buscar':
        $mostrar = $q !== '';
        $where[] = '(p.producto_codigo LIKE ? OR p.producto_sku LIKE ? OR p.producto_nombre LIKE ? OR p.producto_marca LIKE ? OR p.producto_modelo LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like, $like, $like);
        break;
}
$sqlWhere = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$filas = [];
$total = 0;
$pagina = 1;
$paginas = 1;
$offset = 0;
if ($mostrar) {
    $st = $pdo->prepare("SELECT COUNT(*) FROM producto p $sqlWhere");
    $st->execute($params);
    $total = (int) $st->fetchColumn();
    [$pagina, $paginas, $offset] = paginar($total);

    $st = $pdo->prepare(
        "SELECT p.*, c.categoria_nombre, $vend AS vendidos
         FROM producto p
         INNER JOIN categoria c ON c.categoria_id = p.categoria_id
         $sqlWhere
         ORDER BY $orden
         LIMIT " . POR_PAGINA . " OFFSET $offset"
    );
    $st->execute($params);
    $filas = $st->fetchAll();
}

// Panel de categorías (solo en "Productos por categoría")
$categoriasPanel = [];
if ($modo === 'categoria') {
    $categoriasPanel = $pdo->query(
        'SELECT c.categoria_id, c.categoria_nombre, COUNT(p.producto_id) AS n
         FROM categoria c LEFT JOIN producto p ON p.categoria_id = c.categoria_id
         GROUP BY c.categoria_id, c.categoria_nombre
         ORDER BY c.categoria_nombre'
    )->fetchAll();
}

$mensajesVacios = [
    'almacen' => 'No hay productos registrados.', 'vendidos' => 'Todavía no hay productos vendidos.',
    'categoria' => 'No hay productos en esta categoría.', 'vencimiento' => 'No hay productos con fecha de vencimiento.',
    'minimo' => 'No hay productos en stock mínimo.', 'buscar' => 'No se encontraron productos.',
];
$hoy = date('Y-m-d');
$en30 = date('Y-m-d', strtotime('+30 days'));
?>
<?php if ($modo === 'buscar'): ?>
    <form method="get" action="producto_buscar.php" class="panel-caja" autocomplete="off">
        <div class="buscar-panel">
            <input type="search" name="q" maxlength="100" required autofocus
                   placeholder="¿Qué producto estás buscando?" value="<?= e($q) ?>">
        </div>
        <div class="acciones-centro">
            <button type="submit" class="btn btn-celeste">Buscar</button>
        </div>
    </form>
    <?php if ($q !== ''): ?>
        <p class="resultado-busqueda">Resultados para «<strong><?= e($q) ?></strong>»: <?= $total ?> producto(s) encontrado(s).</p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($modo === 'categoria'): ?>
<div class="cat-layout">
    <aside class="cat-panel">
        <h3><span class="mod-tab-icono"><?= $iconos['categorias'] ?></span> Categorías</h3>
        <?php foreach ($categoriasPanel as $c): ?>
            <a href="producto_categoria.php?cat=<?= (int) $c['categoria_id'] ?>" class="<?= (int) $c['categoria_id'] === $cat ? 'activa' : '' ?>">
                <?= e($c['categoria_nombre']) ?> <span class="burbuja"><?= (int) $c['n'] ?></span>
            </a>
        <?php endforeach; ?>
        <?php if (!$categoriasPanel): ?><p class="ayuda" style="padding:12px;">No hay categorías registradas.</p><?php endif; ?>
    </aside>
    <div class="cat-contenido">
<?php endif; ?>

<?php if ($modo === 'categoria' && $cat === 0): ?>
    <div class="vacio-grande">
        <?= $iconos['productos'] ?>
        <h3>Categoría no seleccionada</h3>
        <p>Por favor seleccione una categoría para empezar a buscar productos.</p>
    </div>
<?php elseif ($mostrar): ?>
    <?php if (!$filas): ?>
        <div class="vacio-grande"><p><?= e($mensajesVacios[$modo]) ?></p></div>
    <?php endif; ?>

    <?php foreach ($filas as $p): ?>
        <?php
            $vence = (int) $p['producto_vence'] === 1 && $p['producto_fecha_vencimiento'] !== null;
            $claseVence = '';
            if ($vence && $p['producto_fecha_vencimiento'] < $hoy) { $claseVence = 'texto-rojo'; }
            elseif ($vence && $p['producto_fecha_vencimiento'] <= $en30) { $claseVence = 'texto-naranja'; }
        ?>
        <article class="prod-card">
            <div class="prod-img">
                <?php if ($p['producto_foto'] !== ''): ?>
                    <img src="<?= e($p['producto_foto']) ?>" alt="">
                <?php else: ?>
                    <?= $iconos['productos'] ?>
                <?php endif; ?>
            </div>
            <div class="prod-cuerpo">
                <h3><?= (int) $p['producto_id'] ?> - <?= e(mb_strtoupper($p['producto_nombre'])) ?></h3>
                <div class="prod-datos">
                    <div>Código de barras: <span><?= e($p['producto_codigo']) ?></span></div>
                    <div>SKU: <span><?= e($p['producto_sku']) ?></span></div>
                    <div>Precio: <span><?= soles($p['producto_precio_venta']) ?></span>
                        <?php if ((int) $p['producto_descuento'] > 0): ?>
                            <em class="descuento"><?= (int) $p['producto_descuento'] ?>% de descuento</em>
                        <?php endif; ?>
                    </div>
                    <div>Estado: <span><?= e($p['producto_estado']) ?></span></div>
                    <div class="<?= (int) $p['producto_stock_total'] <= (int) $p['producto_stock_minimo'] ? 'texto-rojo' : '' ?>">
                        Disponibles: <span><?= (int) $p['producto_stock_total'] ?></span></div>
                    <div>Vendidos: <span><?= (int) $p['vendidos'] ?></span></div>
                    <div class="<?= $claseVence ?>">Vencimiento: <span><?= $vence ? e(fecha_pe($p['producto_fecha_vencimiento'])) : 'No tiene' ?></span></div>
                    <div>Categoría: <span><?= e($p['categoria_nombre']) ?></span></div>
                </div>
                <div class="prod-opciones">
                    <strong>Opciones:</strong>
                    <a href="producto_detalle.php?id=<?= (int) $p['producto_id'] ?>" class="btn btn-gris btn-chico">Detalle</a>
                    <a href="producto_foto.php?id=<?= (int) $p['producto_id'] ?>" class="btn btn-gris btn-chico">Imagen</a>
                    <a href="producto_editar.php?id=<?= (int) $p['producto_id'] ?>" class="btn btn-celeste btn-chico">Actualizar</a>
                    <form method="post" action="producto_eliminar.php" style="display:inline;"
                          onsubmit="return confirm('¿Eliminar este producto? Esta acción no se puede deshacer.');">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="id" value="<?= (int) $p['producto_id'] ?>">
                        <button type="submit" class="btn btn-rojo btn-chico">Eliminar</button>
                    </form>
                </div>
            </div>
        </article>
    <?php endforeach; ?>

    <?php if ($total > 0): ?>
        <p class="ayuda" style="text-align:right;">
            Mostrando productos <?= $offset + 1 ?> al <?= $offset + count($filas) ?> de un total de <?= $total ?>
        </p>
        <?= nav_paginas($pagina, $paginas, $base, ['q' => $q, 'cat' => $cat ?: '']) ?>
    <?php endif; ?>
<?php endif; ?>

<?php if ($modo === 'categoria'): ?>
    </div>
</div>
<?php endif; ?>
