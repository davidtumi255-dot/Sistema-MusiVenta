<?php
// Dashboard del cliente: atajos a sus módulos (lo incluye panel.php cuando entra un cliente)
require_once __DIR__ . '/tienda_inicio.php';
$titulo = 'Dashboard';
$activo = 'dashboard';
require __DIR__ . '/tienda_cabecera.php';

$uid = (int) $_SESSION['usuario_id'];
$st = $pdo->prepare('SELECT COUNT(*) FROM venta WHERE usuario_id = ?');
$st->execute([$uid]);
$nCompras = (int) $st->fetchColumn();
$st = $pdo->prepare("SELECT COUNT(*) FROM devolucion d INNER JOIN venta v ON v.venta_id = d.venta_id WHERE v.usuario_id = ? AND d.devolucion_tipo = 'Devolución de venta'");
$st->execute([$uid]);
$nDevoluciones = (int) $st->fetchColumn();
$nProductos = (int) $pdo->query("SELECT COUNT(*) FROM producto p INNER JOIN categoria c ON c.categoria_id = p.categoria_id WHERE p.producto_estado = 'Habilitado' AND c.categoria_estado = 'Habilitada'")->fetchColumn();
$nCategorias = (int) $pdo->query("SELECT COUNT(*) FROM categoria WHERE categoria_estado = 'Habilitada'")->fetchColumn();

// [icono, título, enlace, texto del contador]
$modulos = [
    ['productos',    'Productos',    'tienda.php',              $nProductos . ' Disponibles'],
    ['categorias',   'Categorías',   'tienda_categorias.php',   $nCategorias . ' Categorías'],
    ['ventas',       'Carrito',      'tienda_carrito.php',      carrito_unidades() . ' en el carrito'],
    ['compras',      'Mis compras',  'tienda_compras.php',      $nCompras . ' Realizadas'],
    ['devoluciones', 'Devoluciones', 'tienda_devoluciones.php', $nDevoluciones . ' Realizadas'],
];
?>
        <h1 class="titulo-dashboard">
            <img src="img/sistema.png" alt="" class="titulo-logo"> DASHBOARD
        </h1>
        <p>
            ¡Bienvenido <strong><?= e($_SESSION['nombre']) ?></strong>!
            Desde aquí puede ver los productos y categorías, comprar y hacer devoluciones.
        </p>

        <section class="modulos">
            <?php foreach ($modulos as [$clave, $nombre, $url, $texto]): ?>
                <a class="modulo" href="<?= e($url) ?>">
                    <div class="modulo-titulo"><?= e($nombre) ?></div>
                    <div class="modulo-cuerpo">
                        <?= $iconos[$clave] ?>
                        <span class="contador"><?= e($texto) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </section>
<?php require __DIR__ . '/../php1/pie.php'; ?>
