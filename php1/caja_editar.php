<?php
require __DIR__ . '/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM caja WHERE caja_id = ?');
$st->execute([$id]);
$caja = $st->fetch();
if (!$caja) {
    flash('error', 'La caja no existe.');
    ir('caja_lista.php');
}

$d = [
    'numero'   => (string) $caja['caja_numero'],
    'nombre'   => $caja['caja_nombre'],
    'estado'   => $caja['caja_estado'],
    'efectivo' => $caja['caja_efectivo'],
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_caja($pdo, $_POST, $id);

    if (!$errores) {
        try {
            $pdo->prepare('UPDATE caja SET caja_numero = ?, caja_nombre = ?, caja_efectivo = ?, caja_estado = ? WHERE caja_id = ?')
                ->execute([(int) $d['numero'], $d['nombre'], $d['efectivo'], $d['estado'], $id]);
            flash('ok', 'Caja actualizada correctamente.');
            ir('caja_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo actualizar la caja. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar caja';
$activo = 'cajas';
$mod = 'cajas';
$tab = 'lista';
$tituloPestana = 'Actualizar caja';
$esNuevo = false;
$textoBoton = 'Guardar cambios';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/caja_form.php';
require __DIR__ . '/pie.php';
