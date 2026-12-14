<?php
require __DIR__ . '/inicio.php';
$mes = (int) ($_GET['mes'] ?? date('n'));
$anio = (int) ($_GET['anio'] ?? date('Y'));
if ($mes < 1 || $mes > 12) { $mes = (int) date('n'); }
if ($anio < 2000 || $anio > 2100) { $anio = (int) date('Y'); }
$buscado = isset($_GET['mes'], $_GET['anio']);
$filas = $buscado ? kardex_mes($pdo, $mes, $anio) : [];

$titulo = 'Buscar kardex';
$activo = 'kardex';
$mod = 'kardex';
$tab = 'kbuscar';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<form method="get" action="kardex_buscar.php" class="panel-caja" autocomplete="off">
    <div class="buscar-panel">
        <div class="form-grid">
            <div class="campo">
                <label for="mes">Mes</label>
                <select id="mes" name="mes">
                    <?php foreach (MESES as $n => $nombre): ?>
                        <option value="<?= $n ?>" <?= $n === $mes ? 'selected' : '' ?>><?= e(mb_convert_case($nombre, MB_CASE_TITLE, 'UTF-8')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo">
                <label for="anio">Año</label>
                <select id="anio" name="anio">
                    <?php for ($a = (int) date('Y'); $a >= (int) date('Y') - 10; $a--): ?>
                        <option value="<?= $a ?>" <?= $a === $anio ? 'selected' : '' ?>><?= $a ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Buscar</button></div>
</form>
<?php if ($buscado): ?>
    <p class="resultado-busqueda">Movimientos de <?= e(mes_anio($mes, $anio)) ?>.</p>
    <?php kardex_tabla($filas); ?>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
