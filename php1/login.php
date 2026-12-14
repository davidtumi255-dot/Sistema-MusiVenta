<?php
session_start();
require __DIR__ . '/conexion.php';

// Solo se acepta el envío del formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$clave   = $_POST['clave'] ?? '';

if ($usuario === '' || $clave === '') {
    header('Location: index.html?error=vacio');
    exit;
}

// Busca al usuario (consulta preparada: evita inyección SQL)
$stmt = $pdo->prepare(
    'SELECT u.usuario_id, u.usuario_nombre, u.usuario_apellido,
            u.usuario_usuario, u.usuario_clave, u.usuario_estado, u.usuario_foto, u.usuario_cargo, u.caja_id, c.caja_nombre
     FROM usuario u
     LEFT JOIN caja c ON c.caja_id = u.caja_id
     WHERE u.usuario_usuario = ?'
);
$stmt->execute([$usuario]);
$fila = $stmt->fetch();

// La clave está guardada encriptada (bcrypt), se compara con password_verify
if ($fila && password_verify($clave, $fila['usuario_clave'])) {
    if ($fila['usuario_estado'] !== 'Activa') {
        header('Location: index.html?error=inactiva');
        exit;
    }
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = $fila['usuario_id'];
    $_SESSION['nombre']     = $fila['usuario_nombre'] . ' ' . $fila['usuario_apellido'];
    $_SESSION['usuario']    = $fila['usuario_usuario'];
    $_SESSION['caja_id']    = $fila['caja_id'];
    $_SESSION['caja']       = $fila['caja_nombre'] ?? '';
    $_SESSION['foto']       = $fila['usuario_foto'];
    $_SESSION['cargo']      = $fila['usuario_cargo'];
    // Todos entran al panel; el cliente ve solo sus módulos
    header('Location: panel.php');
    exit;
}

header('Location: index.html?error=credenciales');
exit;
