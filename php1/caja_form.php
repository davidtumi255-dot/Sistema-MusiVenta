<?php
// Formulario de caja (lo usan caja_nueva.php y caja_editar.php)
// Espera: $d (valores), $errores, $textoBoton, $esNuevo
?>
<?php if ($errores): ?>
    <div class="aviso aviso-error">
        <strong>Revise los datos:</strong>
        <ul>
            <?php foreach ($errores as $mensaje): ?>
                <li><?= e($mensaje) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="panel-caja" autocomplete="off">
    <?= csrf_campo() ?>
    <h2>Información de la caja</h2>

    <div class="form-grid">
        <div class="campo">
            <label for="numero">Número de caja *</label>
            <input type="number" id="numero" name="numero" min="1" max="99999" step="1" required value="<?= e($d['numero']) ?>">
        </div>
        <div class="campo">
            <label for="nombre">Nombre o código de caja *</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" required value="<?= e($d['nombre']) ?>">
        </div>
        <div class="campo">
            <label for="estado">Estado de la caja *</label>
            <select id="estado" name="estado" required>
                <?php foreach (ESTADOS_F as $s): ?>
                    <option value="<?= e($s) ?>" <?= $s === $d['estado'] ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="efectivo">Efectivo en caja (S/) *</label>
            <input type="number" id="efectivo" name="efectivo" min="0" step="0.01" required value="<?= e($d['efectivo']) ?>">
        </div>
    </div>

    <div class="acciones-centro">
        <?php if ($esNuevo): ?>
            <button type="reset" class="btn btn-gris">Limpiar</button>
        <?php else: ?>
            <a href="caja_lista.php" class="btn btn-gris">Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-celeste"><?= e($textoBoton) ?></button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
