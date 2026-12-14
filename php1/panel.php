<?php
// Los clientes ven su propio dashboard (solo sus módulos); el personal ve el del sistema
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (($_SESSION['cargo'] ?? '') === 'Cliente') {
    require __DIR__ . '/../php2/tienda_panel.php';
    exit;
}
$titulo = 'Dashboard';
$activo = 'dashboard';
require __DIR__ . '/cabecera.php';

// Cuenta los registros de una tabla (devuelve null si la tabla no existe todavía)
function contar(PDO $pdo, string $tabla): ?int {
    try {
        return (int) $pdo->query("SELECT COUNT(*) FROM `$tabla`")->fetchColumn();
    } catch (PDOException $e) {
        return null;
    }
}

// [icono, título, tabla de la BD (o null si no muestra contador), género del contador]
$modulos = [
    ['cajas',        'Cajas',        'caja',      'a'],
    ['proveedores',  'Proveedores',  'proveedor', 'o'],
    ['categorias',   'Categorías',   'categoria', 'a'],
    ['usuarios',     'Usuarios',     'usuario',   'o'],
    ['productos',    'Productos',    'producto',  'o'],
    ['clientes',     'Clientes',     'cliente',   'o'],
    ['movimientos',  'Movimientos',  'movimiento', 'o'],
    ['ventas',       'Ventas',       'venta',      'a'],
    ['cotizaciones', 'Cotizaciones', 'cotizacion', 'a'],
    ['devoluciones', 'Devoluciones', 'devolucion', 'a'],
    ['compras',      'Compras',      'compra',    'a'],
    ['kardex',       'Kardex',       null, ''],
    ['reportes',     'Reportes',     null, ''],
];

// Páginas ya disponibles (el resto queda con "#" por ahora)
$enlaces = [
    'productos' => 'producto_lista.php', 'cajas' => 'caja_lista.php', 'categorias' => 'categoria_lista.php',
    'proveedores' => 'proveedor_lista.php', 'compras' => 'compra_lista.php',
    'usuarios' => 'usuario_lista.php', 'clientes' => 'cliente_lista.php',
    'ventas' => 'venta_lista.php', 'cotizaciones' => 'cotizacion_lista.php',
    'movimientos' => 'movimiento_lista.php', 'devoluciones' => 'devolucion_lista.php',
    'kardex' => 'kardex_general.php', 'reportes' => 'reporte_general.php',
];
?>
        <h1 class="titulo-dashboard">
            <img src="img/sistema.png" alt="" class="titulo-logo"> DASHBOARD
        </h1>
        <p>
            ¡Bienvenido <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong>!
            Este es el panel principal del sistema, acá podrá encontrar atajos para acceder
            a los distintos listados de cada módulo del sistema.
        </p>

        <section class="modulos">
            <?php foreach ($modulos as [$clave, $nombre, $tabla, $genero]): ?>
                <a class="modulo" href="<?= $enlaces[$clave] ?? '#' ?>">
                    <div class="modulo-titulo"><?= htmlspecialchars($nombre) ?></div>
                    <div class="modulo-cuerpo">
                        <?= $iconos[$clave] ?>
                        <?php if ($tabla !== null): ?>
                            <?php $n = contar($pdo, $tabla); ?>
                            <?php if ($n === null): ?>
                                <span class="contador pronto">Próximamente</span>
                            <?php else: ?>
                                <span class="contador"><?= $n ?> Registrad<?= $genero . ($n === 1 ? '' : 's') ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </section>
<?php require __DIR__ . '/pie.php'; ?>
