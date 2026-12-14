<?php
require __DIR__ . '/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('caja_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT caja_id FROM caja WHERE caja_id = ?');
$st->execute([$id]);
if (!$st->fetch()) {
    flash('error', 'La caja no existe.');
    ir('caja_lista.php');
}

// No se puede borrar una caja que usan usuarios o que ya tiene ventas
$st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE caja_id = ?');
$st->execute([$id]);
$usuarios = (int) $st->fetchColumn();
$st = $pdo->prepare('SELECT COUNT(*) FROM venta WHERE caja_id = ?');
$st->execute([$id]);
$ventas = (int) $st->fetchColumn();

if ($usuarios > 0) {
    flash('error', 'No se puede eliminar: la caja está asignada a uno o más usuarios.');
    ir('caja_lista.php');
}
if ($ventas > 0) {
    flash('error', 'No se puede eliminar: la caja tiene ventas registradas. Puede cambiar su estado a Deshabilitada.');
    ir('caja_lista.php');
}

try {
    $pdo->prepare('DELETE FROM caja WHERE caja_id = ?')->execute([$id]);
    flash('ok', 'Caja eliminada correctamente.');
} catch (PDOException $ex) {
    flash('error', 'No se pudo eliminar la caja.');
}
ir('caja_lista.php');
