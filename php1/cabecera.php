<?php
// Cabecera común de las páginas del sistema:
// menú lateral, barra superior y mensajes.
require_once __DIR__ . '/inicio.php';
$titulo = $titulo ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SysVentas-InstMusicales | <?= e($titulo) ?></title>
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/tema.css">
</head>
<body class="panel-body">
<?php require __DIR__ . '/menu.php'; ?>

<div class="principal">
    <header class="topbar">
        <button type="button" id="btn-menu" class="btn-menu" aria-label="Mostrar u ocultar menú">
            <svg viewBox="0 0 24 24" width="26" height="26"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
        </button>
        <span class="topbar-user">
            <?= e($_SESSION['nombre']) ?>
            <a href="logout.php">Cerrar sesión</a>
        </span>
    </header>

    <main class="contenedor">
<?php if (!empty($_SESSION['flash'])): ?>
    <?php [$tipoFlash, $textoFlash] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <div class="aviso aviso-<?= $tipoFlash === 'ok' ? 'ok' : 'error' ?>"><?= e($textoFlash) ?></div>
<?php endif; ?>
