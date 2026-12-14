<?php
require __DIR__ . '/inicio.php';

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM cliente WHERE cliente_id = ?');
$st->execute([$id]);
$cl = $st->fetch();
if (!$cl) {
    flash('error', 'El cliente no existe.');
    ir('cliente_lista.php');
}
// El cliente 1 (Público General) lo usa el sistema para ventas sin datos del cliente
if ($id === 1) {
    flash('error', 'El cliente «Público General» no se puede modificar.');
    ir('cliente_lista.php');
}

$d = [
    'tipo_doc'  => $cl['cliente_tipo_documento'],
    'documento' => $cl['cliente_numero_documento'],
    'nombres'   => $cl['cliente_nombre'],
    'apellidos' => $cl['cliente_apellido'],
    'provincia' => $cl['cliente_provincia'],
    'ciudad'    => $cl['cliente_ciudad'],
    'direccion' => $cl['cliente_direccion'],
    'telefono'  => $cl['cliente_telefono'],
    'email'     => $cl['cliente_email'],
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $errores] = validar_cliente($pdo, $_POST, $id);

    if (!$errores) {
        try {
            $pdo->prepare(
                'UPDATE cliente SET cliente_tipo_documento = ?, cliente_numero_documento = ?, cliente_nombre = ?,
                    cliente_apellido = ?, cliente_provincia = ?, cliente_ciudad = ?, cliente_direccion = ?,
                    cliente_telefono = ?, cliente_email = ?
                 WHERE cliente_id = ?'
            )->execute([
                $d['tipo_doc'], $d['documento'], $d['nombres'], $d['apellidos'],
                $d['provincia'], $d['ciudad'], $d['direccion'], $d['telefono'], $d['email'], $id,
            ]);
            flash('ok', 'Cliente actualizado correctamente.');
            ir('cliente_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo actualizar el cliente. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar cliente';
$activo = 'clientes';
$mod = 'clientes';
$tab = 'lista';
$tituloPestana = 'Actualizar cliente';
$esNuevo = false;
$textoBoton = 'Guardar cambios';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
require __DIR__ . '/cliente_form.php';
require __DIR__ . '/pie.php';
