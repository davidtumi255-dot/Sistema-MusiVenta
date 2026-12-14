<?php
// Formulario de categoría (lo usan categoria_nueva.php y categoria_editar.php)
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
    <h2>Información de la categoría</h2>

    <div class="form-grid">
        <div class="campo">
            <label for="nombre">Nombre de la categoría *</label>
            <input type="text" id="nombre" name="nombre" maxlength="50" required value="<?= e($d['nombre']) ?>">
        </div>
        <div class="campo">
            <label for="ubicacion">Pasillo o ubicación de la categoría *</label>
            <input type="text" id="ubicacion" name="ubicacion" maxlength="150" required value="<?= e($d['ubicacion']) ?>">
        </div>
        <div class="campo">
            <label for="estado">Estado de la categoría *</label>
            <select id="estado" name="estado" required>
                <?php foreach (ESTADOS_F as $s): ?>
                    <option value="<?= e($s) ?>" <?= $s === $d['estado'] ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="acciones-centro">
        <?php if ($esNuevo): ?>
            <button type="reset" class="btn btn-gris">Limpiar</button>
        <?php else: ?>
            <a href="categoria_lista.php" class="btn btn-gris">Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-celeste"><?= e($textoBoton) ?></button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
