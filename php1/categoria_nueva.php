<?php
require __DIR__ . '/inicio.php';

$d = ['nombre' => '', 'ubicacion' => '', 'estado' => 'Habilitada'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_categoria($pdo, $_POST);

    if (!$errores) {
        try {
            $pdo->prepare('INSERT INTO categoria (categoria_nombre, categoria_ubicacion, categoria_estado) VALUES (?,?,?)')
                ->execute([$d['nombre'], $d['ubicacion'], $d['estado']]);
            flash('ok', 'Categoría registrada correctamente.');
            ir('categoria_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo guardar la categoría. Intente de nuevo.';
        }
    }
}

$titulo = 'Nueva categoría';
$activo = 'categorias';
$mod = 'categorias';
$tab = 'nuevo';
$esNuevo = true;
$textoBoton = 'Guardar';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/categoria_form.php';
require __DIR__ . '/pie.php';
