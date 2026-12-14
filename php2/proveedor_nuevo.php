<?php
require __DIR__ . '/../php1/inicio.php';

$d = [
    'tipo_doc' => '', 'documento' => '', 'nombre' => '', 'direccion' => '',
    'estado' => 'Habilitado', 'encargado' => '', 'telefono' => '', 'email' => '',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_proveedor($pdo, $_POST);

    if (!$errores) {
        try {
            $pdo->prepare(
                'INSERT INTO proveedor (proveedor_tipo_documento, proveedor_numero_documento, proveedor_nombre,
                    proveedor_direccion, proveedor_estado, proveedor_encargado, proveedor_telefono, proveedor_email)
                 VALUES (?,?,?,?,?,?,?,?)'
            )->execute([
                $d['tipo_doc'], $d['documento'], $d['nombre'], $d['direccion'],
                $d['estado'], $d['encargado'], $d['telefono'], $d['email'],
            ]);
            flash('ok', 'Proveedor registrado correctamente.');
            ir('proveedor_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo guardar el proveedor. Intente de nuevo.';
        }
    }
}

$titulo = 'Nuevo proveedor';
$activo = 'proveedores';
$mod = 'proveedores';
$tab = 'nuevo';
$esNuevo = true;
$textoBoton = 'Guardar';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/proveedor_form.php';
require __DIR__ . '/../php1/pie.php';
