<?php
// Devuelve en JSON los datos de un producto según su código (lo usa "Verificar producto" en Nueva compra)
require __DIR__ . '/inicio.php';
header('Content-Type: application/json; charset=utf-8');

$codigo = trim($_GET['codigo'] ?? '');
if ($codigo === '') {
    echo json_encode(['ok' => false, 'mensaje' => 'Ingrese un código de barras.']);
    exit;
}

$st = $pdo->prepare('SELECT producto_id, producto_codigo, producto_nombre, producto_precio_compra FROM producto WHERE producto_codigo = ?');
$st->execute([$codigo]);
$p = $st->fetch();

if (!$p) {
    echo json_encode(['ok' => false, 'noexiste' => true, 'mensaje' => 'El producto no está registrado.']);
    exit;
}
echo json_encode([
    'ok'     => true,
    'id'     => (int) $p['producto_id'],
    'codigo' => $p['producto_codigo'],
    'nombre' => $p['producto_nombre'],
    'precio' => (float) $p['producto_precio_compra'],
]);
