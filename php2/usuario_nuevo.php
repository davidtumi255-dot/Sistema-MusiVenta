<?php
require __DIR__ . '/../php1/inicio.php';
exigir_admin();

$cajas = $pdo->query("SELECT caja_id, caja_numero, caja_nombre FROM caja WHERE caja_estado = 'Habilitada' ORDER BY caja_numero")->fetchAll();
$d = [
    'tipo_doc' => '', 'documento' => '', 'cargo' => '', 'nombres' => '', 'apellidos' => '', 'telefono' => '',
    'genero' => '', 'caja_id' => '', 'usuario' => '', 'email' => '', 'estado' => 'Activa',
    'avatar' => 'img/avatares/avatar1.svg',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $clave, $errores] = validar_usuario($pdo, $_POST, true);

    if (!$errores) {
        try {
            $pdo->prepare(
                'INSERT INTO usuario (usuario_nombre, usuario_apellido, usuario_email, usuario_usuario, usuario_clave,
                    usuario_foto, caja_id, usuario_tipo_documento, usuario_numero_documento, usuario_cargo,
                    usuario_telefono, usuario_genero, usuario_estado)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                $d['nombres'], $d['apellidos'], $d['email'], $d['usuario'],
                password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]),
                $d['avatar'], (int) $d['caja_id'], $d['tipo_doc'], $d['documento'], $d['cargo'],
                $d['telefono'], $d['genero'], $d['estado'],
            ]);
            flash('ok', 'Usuario registrado correctamente.');
            ir('usuario_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo guardar el usuario. Intente de nuevo.';
        }
    }
}

$titulo = 'Nuevo usuario';
$activo = 'usuarios';
$mod = 'usuarios';
$tab = 'nuevo';
$esNuevo = true;
$textoBoton = 'Guardar';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/usuario_form.php';
require __DIR__ . '/../php1/pie.php';
