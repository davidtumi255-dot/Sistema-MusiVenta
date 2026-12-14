<?php
require __DIR__ . '/../php1/inicio.php';
exigir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ir('usuario_lista.php');
}
csrf_validar();

$id = (int) ($_POST['id'] ?? 0);
$st = $pdo->prepare('SELECT usuario_cargo, usuario_estado FROM usuario WHERE usuario_id = ?');
$st->execute([$id]);
$u = $st->fetch();
if (!$u) {
    flash('error', 'El usuario no existe.');
    ir('usuario_lista.php');
}
if ($id === (int) $_SESSION['usuario_id']) {
    flash('error', 'No puede eliminar su propia cuenta.');
    ir('usuario_lista.php');
}
if ($u['usuario_cargo'] === 'Administrador' && $u['usuario_estado'] === 'Activa') {
    $st = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE usuario_id <> ? AND usuario_cargo = 'Administrador' AND usuario_estado = 'Activa'");
    $st->execute([$id]);
    if ($st->fetchColumn() == 0) {
        flash('error', 'Debe quedar al menos un administrador activo en el sistema.');
        ir('usuario_lista.php');
    }
}

// Un usuario con ventas o compras no se borra (se conserva el historial): puede ponerse Inactiva
$st = $pdo->prepare('SELECT (SELECT COUNT(*) FROM venta WHERE usuario_id = ?) + (SELECT COUNT(*) FROM compra WHERE usuario_id = ?)');
$st->execute([$id, $id]);
if ((int) $st->fetchColumn() > 0) {
    flash('error', 'No se puede eliminar: el usuario tiene ventas o compras registradas. Puede cambiar su cuenta a Inactiva.');
    ir('usuario_lista.php');
}

try {
    $pdo->prepare('DELETE FROM usuario WHERE usuario_id = ?')->execute([$id]);
    flash('ok', 'Usuario eliminado correctamente.');
} catch (PDOException $ex) {
    flash('error', 'No se pudo eliminar el usuario.');
}
ir('usuario_lista.php');
