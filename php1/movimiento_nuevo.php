<?php
require __DIR__ . '/inicio.php';

$cajas = $pdo->query("SELECT caja_id, caja_numero, caja_nombre FROM caja WHERE caja_estado = 'Habilitada' ORDER BY caja_numero")->fetchAll();
$d = ['caja' => '', 'tipo' => '', 'cantidad' => '0.00', 'motivo' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $d = [
        'caja'     => trim($_POST['caja'] ?? ''),
        'tipo'     => $_POST['tipo'] ?? '',
        'cantidad' => trim($_POST['cantidad'] ?? ''),
        'motivo'   => trim($_POST['motivo'] ?? ''),
    ];
    $cents = a_centavos($d['cantidad']);

    if (!ctype_digit($d['caja'])) {
        $errores[] = 'Seleccione una caja.';
    }
    if (!in_array($d['tipo'], TIPOS_MOV, true)) {
        $errores[] = 'Seleccione el tipo de movimiento.';
    }
    if ($cents === null || $cents <= 0 || $cents > 99999999900) {
        $errores[] = 'La cantidad de efectivo debe ser un número mayor a 0.';
    }
    if ($d['motivo'] === '') {
        $errores[] = 'El motivo del movimiento es obligatorio.';
    } elseif (mb_strlen($d['motivo']) > 200) {
        $errores[] = 'El motivo es demasiado largo (máximo 200 caracteres).';
    }

    if (!$errores) {
        try {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT * FROM caja WHERE caja_id = ? AND caja_estado = 'Habilitada' FOR UPDATE");
            $st->execute([(int) $d['caja']]);
            $caja = $st->fetch();
            if (!$caja) {
                throw new RuntimeException('La caja seleccionada no existe o está deshabilitada.');
            }
            $antes = (int) round((float) $caja['caja_efectivo'] * 100);
            if ($d['tipo'] === 'Retiro de efectivo' && $cents > $antes) {
                throw new RuntimeException('La caja solo tiene ' . soles($antes / 100) . ' en efectivo, no puede retirar más que eso.');
            }
            $despues = $d['tipo'] === 'Retiro de efectivo' ? $antes - $cents : $antes + $cents;

            $pdo->prepare('UPDATE caja SET caja_efectivo = ? WHERE caja_id = ?')->execute([$despues / 100, (int) $d['caja']]);
            $pdo->prepare(
                'INSERT INTO movimiento (movimiento_fecha, movimiento_hora, movimiento_tipo, movimiento_anterior, movimiento_cantidad,
                                         movimiento_actual, movimiento_motivo, caja_id, usuario_id) VALUES (?,?,?,?,?,?,?,?,?)'
            )->execute([date('Y-m-d'), date('h:i a'), $d['tipo'], $antes / 100, $cents / 100, $despues / 100, $d['motivo'], (int) $d['caja'], $_SESSION['usuario_id']]);
            $pdo->commit();
            flash('ok', 'Movimiento registrado correctamente. El efectivo de la caja fue actualizado.');
            ir('movimiento_lista.php');
        } catch (RuntimeException $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $errores[] = $ex->getMessage();
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $errores[] = 'No se pudo guardar el movimiento. Intente de nuevo.';
        }
    }
}

$titulo = 'Nuevo movimiento';
$activo = 'movimientos';
$mod = 'movimientos';
$tab = 'nuevo';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<?php if ($errores): ?>
    <div class="aviso aviso-error">
        <strong>Revise los datos:</strong>
        <ul><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" class="panel-caja" autocomplete="off">
    <?= csrf_campo() ?>
    <h2>Información del movimiento</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="caja">Caja *</label>
            <select id="caja" name="caja" required>
                <option value="">Seleccione una opción</option>
                <?php foreach ($cajas as $c): ?>
                    <option value="<?= (int) $c['caja_id'] ?>" <?= (string) $c['caja_id'] === $d['caja'] ? 'selected' : '' ?>>Caja N.<?= (int) $c['caja_numero'] ?> - <?= e($c['caja_nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="tipo">Tipo de movimiento *</label>
            <select id="tipo" name="tipo" required>
                <option value="">Seleccione una opción</option>
                <?php foreach (TIPOS_MOV as $t): ?>
                    <option value="<?= e($t) ?>" <?= $t === $d['tipo'] ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="cantidad">Cantidad de efectivo (S/) *</label>
            <input type="number" id="cantidad" name="cantidad" min="0.01" step="0.01" required value="<?= e($d['cantidad']) ?>">
        </div>
        <div class="campo" style="grid-column:1/-1;">
            <label for="motivo">Motivo del movimiento *</label>
            <input type="text" id="motivo" name="motivo" maxlength="200" required value="<?= e($d['motivo']) ?>">
        </div>
    </div>
    <div class="acciones-centro">
        <button type="reset" class="btn btn-gris">Limpiar</button>
        <button type="submit" class="btn btn-celeste">Guardar</button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
<?php require __DIR__ . '/pie.php'; ?>
