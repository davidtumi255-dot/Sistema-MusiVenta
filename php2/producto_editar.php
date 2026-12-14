<?php
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM producto WHERE producto_id = ?');
$st->execute([$id]);
$producto = $st->fetch();
if (!$producto) {
    flash('error', 'El producto no existe.');
    ir('producto_lista.php');
}

// Categorías y proveedores habilitados (más el que ya tiene el producto)
$st = $pdo->prepare("SELECT categoria_id, categoria_nombre FROM categoria WHERE categoria_estado = 'Habilitada' OR categoria_id = ? ORDER BY categoria_nombre");
$st->execute([$producto['categoria_id']]);
$categorias = $st->fetchAll();
$st = $pdo->prepare("SELECT proveedor_id, proveedor_nombre FROM proveedor WHERE proveedor_estado = 'Habilitado' OR proveedor_id = ? ORDER BY proveedor_nombre");
$st->execute([$producto['proveedor_id']]);
$proveedores = $st->fetchAll();

$d = [
    'codigo'          => $producto['producto_codigo'],
    'sku'             => $producto['producto_sku'],
    'nombre'          => $producto['producto_nombre'],
    'stock'           => (string) $producto['producto_stock_total'],
    'stock_minimo'    => (string) $producto['producto_stock_minimo'],
    'unidad'          => $producto['producto_tipo_unidad'],
    'precio_compra'   => $producto['producto_precio_compra'],
    'precio_venta'    => $producto['producto_precio_venta'],
    'precio_mayoreo'  => $producto['producto_precio_mayoreo'],
    'descuento'       => (string) $producto['producto_descuento'],
    'marca'           => $producto['producto_marca'],
    'modelo'          => $producto['producto_modelo'],
    'color'           => $producto['producto_color'],
    'vence'           => (string) (int) $producto['producto_vence'],
    'fecha_venc'      => (string) $producto['producto_fecha_vencimiento'],
    'garantia_unidad' => $producto['producto_garantia_unidad'],
    'garantia'        => (string) $producto['producto_garantia'],
    'estado'          => $producto['producto_estado'],
    'proveedor_id'    => (string) $producto['proveedor_id'],
    'categoria_id'    => (string) $producto['categoria_id'],
];
$fotoActual = $producto['producto_foto'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_producto($pdo, $_POST, $id);

    $nuevaFoto = null;
    if (!$errores) {
        $nuevaFoto = guardar_foto($_FILES['foto'] ?? [], $errFoto);
        if ($errFoto) {
            $errores[] = $errFoto;
        }
    }

    if (!$errores) {
        try {
            $pdo->prepare(
                'UPDATE producto SET
                    producto_codigo = ?, producto_sku = ?, producto_nombre = ?, producto_stock_total = ?,
                    producto_stock_minimo = ?, producto_tipo_unidad = ?, producto_precio_compra = ?,
                    producto_precio_venta = ?, producto_precio_mayoreo = ?, producto_descuento = ?,
                    producto_marca = ?, producto_modelo = ?, producto_color = ?, producto_vence = ?,
                    producto_fecha_vencimiento = ?, producto_garantia_unidad = ?, producto_garantia = ?,
                    producto_estado = ?, producto_foto = ?, proveedor_id = ?, categoria_id = ?
                 WHERE producto_id = ?'
            )->execute([
                $d['codigo'], $d['sku'], $d['nombre'], (int) $d['stock'], (int) $d['stock_minimo'],
                $d['unidad'], $d['precio_compra'], $d['precio_venta'], $d['precio_mayoreo'],
                (int) $d['descuento'], $d['marca'], $d['modelo'], $d['color'], (int) $d['vence'],
                $d['vence'] === '1' ? $d['fecha_venc'] : null, $d['garantia_unidad'], (int) $d['garantia'],
                $d['estado'], $nuevaFoto ?? $fotoActual, (int) $d['proveedor_id'], (int) $d['categoria_id'], $id,
            ]);
            if ($nuevaFoto) {
                borrar_foto($fotoActual);
            }
            flash('ok', 'Producto actualizado correctamente.');
            ir('producto_lista.php');
        } catch (PDOException $ex) {
            borrar_foto($nuevaFoto);
            $errores[] = 'No se pudo actualizar el producto. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar producto';
$activo = 'productos';
$mod = 'productos';
$tab = 'almacen';
$tituloPestana = 'Actualizar producto';
$esNuevo = false;
$textoBoton = 'Guardar cambios';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/producto_form.php';
require __DIR__ . '/../php1/pie.php';
