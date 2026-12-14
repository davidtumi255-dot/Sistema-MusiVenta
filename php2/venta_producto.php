<?php
// Consulta de productos para el carrito de ventas y cotizaciones (devuelve JSON)
//   ?codigo=XXXX  -> un producto por código de barras
//   ?q=texto      -> búsqueda por nombre, marca, modelo, SKU o código
//   &mayoreo=1    -> precios por mayoreo;  &modo=venta|cotizacion
require __DIR__ . '/../php1/inicio.php';
header('Content-Type: application/json; charset=utf-8');

$mayoreo = ($_GET['mayoreo'] ?? '') === '1';
$esVenta = ($_GET['modo'] ?? 'venta') === 'venta';

$formato = function (array $p) use ($mayoreo): array {
    return [
        'id'     => (int) $p['producto_id'],
        'codigo' => $p['producto_codigo'],
        'nombre' => $p['producto_nombre'],
        'precio' => precio_unitario_cents($p, $mayoreo) / 100,
        'stock'  => (int) $p['producto_stock_total'],
    ];
};

if (isset($_GET['codigo'])) {
    // Si el usuario configuró su lector para leer el código SKU, se busca por SKU
    $campoCodigo = 'producto_codigo';
    try {
        $c = $pdo->prepare('SELECT usuario_lector, usuario_lector_codigo FROM usuario WHERE usuario_id = ?');
        $c->execute([$_SESSION['usuario_id']]);
        $cfgLector = $c->fetch();
        if ($cfgLector && (int) $cfgLector['usuario_lector'] === 1 && $cfgLector['usuario_lector_codigo'] === 'Código SKU') {
            $campoCodigo = 'producto_sku';
        }
    } catch (Throwable $ex) {
        $campoCodigo = 'producto_codigo';
    }
    $st = $pdo->prepare("SELECT * FROM producto WHERE $campoCodigo = ? AND $campoCodigo <> ''");
    $st->execute([trim($_GET['codigo'])]);
    $p = $st->fetch();
    if (!$p) {
        echo json_encode(['ok' => false, 'mensaje' => 'No existe un producto con ese código de barras.']);
    } elseif ($p['producto_estado'] !== 'Habilitado') {
        echo json_encode(['ok' => false, 'mensaje' => 'El producto está deshabilitado.']);
    } elseif ($esVenta && (int) $p['producto_stock_total'] < 1) {
        echo json_encode(['ok' => false, 'mensaje' => 'El producto no tiene stock disponible.']);
    } else {
        echo json_encode(['ok' => true, 'producto' => $formato($p)]);
    }
    exit;
}

$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';
$extra = $esVenta ? ' AND producto_stock_total > 0' : '';
$st = $pdo->prepare(
    "SELECT * FROM producto
     WHERE producto_estado = 'Habilitado' $extra
       AND (producto_nombre LIKE ? OR producto_marca LIKE ? OR producto_modelo LIKE ? OR producto_sku LIKE ? OR producto_codigo LIKE ?)
     ORDER BY producto_nombre LIMIT 10"
);
$st->execute([$like, $like, $like, $like, $like]);
echo json_encode(['ok' => true, 'productos' => array_map($formato, $st->fetchAll())]);
