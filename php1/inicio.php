<?php
// Se incluye al inicio de cada página privada:
// inicia sesión, exige login, conecta a la base de datos y carga las funciones.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.html');
    exit;
}
// Los clientes entran al panel (panel.php), pero solo a sus módulos; las páginas de administración no se abren
if (($_SESSION['cargo'] ?? '') === 'Cliente') {
    header('Location: panel.php');
    exit;
}
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/funciones_modulos.php';
require_once __DIR__ . '/funciones_extra.php';
require_once __DIR__ . '/funciones_kardex.php';
$iconos = require __DIR__ . '/iconos.php';

// Impuesto configurado en "Datos de la empresa" (si no hay datos: IGV 18 %)
$impuestoConfig = ['IGV', 18.0];
try {
    $filaEmpresa = $pdo->query('SELECT empresa_impuesto_nombre, empresa_impuesto_porcentaje FROM empresa ORDER BY empresa_id LIMIT 1')->fetch();
    if ($filaEmpresa) {
        $impuestoConfig = [$filaEmpresa['empresa_impuesto_nombre'] !== '' ? $filaEmpresa['empresa_impuesto_nombre'] : 'IGV', (float) $filaEmpresa['empresa_impuesto_porcentaje']];
    }
} catch (Throwable $ex) {
    // la tabla todavía no tiene las columnas nuevas: se usa el valor por defecto
}
define('IMPUESTO_NOMBRE', $impuestoConfig[0]);
define('IGV', $impuestoConfig[1] / 100);
unset($impuestoConfig, $filaEmpresa);
