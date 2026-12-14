<?php
// Registro público: cualquier persona puede crear su cuenta.
// La cuenta SIEMPRE se guarda con cargo "Cliente", sin caja de ventas y con estado Activa
// (no se acepta ningún cargo, caja ni estado desde el formulario).
session_start();
require __DIR__ . '/../php1/conexion.php';
require __DIR__ . '/../php1/funciones_modulos.php';   // TIPOS_DOC y GENEROS
require __DIR__ . '/../php1/funciones_cliente.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

function volver(string $error): void
{
    header('Location: index.html?error=' . $error . '#registro');
    exit;
}

$tipoDoc   = $_POST['tipo_doc'] ?? '';
$documento = trim($_POST['documento'] ?? '');
$telefono  = trim($_POST['telefono'] ?? '');
$genero    = $_POST['genero'] ?? '';
$nombres   = trim($_POST['nombres'] ?? '');
$apellidos = trim($_POST['apellidos'] ?? '');
$usuario   = trim($_POST['usuario'] ?? '');
$email     = trim($_POST['email'] ?? '');
$clave     = (string) ($_POST['clave'] ?? '');
$clave2    = (string) ($_POST['clave2'] ?? '');

if ($nombres === '' || $apellidos === '' || $usuario === '' || $clave === '') {
    volver('reg_vacio');
}
if (!in_array($tipoDoc, TIPOS_DOC, true)) {
    volver('reg_tipo');
}
if ($documento === '' || mb_strlen($documento) > 35) {
    volver('reg_doc');
}
if (mb_strlen($telefono) > 20) {
    volver('reg_tel');
}
if (!in_array($genero, GENEROS, true)) {
    volver('reg_genero');
}
if (mb_strlen($nombres) > 50 || mb_strlen($apellidos) > 50) {
    volver('reg_largo');
}
if (!preg_match('/^[A-Za-z0-9._-]{4,30}$/', $usuario)) {
    volver('reg_usuario');
}
if ($email !== '' && (mb_strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    volver('reg_email');
}
if (strlen($clave) < 8) {
    volver('reg_clave');
}
if ($clave !== $clave2) {
    volver('reg_clave2');
}

$st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE usuario_numero_documento = ?');
$st->execute([$documento]);
if ($st->fetchColumn() > 0) {
    volver('reg_doc_existe');
}
$st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE usuario_usuario = ?');
$st->execute([$usuario]);
if ($st->fetchColumn() > 0) {
    volver('reg_existe');
}
if ($email !== '') {
    $st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE usuario_email = ?');
    $st->execute([$email]);
    if ($st->fetchColumn() > 0) {
        volver('reg_email_usado');
    }
}

try {
    $pdo->beginTransaction();
    // Ficha de cliente (la usan las compras y los reportes del panel)
    $clienteId = crear_cliente($pdo, $nombres, $apellidos, $email, $tipoDoc, $documento, $telefono);
    // Cargo fijo "Cliente", cuenta activa y sin caja (los clientes no usan cajas)
    $pdo->prepare(
        "INSERT INTO usuario (usuario_nombre, usuario_apellido, usuario_email, usuario_usuario, usuario_clave,
            usuario_foto, caja_id, usuario_tipo_documento, usuario_numero_documento, usuario_cargo,
            usuario_telefono, usuario_genero, usuario_estado, cliente_id)
         VALUES (?, ?, ?, ?, ?, 'img/avatares/avatar1.svg', NULL, ?, ?, 'Cliente', ?, ?, 'Activa', ?)"
    )->execute([
        $nombres, $apellidos, $email, $usuario,
        password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]),
        $tipoDoc, $documento, $telefono, $genero,
        $clienteId,
    ]);
    $id = (int) $pdo->lastInsertId();
    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    volver('reg_error');
}

// Registrar y entrar: se inicia la sesión de una vez
session_regenerate_id(true);
$_SESSION['usuario_id'] = $id;
$_SESSION['nombre']     = $nombres . ' ' . $apellidos;
$_SESSION['usuario']    = $usuario;
$_SESSION['caja_id']    = null;
$_SESSION['caja']       = '';
$_SESSION['foto']       = 'img/avatares/avatar1.svg';
$_SESSION['cargo']      = 'Cliente';
header('Location: panel.php');
exit;
