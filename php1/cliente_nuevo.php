<?php
require __DIR__ . '/inicio.php';

$d = [
    'tipo_doc' => '', 'documento' => '', 'nombres' => '', 'apellidos' => '',
    'provincia' => '', 'ciudad' => '', 'direccion' => '', 'telefono' => '', 'email' => '',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_cliente($pdo, $_POST);

    if (!$errores) {
        try {
            $pdo->prepare(
                'INSERT INTO cliente (cliente_tipo_documento, cliente_numero_documento, cliente_nombre, cliente_apellido,
                    cliente_provincia, cliente_ciudad, cliente_direccion, cliente_telefono, cliente_email)
                 VALUES (?,?,?,?,?,?,?,?,?)'
            )->execute([
                $d['tipo_doc'], $d['documento'], $d['nombres'], $d['apellidos'],
                $d['provincia'], $d['ciudad'], $d['direccion'], $d['telefono'], $d['email'],
            ]);
            flash('ok', 'Cliente registrado correctamente.');
            ir('cliente_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo guardar el cliente. Intente de nuevo.';
        }
    }
}

$titulo = 'Nuevo cliente';
$activo = 'clientes';
$mod = 'clientes';
$tab = 'nuevo';
$esNuevo = true;
$textoBoton = 'Guardar';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/cliente_form.php';
require __DIR__ . '/pie.php';
