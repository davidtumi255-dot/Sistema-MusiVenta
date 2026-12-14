<?php
// Menú lateral del sistema (lo incluye cabecera.php)
$activo = $activo ?? 'dashboard';

// Iconos pequeños para los submenús
$ic = [
    'nuevo'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12 2a10 10 0 100 20 10 10 0 000-20zM11 7h2v4h4v2h-4v4h-2v-4H7v-2h4z"/></svg>',
    'lista'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M9 2h6v3h4a1 1 0 011 1v15a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1h4zm1.5 1.5v2h3v-2zM7 10h10v1.5H7zm0 3.5h10V15H7zm0 3.5h7v1.5H7z"/></svg>',
    'buscar' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6.5" fill="none" stroke="currentColor" stroke-width="2.8"/><path d="M15 15l6 6" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/></svg>',
    'doc'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M6 2h8l6 6v14H6zM13 3.5V9h5.5zM9 13h8v1.6H9zm0 3.6h8v1.6H9z"/></svg>',
];

// [clave del icono, título, [[texto, icono], ...]]
$menu = [
    ['cajas', 'Cajas', [['Nueva caja','nuevo','caja_nueva.php'], ['Lista de cajas','lista','caja_lista.php'], ['Buscar caja','buscar','caja_buscar.php']]],
    ['categorias', 'Categorías', [['Nueva categoría','nuevo','categoria_nueva.php'], ['Lista de categorías','lista','categoria_lista.php'], ['Buscar categoría','buscar','categoria_buscar.php']]],
    ['proveedores', 'Proveedores', [['Nuevo proveedor','nuevo','proveedor_nuevo.php'], ['Lista de proveedores','lista','proveedor_lista.php'], ['Buscar proveedor','buscar','proveedor_buscar.php']]],
    ['usuarios', 'Usuarios', [['Nuevo usuario','nuevo','usuario_nuevo.php'], ['Lista de usuarios','lista','usuario_lista.php'], ['Buscar usuario','buscar','usuario_buscar.php']]],
    ['clientes', 'Clientes', [['Nuevo cliente','nuevo','cliente_nuevo.php'], ['Lista de clientes','lista','cliente_lista.php'], ['Buscar cliente','buscar','cliente_buscar.php']]],
    ['productos', 'Productos', [
        ['Nuevo producto','nuevo','producto_nuevo.php'], ['Productos en almacén','lista','producto_lista.php'],
        ['Productos más vendidos','lista','producto_vendidos.php'], ['Productos por categoría','lista','producto_categoria.php'],
        ['Productos por vencimiento','lista','producto_vencimiento.php'], ['Productos en stock mínimo','lista','producto_minimo.php'],
        ['Buscar productos','buscar','producto_buscar.php']]],
    ['ventas', 'Ventas', [
        ['Nueva venta','nuevo','venta_nueva.php'], ['Nueva venta (Mayoreo)','nuevo','venta_mayoreo.php'],
        ['Lista de ventas realizadas','lista','venta_lista.php'], ['Lista de ventas al contado','lista','venta_contado.php'],
        ['Lista de ventas al crédito','lista','venta_credito.php'], ['Ventas al crédito (pendientes)','lista','venta_pendientes.php'],
        ['Ventas anuladas','lista','venta_anuladas.php'], ['Buscar venta (Fecha)','buscar','venta_buscar_fecha.php'],
        ['Buscar venta (Código)','buscar','venta_buscar_codigo.php']]],
    ['cotizaciones', 'Cotizaciones', [
        ['Nueva cotización','nuevo','cotizacion_nueva.php'], ['Cotización por mayoreo','nuevo','cotizacion_mayoreo.php'],
        ['Cotizaciones realizadas','lista','cotizacion_lista.php'], ['Buscar cotización (Fecha)','buscar','cotizacion_buscar_fecha.php'],
        ['Buscar cotización (Código)','buscar','cotizacion_buscar_codigo.php']]],
    ['movimientos', 'Movimientos en cajas', [
        ['Nuevo movimiento','nuevo','movimiento_nuevo.php'], ['Movimientos realizados','lista','movimiento_lista.php'],
        ['Buscar movimientos (Fecha)','buscar','movimiento_buscar_fecha.php'], ['Buscar movimientos (Caja)','buscar','movimiento_buscar_caja.php']]],
    ['compras', 'Compras', [['Nueva compra','nuevo','compra_nueva.php'], ['Compras realizadas','lista','compra_lista.php'], ['Buscar compra','buscar','compra_buscar.php']]],
    ['devoluciones', 'Devoluciones', [['Devoluciones realizadas','lista','devolucion_lista.php'], ['Buscar devoluciones','buscar','devolucion_buscar.php']]],
    ['kardex', 'Kardex', [['Kardex general','lista','kardex_general.php'], ['Buscar kardex','buscar','kardex_buscar.php'], ['Kardex por producto','lista','kardex_producto.php']]],
    ['reportes', 'Reportes', [
        ['Reporte general de ventas','doc','reporte_general.php'], ['Reporte historial ventas','doc','reporte_historial.php'], ['Reportes de usuarios','doc','reporte_usuarios.php'],
        ['Reportes de clientes','doc','reporte_clientes.php'], ['Reportes de cajas','doc','reporte_cajas.php'], ['Reporte de cajas & usuarios','doc','reporte_cajas_usuarios.php'],
        ['Reportes de inventario','doc','reporte_inventario.php'], ['Reportes costo de inventario','doc','reporte_costo.php']]],
    ['config', 'Configuraciones', [['Datos de la empresa','doc','empresa.php'], ['Actualizar cuenta','doc','cuenta.php']]],
];

// El cliente solo ve sus módulos
if (($_SESSION['cargo'] ?? '') === 'Cliente') {
    $menu = [
        ['productos', 'Productos', [['Ver productos', 'lista', 'tienda.php']]],
        ['categorias', 'Categorías', [['Ver categorías', 'lista', 'tienda_categorias.php']]],
        ['ventas', 'Comprar', [['Mi carrito (' . carrito_unidades() . ')', 'nuevo', 'tienda_carrito.php'], ['Mis compras', 'lista', 'tienda_compras.php']]],
        ['devoluciones', 'Devoluciones', [['Mis devoluciones', 'lista', 'tienda_devoluciones.php']]],
    ];
}

$flecha = '<svg class="flecha" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 15l6-6 6 6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>
<aside class="sidebar" id="sidebar">
    <a class="marca" href="panel.php"><img src="img/logo_transparente.png" alt="MusiVenta"></a>
    <div class="perfil">
        <div class="avatar"><img src="<?= e(!empty($_SESSION['foto']) ? $_SESSION['foto'] : 'img/sistema.png') ?>" alt="Usuario"></div>
        <div class="perfil-datos">
            <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>
            <span><?= htmlspecialchars(($_SESSION['cargo'] ?? '') === 'Cliente' ? 'Cliente' : $_SESSION['caja']) ?></span>
        </div>
    </div>

    <nav class="menu">
        <div class="menu-etiqueta">Menú</div>
        <a class="menu-cab <?= $activo === 'dashboard' ? 'activo' : '' ?>" href="panel.php">
            <?= $iconos['dashboard'] ?><span>Dashboard</span>
        </a>

        <?php foreach ($menu as [$clave, $titulo, $subs]): ?>
            <div class="menu-grupo <?= $activo === $clave ? 'abierto' : '' ?>">
                <button type="button" class="menu-cab">
                    <?= $iconos[$clave] ?><span><?= htmlspecialchars($titulo) ?></span><?= $flecha ?>
                </button>
                <ul class="submenu">
                    <?php foreach ($subs as $sub): ?>
                        <li><a href="<?= htmlspecialchars($sub[2] ?? '#') ?>"><?= $ic[$sub[1]] ?><?= htmlspecialchars($sub[0]) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>

        <div class="menu-salir">
            <div class="menu-etiqueta">General</div>
            <a class="menu-cab" href="logout.php">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/></svg>
                <span>Cerrar sesión</span>
            </a>
        </div>
    </nav>
</aside>
