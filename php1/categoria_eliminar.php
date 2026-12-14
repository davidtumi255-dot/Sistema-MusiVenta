<?php
require __DIR__ . '/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('categoria_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT categoria_id FROM categoria WHERE categoria_id = ?');
$st->execute([$id]);
if (!$st->fetch()) {
    flash('error', 'La categoría no existe.');
    ir('categoria_lista.php');
}

$st = $pdo->prepare('SELECT COUNT(*) FROM producto WHERE categoria_id = ?');
$st->execute([$id]);
if ((int) $st->fetchColumn() > 0) {
    flash('error', 'No se puede eliminar: la categoría tiene productos. Puede cambiar su estado a Deshabilitada.');
    ir('categoria_lista.php');
}

try {
    $pdo->prepare('DELETE FROM categoria WHERE categoria_id = ?')->execute([$id]);
    flash('ok', 'Categoría eliminada correctamente.');
} catch (PDOException $ex) {
    flash('error', 'No se pudo eliminar la categoría.');
}
ir('categoria_lista.php');
