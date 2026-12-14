<?php
require __DIR__ . '/../php1/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM proveedor WHERE proveedor_id = ?');
$st->execute([$id]);
$pr = $st->fetch();
if (!$pr) {
    flash('error', 'El proveedor no existe.');
    ir('proveedor_lista.php');
}

$d = [
    'tipo_doc'  => $pr['proveedor_tipo_documento'],
    'documento' => $pr['proveedor_numero_documento'],
    'nombre'    => $pr['proveedor_nombre'],
    'direccion' => $pr['proveedor_direccion'],
    'estado'    => $pr['proveedor_estado'],
    'encargado' => $pr['proveedor_encargado'],
    'telefono'  => $pr['proveedor_telefono'],
    'email'     => $pr['proveedor_email'],
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_proveedor($pdo, $_POST, $id);

    if (!$errores) {
        try {
            $pdo->prepare(
                'UPDATE proveedor SET proveedor_tipo_documento = ?, proveedor_numero_documento = ?, proveedor_nombre = ?,
                    proveedor_direccion = ?, proveedor_estado = ?, proveedor_encargado = ?, proveedor_telefono = ?,
                    proveedor_email = ?
                 WHERE proveedor_id = ?'
            )->execute([
                $d['tipo_doc'], $d['documento'], $d['nombre'], $d['direccion'],
                $d['estado'], $d['encargado'], $d['telefono'], $d['email'], $id,
            ]);
            flash('ok', 'Proveedor actualizado correctamente.');
            ir('proveedor_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo actualizar el proveedor. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar proveedor';
$activo = 'proveedores';
$mod = 'proveedores';
$tab = 'lista';
$tituloPestana = 'Actualizar proveedor';
$esNuevo = false;
$textoBoton = 'Guardar cambios';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/proveedor_form.php';
require __DIR__ . '/../php1/pie.php';
