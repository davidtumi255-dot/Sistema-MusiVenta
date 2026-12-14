<?php
require __DIR__ . '/inicio.php';

$d = ['numero' => '', 'nombre' => '', 'estado' => 'Habilitada', 'efectivo' => '0.00'];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_caja($pdo, $_POST);

    if (!$errores) {
        try {
            $pdo->prepare('INSERT INTO caja (caja_numero, caja_nombre, caja_efectivo, caja_estado) VALUES (?,?,?,?)')
                ->execute([(int) $d['numero'], $d['nombre'], $d['efectivo'], $d['estado']]);
            flash('ok', 'Caja registrada correctamente.');
            ir('caja_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo guardar la caja. Intente de nuevo.';
        }
    }
}

$titulo = 'Nueva caja';
$activo = 'cajas';
$mod = 'cajas';
$tab = 'nuevo';
$esNuevo = true;
$textoBoton = 'Guardar';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/caja_form.php';
require __DIR__ . '/pie.php';
