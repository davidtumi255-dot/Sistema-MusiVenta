<?php
require __DIR__ . '/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM categoria WHERE categoria_id = ?');
$st->execute([$id]);
$cat = $st->fetch();
if (!$cat) {
    flash('error', 'La categoría no existe.');
    ir('categoria_lista.php');
}

$d = [
    'nombre'    => $cat['categoria_nombre'],
    'ubicacion' => $cat['categoria_ubicacion'],
    'estado'    => $cat['categoria_estado'],
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_categoria($pdo, $_POST, $id);

    if (!$errores) {
        try {
            $pdo->prepare('UPDATE categoria SET categoria_nombre = ?, categoria_ubicacion = ?, categoria_estado = ? WHERE categoria_id = ?')
                ->execute([$d['nombre'], $d['ubicacion'], $d['estado'], $id]);
            flash('ok', 'Categoría actualizada correctamente.');
            ir('categoria_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo actualizar la categoría. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar categoría';
$activo = 'categorias';
$mod = 'categorias';
$tab = 'lista';
$tituloPestana = 'Actualizar categoría';
$esNuevo = false;
$textoBoton = 'Guardar cambios';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/categoria_form.php';
require __DIR__ . '/pie.php';
