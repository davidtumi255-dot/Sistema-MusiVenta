<?php
require __DIR__ . '/../php1/inicio.php';

$categorias  = $pdo->query("SELECT categoria_id, categoria_nombre FROM categoria WHERE categoria_estado = 'Habilitada' ORDER BY categoria_nombre")->fetchAll();
$proveedores = $pdo->query("SELECT proveedor_id, proveedor_nombre FROM proveedor WHERE proveedor_estado = 'Habilitado' ORDER BY proveedor_nombre")->fetchAll();

$d = [
    'codigo' => trim($_GET['codigo'] ?? ''), 'sku' => '', 'nombre' => '', 'stock' => '0', 'stock_minimo' => '5',
    'unidad' => '', 'precio_compra' => '0.00', 'precio_venta' => '0.00', 'precio_mayoreo' => '0.00',
    'descuento' => '0', 'marca' => '', 'modelo' => '', 'color' => '', 'vence' => '0', 'fecha_venc' => '',
    'garantia_unidad' => 'N/A', 'garantia' => '0', 'estado' => 'Habilitado', 'proveedor_id' => '', 'categoria_id' => '',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_producto($pdo, $_POST);

    $foto = null;
    if (!$errores) {
        $foto = guardar_foto($_FILES['foto'] ?? [], $errFoto);
        if ($errFoto) {
            $errores[] = $errFoto;
        }
    }

    if (!$errores) {
        try {
            $pdo->prepare(
                'INSERT INTO producto
                 (producto_codigo, producto_sku, producto_nombre, producto_stock_total, producto_stock_minimo,
                  producto_tipo_unidad, producto_precio_compra, producto_precio_venta, producto_precio_mayoreo,
                  producto_descuento, producto_marca, producto_modelo, producto_color, producto_vence,
                  producto_fecha_vencimiento, producto_garantia_unidad, producto_garantia, producto_estado,
                  producto_foto, proveedor_id, categoria_id)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                $d['codigo'], $d['sku'], $d['nombre'], (int) $d['stock'], (int) $d['stock_minimo'],
                $d['unidad'], $d['precio_compra'], $d['precio_venta'], $d['precio_mayoreo'],
                (int) $d['descuento'], $d['marca'], $d['modelo'], $d['color'], (int) $d['vence'],
                $d['vence'] === '1' ? $d['fecha_venc'] : null, $d['garantia_unidad'], (int) $d['garantia'], $d['estado'],
                $foto ?? '', (int) $d['proveedor_id'], (int) $d['categoria_id'],
            ]);
            flash('ok', 'Producto registrado correctamente.');
            ir('producto_lista.php');
        } catch (PDOException $ex) {
            borrar_foto($foto);
            $errores[] = 'No se pudo guardar el producto. Intente de nuevo.';
        }
    }
}

$titulo = 'Nuevo producto';
$activo = 'productos';
$mod = 'productos';
$tab = 'nuevo';
$esNuevo = true;
$textoBoton = 'Guardar';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/producto_form.php';
require __DIR__ . '/../php1/pie.php';
