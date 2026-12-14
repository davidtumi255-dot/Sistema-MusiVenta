<?php
require __DIR__ . '/inicio.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('cotizacion_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT cotizacion_id FROM cotizacion WHERE cotizacion_id = ?');
$st->execute([$id]);
if (!$st->fetch()) {
    flash('error', 'La cotización no existe.');
    ir('cotizacion_lista.php');
}
try {
    // El detalle se borra solo (ON DELETE CASCADE)
    $pdo->prepare('DELETE FROM cotizacion WHERE cotizacion_id = ?')->execute([$id]);
    flash('ok', 'Cotización eliminada correctamente.');
} catch (PDOException $ex) {
    flash('error', 'No se pudo eliminar la cotización.');
}
ir('cotizacion_lista.php');
