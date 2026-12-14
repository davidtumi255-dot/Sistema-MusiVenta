<?php
// Se incluye al inicio de cada página del cliente: exige sesión de cliente, conecta y carga las funciones.
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.html');
    exit;
}
if (($_SESSION['cargo'] ?? '') !== 'Cliente') {
    header('Location: panel.php');
    exit;
}
require_once __DIR__ . '/../php1/conexion.php';
require_once __DIR__ . '/../php1/funciones.php';
require_once __DIR__ . '/../php1/funciones_modulos.php';
require_once __DIR__ . '/../php1/funciones_cliente.php';
$iconos = require __DIR__ . '/../php1/iconos.php';

// Impuesto configurado en "Datos de la empresa" (si no hay datos: IGV 18 %)
$impuestoConfig = ['IGV', 18.0];
try {
    $filaEmpresa = $pdo->query('SELECT empresa_impuesto_nombre, empresa_impuesto_porcentaje FROM empresa ORDER BY empresa_id LIMIT 1')->fetch();
    if ($filaEmpresa) {
        $impuestoConfig = [$filaEmpresa['empresa_impuesto_nombre'] !== '' ? $filaEmpresa['empresa_impuesto_nombre'] : 'IGV', (float) $filaEmpresa['empresa_impuesto_porcentaje']];
    }
} catch (Throwable $ex) {
    // se usa el valor por defecto
}
define('IMPUESTO_NOMBRE', $impuestoConfig[0]);
define('IGV', $impuestoConfig[1] / 100);
unset($impuestoConfig, $filaEmpresa);
