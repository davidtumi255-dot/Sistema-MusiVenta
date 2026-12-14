<?php
require __DIR__ . '/../php1/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('producto_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT producto_foto FROM producto WHERE producto_id = ?');
$st->execute([$id]);
$fila = $st->fetch();

if (!$fila) {
    flash('error', 'El producto no existe.');
    ir('producto_lista.php');
}

try {
    $pdo->prepare('DELETE FROM producto WHERE producto_id = ?')->execute([$id]);
    borrar_foto($fila['producto_foto']);
    flash('ok', 'Producto eliminado correctamente.');
} catch (PDOException $ex) {
    // Falla si el producto ya fue vendido o comprado (llaves foráneas)
    flash('error', 'No se puede eliminar: el producto tiene ventas o compras registradas. Puede cambiar su estado a Deshabilitado.');
}
ir('producto_lista.php');
