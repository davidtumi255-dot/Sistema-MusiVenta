<?php
// Encabezado de los módulos: ícono + título, descripción y pestañas.
// Espera: $mod (cajas | categorias | proveedores | compras | usuarios | clientes | productos) y $tab (clave de la pestaña activa).
// Opcional: $tituloPestana para cambiar el título mostrado (por ejemplo "Actualizar caja").
$MODS = [
    'cajas' => [
        'desc' => 'En el módulo CAJA usted podrá registrar cajas de ventas en el sistema para poder realizar ventas, además podrá actualizar los datos de las cajas de venta, realizar búsquedas de cajas o eliminarlas si lo desea.',
        'tabs' => ['nuevo' => ['Nueva caja', 'caja_nueva.php'], 'lista' => ['Lista de cajas', 'caja_lista.php'], 'buscar' => ['Buscar caja', 'caja_buscar.php']],
    ],
    'categorias' => [
        'desc' => 'En el módulo CATEGORÍA usted podrá registrar las categorías que servirán para agregar productos y también podrá ver los productos que pertenecen a una categoría determinada. Además de lo antes mencionado, puede actualizar los datos de las categorías, realizar búsquedas de categorías o eliminarlas si así lo desea.',
        'tabs' => ['nuevo' => ['Nueva categoría', 'categoria_nueva.php'], 'lista' => ['Lista de categorías', 'categoria_lista.php'], 'buscar' => ['Buscar categoría', 'categoria_buscar.php']],
    ],
    'proveedores' => [
        'desc' => 'En el módulo PROVEEDORES usted podrá registrar los proveedores de productos a los cuales usted les compra productos o mercancía. Además, podrá actualizar los datos de los proveedores, ver todos los proveedores registrados en el sistema, buscar proveedores en el sistema o eliminarlos si así lo desea.',
        'tabs' => ['nuevo' => ['Nuevo proveedor', 'proveedor_nuevo.php'], 'lista' => ['Lista de proveedores', 'proveedor_lista.php'], 'buscar' => ['Buscar proveedor', 'proveedor_buscar.php']],
    ],
    'compras' => [
        'desc' => 'En el módulo COMPRAS usted podrá registrar compras de productos ya sea nuevos o ya registrados en sistema. También puede ver la lista de todas las compras realizadas, buscar compras y ver información más detallada de cada compra.',
        'tabs' => ['nuevo' => ['Nueva compra', 'compra_nueva.php'], 'lista' => ['Compras realizadas', 'compra_lista.php'], 'buscar' => ['Buscar compra', 'compra_buscar.php']],
    ],
    'usuarios' => [
        'desc' => 'En el módulo USUARIO podrá registrar nuevos usuarios en el sistema ya sea un administrador o un cajero, también podrá ver la lista de usuarios registrados, buscar usuarios en el sistema, actualizar datos de otros usuarios y los suyos.',
        'tabs' => ['nuevo' => ['Nuevo usuario', 'usuario_nuevo.php'], 'lista' => ['Lista de usuarios', 'usuario_lista.php'], 'buscar' => ['Buscar usuario', 'usuario_buscar.php']],
    ],
    'clientes' => [
        'desc' => 'En el módulo CLIENTE podrá registrar en el sistema los datos de sus clientes más frecuentes para realizar ventas, además podrá realizar búsquedas de clientes, actualizar datos de sus clientes o eliminarlos si así lo desea.',
        'tabs' => ['nuevo' => ['Nuevo cliente', 'cliente_nuevo.php'], 'lista' => ['Lista de clientes', 'cliente_lista.php'], 'buscar' => ['Buscar cliente', 'cliente_buscar.php']],
    ],
    'productos' => [
        'desc' => 'En el módulo PRODUCTOS podrá agregar nuevos productos al sistema, actualizar los datos y la imagen de los productos, eliminarlos, buscar productos en el sistema, ver todos los productos en almacén, ver los productos más vendidos, los que están por vencer o en stock mínimo y filtrar productos por categoría.',
        'tabs' => [
            'nuevo'       => ['Nuevo producto', 'producto_nuevo.php'],
            'almacen'     => ['Productos en almacén', 'producto_lista.php'],
            'vendidos'    => ['Productos más vendidos', 'producto_vendidos.php'],
            'categoria'   => ['Productos por categoría', 'producto_categoria.php'],
            'vencimiento' => ['Productos por vencimiento', 'producto_vencimiento.php'],
            'minimo'      => ['Productos en stock mínimo', 'producto_minimo.php'],
            'buscar'      => ['Buscar productos', 'producto_buscar.php'],
        ],
    ],
    'ventas' => [
        'desc' => 'En el módulo VENTAS podrá realizar ventas de productos: puede usar un lector de código de barras o hacerlo de forma manual digitando el código del producto. También puede ver las ventas realizadas, cobrar las ventas al crédito pendientes, anular ventas y buscar ventas en el sistema.',
        'tabs' => [
            'vnueva'      => ['Nueva venta', 'venta_nueva.php'],
            'vmayoreo'    => ['Nueva venta (Mayoreo)', 'venta_mayoreo.php'],
            'vrealizadas' => ['Lista de ventas realizadas', 'venta_lista.php'],
            'vcontado'    => ['Lista de ventas al contado', 'venta_contado.php'],
            'vcredito'    => ['Lista de ventas al crédito', 'venta_credito.php'],
            'vpendientes' => ['Ventas al crédito (pendientes)', 'venta_pendientes.php'],
            'vanuladas'   => ['Ventas anuladas', 'venta_anuladas.php'],
            'vfecha'      => ['Buscar venta (Fecha)', 'venta_buscar_fecha.php'],
            'vcodigo'     => ['Buscar venta (Código)', 'venta_buscar_codigo.php'],
        ],
    ],
    'cotizaciones' => [
        'desc' => 'En el módulo COTIZACIONES podrá registrar las cotizaciones que les hace a sus clientes, también podrá buscar las cotizaciones que ha realizado anteriormente para imprimirlas o revisarlas, y convertirlas en una venta.',
        'tabs' => [
            'cnueva'      => ['Nueva cotización', 'cotizacion_nueva.php'],
            'cmayoreo'    => ['Cotización por mayoreo', 'cotizacion_mayoreo.php'],
            'crealizadas' => ['Cotizaciones realizadas', 'cotizacion_lista.php'],
            'cfecha'      => ['Buscar cotización (Fecha)', 'cotizacion_buscar_fecha.php'],
            'ccodigo'     => ['Buscar cotización (Código)', 'cotizacion_buscar_codigo.php'],
        ],
    ],
    'movimientos' => [
        'desc' => 'En el módulo MOVIMIENTOS usted puede realizar, buscar y ver todos los movimientos de efectivo realizados en las cajas de ventas. Los movimientos de "Entrada de efectivo" son aquellos donde se ingresa dinero a las cajas de ventas. Los movimientos de "Retiro de efectivo" son aquellos donde se extrae el dinero de las cajas de ventas.',
        'tabs' => [
            'nuevo'   => ['Nuevo movimiento', 'movimiento_nuevo.php'],
            'lista'   => ['Movimientos realizados', 'movimiento_lista.php'],
            'mfecha'  => ['Buscar movimientos (Fecha)', 'movimiento_buscar_fecha.php'],
            'mcaja'   => ['Buscar movimientos (Caja)', 'movimiento_buscar_caja.php'],
        ],
    ],
    'devoluciones' => [
        'desc' => 'En el módulo DEVOLUCIONES podrá ver el listado de todas las devoluciones de compras y ventas realizadas. Además, podrá buscar devoluciones por fecha.',
        'tabs' => [
            'dlista'  => ['Devoluciones realizadas', 'devolucion_lista.php'],
            'dbuscar' => ['Buscar devoluciones', 'devolucion_buscar.php'],
        ],
    ],
    'kardex' => [
        'desc' => 'En el módulo KARDEX puede ver los movimientos y costos de entradas - salidas de productos. Además, puede ver información detallada de los movimientos específicos de un producto por cada mes.',
        'tabs' => [
            'kgeneral'  => ['Kardex general', 'kardex_general.php'],
            'kbuscar'   => ['Buscar kardex', 'kardex_buscar.php'],
            'kproducto' => ['Kardex por producto', 'kardex_producto.php'],
        ],
    ],
    'reportes' => [
        'desc' => 'En el módulo REPORTES podrá ver, generar e imprimir reportes de ventas, movimientos e inventario en formato PDF.',
        'tabs' => [
            'rgeneral'       => ['Reporte general de ventas', 'reporte_general.php'],
            'rhistorial'     => ['Reporte historial ventas', 'reporte_historial.php'],
            'rusuarios'      => ['Reportes de usuarios', 'reporte_usuarios.php'],
            'rclientes'      => ['Reportes de clientes', 'reporte_clientes.php'],
            'rcajas'         => ['Reportes de cajas', 'reporte_cajas.php'],
            'rcajasusuarios' => ['Reporte de cajas & usuarios', 'reporte_cajas_usuarios.php'],
            'rinventario'    => ['Reportes de inventario', 'reporte_inventario.php'],
            'rcosto'         => ['Reportes costo de inventario', 'reporte_costo.php'],
        ],
    ],
    'empresa' => [
        'desc' => 'En el módulo EMPRESA usted puede registrar los datos de su compañía, negocio u organización. Una vez que registre los datos de su empresa solo podrá actualizarlos en caso quiera cambiar algún dato, ya no será necesario registrarlos nuevamente.',
        'tabs' => ['datos' => ['Datos de la empresa', 'empresa.php']],
    ],
    'cuenta' => [
        'desc' => 'En este módulo puede actualizar los datos de su cuenta: información personal, configuración del lector de código de barras, usuario, contraseña y avatar.',
        'tabs' => ['cuenta' => ['Actualizar cuenta', 'cuenta.php']],
    ],
];
$cfg = $MODS[$mod];

// Íconos pequeños de las pestañas
$svgPeq = fn(string $c) => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $c . '</svg>';
$extra = [
    'caja'        => $svgPeq('<path d="M3 8l9-4 9 4v2H3zM4 11h16v9a1 1 0 01-1 1H5a1 1 0 01-1-1z"/>'),
    'fuego'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3c1 3 5 5 5 10a5 5 0 01-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-6 1-9z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/></svg>',
    'reloj'       => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12a8 8 0 108-8H8M8 1.5L4.5 4 8 6.5M12 8v4.5l3 2" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>',
    'cronometro'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="14" r="7.5" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M12 10v4.5l2.5 1.5M9.5 3h5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>',
    'carrito'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 4h3l2.4 10.5h10.3l2.1-7.8H7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9.5" cy="19" r="1.8" fill="currentColor"/><circle cx="17" cy="19" r="1.8" fill="currentColor"/><path d="M12.6 7.2v4.4M10.4 9.4h4.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    'paracaidas'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5c-5 0-8.5 3.6-8.5 8h17c0-4.4-3.5-8-8.5-8z" fill="currentColor"/><path d="M4 11.5l6.5 7.5M20 11.5L13.5 19M12 11.5V19" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><rect x="9.5" y="19" width="5" height="3" rx="1" fill="currentColor"/></svg>',
    'monedas'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="12" cy="5.5" rx="7.5" ry="3" fill="currentColor"/><path d="M4.5 9c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v3c0 1.7-3.4 3-7.5 3s-7.5-1.3-7.5-3zM4.5 14.5c0 1.7 3.4 3 7.5 3s7.5-1.3 7.5-3v3c0 1.7-3.4 3-7.5 3s-7.5-1.3-7.5-3z" fill="currentColor"/></svg>',
    'billete'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2" fill="currentColor"/><circle cx="12" cy="12" r="3.2" fill="none" stroke="#f4f4f4" stroke-width="1.8"/></svg>',
    'tarjeta'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2" fill="currentColor"/><path d="M2 9.5h20" stroke="#f4f4f4" stroke-width="2"/><rect x="5" y="13.5" width="6" height="2" rx="1" fill="#f4f4f4"/></svg>',
    'pendiente'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M14.5 9c-.4-1-1.4-1.5-2.5-1.5-1.5 0-2.5.8-2.5 2 0 3 5.2 1.5 5.2 4.2 0 1.2-1.1 2-2.7 2-1.2 0-2.2-.6-2.6-1.7M12 6v1.5M12 16.5V18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
    'anulada'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M8.5 8.5l7 7M15.5 8.5l-7 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>',
    'buscar_s'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="10" r="6.8" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M15.2 15.2L21 21" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/><text x="10" y="13.2" font-size="8.5" font-weight="700" text-anchor="middle" fill="currentColor" font-family="Arial,sans-serif">$</text></svg>',
    'doc_mayoreo' => $svgPeq('<path fill-rule="evenodd" d="M6 2h8l6 6v14H6zM13 3.5V9h5.5z"/><path d="M9 17c1.5-2 2.5 1 4 0s2-1.5 3-.5" stroke="#f4f4f4" stroke-width="1.4" fill="none"/>'),
    'persona'     => $svgPeq('<circle cx="12" cy="7.5" r="4"/><path d="M4 21c0-5 3.5-8 8-8s8 3 8 8z"/>'),
];
$iconoTab = [
    'nuevo'       => $mod === 'productos' ? $extra['caja'] : (in_array($mod, ['usuarios', 'clientes'], true) ? $extra['persona'] : $iconos[$mod]),
    'lista'       => $ic['lista'] ?? '',
    'buscar'      => $ic['buscar'] ?? '',
    'almacen'     => $iconos['productos'],
    'vendidos'    => $extra['fuego'],
    'categoria'   => $iconos['categorias'],
    'vencimiento' => $extra['reloj'],
    'minimo'      => $extra['cronometro'],
    'vnueva'      => $extra['carrito'],
    'vmayoreo'    => $extra['paracaidas'],
    'vrealizadas' => $extra['monedas'],
    'vcontado'    => $extra['billete'],
    'vcredito'    => $extra['tarjeta'],
    'vpendientes' => $extra['pendiente'],
    'vanuladas'   => $extra['anulada'],
    'vfecha'      => $extra['buscar_s'],
    'vcodigo'     => $extra['buscar_s'],
    'cnueva'      => $ic['doc'] ?? '',
    'cmayoreo'    => $extra['doc_mayoreo'],
    'crealizadas' => $ic['lista'] ?? '',
    'cfecha'      => $extra['buscar_s'],
    'ccodigo'     => $extra['buscar_s'],
    'datos'       => $extra['caja'],
    'cuenta'      => $extra['persona'],
    'mfecha'      => $extra['buscar_s'],
    'mcaja'       => $extra['buscar_s'],
    'dlista'      => $iconos['devoluciones'],
    'dbuscar'     => $extra['carrito'],
    'kgeneral'    => $iconos['kardex'],
    'kbuscar'     => $ic['buscar'] ?? '',
    'kproducto'   => $extra['carrito'],
    'rgeneral'    => $iconos['reportes'],
    'rhistorial'  => $iconos['reportes'],
    'rusuarios'   => $iconos['usuarios'],
    'rclientes'   => $iconos['clientes'],
    'rcajas'      => $iconos['cajas'],
    'rcajasusuarios' => $iconos['reportes'],
    'rinventario' => $iconos['productos'],
    'rcosto'      => $iconos['kardex'],
];
$tituloMostrado = $tituloPestana ?? $cfg['tabs'][$tab][0];
?>
        <div class="mod-cabecera">
            <h1 class="mod-titulo"><span class="mod-icono"><?= $iconoTab[$tab] ?></span><?= e(mb_strtoupper($tituloMostrado)) ?></h1>
            <p class="mod-desc"><?= e($cfg['desc']) ?></p>
        </div>
        <nav class="mod-tabs">
            <?php foreach ($cfg['tabs'] as $clave => [$texto, $enlace]): ?>
                <a href="<?= e($enlace) ?>" class="<?= $clave === $tab ? 'activa' : '' ?>">
                    <span class="mod-tab-icono"><?= $iconoTab[$clave] ?></span><?= e(mb_strtoupper($texto)) ?>
                </a>
            <?php endforeach; ?>
        </nav>
