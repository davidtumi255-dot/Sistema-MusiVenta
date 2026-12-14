<?php
require __DIR__ . '/../php1/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('proveedor_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT proveedor_id FROM proveedor WHERE proveedor_id = ?');
$st->execute([$id]);
if (!$st->fetch()) {
    flash('error', 'El proveedor no existe.');
    ir('proveedor_lista.php');
}

$st = $pdo->prepare('SELECT COUNT(*) FROM compra WHERE proveedor_id = ?');
$st->execute([$id]);
if ((int) $st->fetchColumn() > 0) {
    flash('error', 'No se puede eliminar: el proveedor tiene compras registradas. Puede cambiar su estado a Deshabilitado.');
    ir('proveedor_lista.php');
}

try {
    $pdo->prepare('DELETE FROM proveedor WHERE proveedor_id = ?')->execute([$id]);
    flash('ok', 'Proveedor eliminado correctamente.');
} catch (PDOException $ex) {
    flash('error', 'No se pudo eliminar el proveedor.');
}
ir('proveedor_lista.php');
