<?php
require __DIR__ . '/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('cliente_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT cliente_id FROM cliente WHERE cliente_id = ?');
$st->execute([$id]);
if (!$st->fetch()) {
    flash('error', 'El cliente no existe.');
    ir('cliente_lista.php');
}
if ($id === 1) {
    flash('error', 'El cliente «Público General» no se puede eliminar.');
    ir('cliente_lista.php');
}

$st = $pdo->prepare('SELECT COUNT(*) FROM venta WHERE cliente_id = ?');
$st->execute([$id]);
if ((int) $st->fetchColumn() > 0) {
    flash('error', 'No se puede eliminar: el cliente tiene ventas registradas.');
    ir('cliente_lista.php');
}

try {
    $pdo->prepare('DELETE FROM cliente WHERE cliente_id = ?')->execute([$id]);
    flash('ok', 'Cliente eliminado correctamente.');
} catch (PDOException $ex) {
    flash('error', 'No se pudo eliminar el cliente.');
}
ir('cliente_lista.php');
