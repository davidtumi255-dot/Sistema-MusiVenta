<?php
require __DIR__ . '/../php1/inicio.php';
exigir_admin();

$id = (int) ($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM usuario WHERE usuario_id = ?');
$st->execute([$id]);
$u = $st->fetch();
if (!$u) {
    flash('error', 'El usuario no existe.');
    ir('usuario_lista.php');
}

$st = $pdo->prepare("SELECT caja_id, caja_numero, caja_nombre FROM caja WHERE caja_estado = 'Habilitada' OR caja_id = ? ORDER BY caja_numero");
$st->execute([$u['caja_id']]);
$cajas = $st->fetchAll();

$d = [
    'tipo_doc'  => $u['usuario_tipo_documento'],
    'documento' => $u['usuario_numero_documento'],
    'cargo'     => $u['usuario_cargo'],
    'nombres'   => $u['usuario_nombre'],
    'apellidos' => $u['usuario_apellido'],
    'telefono'  => $u['usuario_telefono'],
    'genero'    => $u['usuario_genero'],
    'caja_id'   => (string) $u['caja_id'],
    'usuario'   => $u['usuario_usuario'],
    'email'     => $u['usuario_email'],
    'estado'    => $u['usuario_estado'],
    'avatar'    => $u['usuario_foto'] !== '' ? $u['usuario_foto'] : 'img/avatares/avatar1.svg',
];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    [$d, $clave, $errores] = validar_usuario($pdo, $_POST, false, $id);

    // Protecciones: nadie se desactiva a sí mismo y siempre queda un administrador activo
    if (!$errores) {
        if ($id === (int) $_SESSION['usuario_id'] && $d['estado'] !== 'Activa') {
            $errores[] = 'No puede desactivar su propia cuenta.';
        }
        $eraAdminActivo = $u['usuario_cargo'] === 'Administrador' && $u['usuario_estado'] === 'Activa';
        if ($eraAdminActivo && ($d['cargo'] !== 'Administrador' || $d['estado'] !== 'Activa')) {
            $st = $pdo->prepare("SELECT COUNT(*) FROM usuario WHERE usuario_id <> ? AND usuario_cargo = 'Administrador' AND usuario_estado = 'Activa'");
            $st->execute([$id]);
            if ($st->fetchColumn() == 0) {
                $errores[] = 'Debe quedar al menos un administrador activo en el sistema.';
            }
        }
    }

    if (!$errores) {
        try {
            $sql = 'UPDATE usuario SET usuario_nombre = ?, usuario_apellido = ?, usuario_email = ?, usuario_usuario = ?,
                        usuario_foto = ?, caja_id = ?, usuario_tipo_documento = ?, usuario_numero_documento = ?,
                        usuario_cargo = ?, usuario_telefono = ?, usuario_genero = ?, usuario_estado = ?';
            $params = [
                $d['nombres'], $d['apellidos'], $d['email'], $d['usuario'], $d['avatar'], (int) $d['caja_id'],
                $d['tipo_doc'], $d['documento'], $d['cargo'], $d['telefono'], $d['genero'], $d['estado'],
            ];
            if ($clave !== '') {
                $sql .= ', usuario_clave = ?';
                $params[] = password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]);
            }
            $sql .= ' WHERE usuario_id = ?';
            $params[] = $id;
            $pdo->prepare($sql)->execute($params);

            // Si se editó a sí mismo, se refresca lo que muestra el menú
            if ($id === (int) $_SESSION['usuario_id']) {
                $_SESSION['nombre']  = $d['nombres'] . ' ' . $d['apellidos'];
                $_SESSION['usuario'] = $d['usuario'];
                $_SESSION['foto']    = $d['avatar'];
                $_SESSION['cargo']   = $d['cargo'];
                $_SESSION['caja_id'] = (int) $d['caja_id'];
                $st = $pdo->prepare('SELECT caja_nombre FROM caja WHERE caja_id = ?');
                $st->execute([(int) $d['caja_id']]);
                $_SESSION['caja'] = (string) $st->fetchColumn();
            }
            flash('ok', 'Usuario actualizado correctamente.');
            ir('usuario_lista.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo actualizar el usuario. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar usuario';
$activo = 'usuarios';
$mod = 'usuarios';
$tab = 'lista';
$tituloPestana = 'Actualizar usuario';
$esNuevo = false;
$textoBoton = 'Guardar cambios';
require __DIR__ . '/../php1/cabecera.php';
require __DIR__ . '/../php1/modulo_tabs.php';
require __DIR__ . '/usuario_form.php';
require __DIR__ . '/../php1/pie.php';
