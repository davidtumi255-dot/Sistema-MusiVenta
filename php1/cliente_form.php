<?php
// Formulario de cliente (lo usan cliente_nuevo.php y cliente_editar.php)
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
    <h2>Datos del cliente</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="tipo_doc">Tipo de documento *</label>
            <select id="tipo_doc" name="tipo_doc" required>
                <option value="">Seleccione una opción</option>
                <?php foreach (TIPOS_DOC as $t): ?>
                    <option value="<?= e($t) ?>" <?= $t === $d['tipo_doc'] ? 'selected' : '' ?>><?= e($t) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="documento">Número de documento *</label>
            <input type="text" id="documento" name="documento" maxlength="35" required value="<?= e($d['documento']) ?>">
        </div>
        <div class="campo">
            <label for="nombres">Nombres *</label>
            <input type="text" id="nombres" name="nombres" maxlength="50" required value="<?= e($d['nombres']) ?>">
        </div>
        <div class="campo">
            <label for="apellidos">Apellidos *</label>
            <input type="text" id="apellidos" name="apellidos" maxlength="50" required value="<?= e($d['apellidos']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Información de residencia</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="provincia">Estado, provincia o departamento *</label>
            <input type="text" id="provincia" name="provincia" maxlength="30" required value="<?= e($d['provincia']) ?>">
        </div>
        <div class="campo">
            <label for="ciudad">Ciudad o distrito *</label>
            <input type="text" id="ciudad" name="ciudad" maxlength="30" required value="<?= e($d['ciudad']) ?>">
        </div>
        <div class="campo">
            <label for="direccion">Calle o dirección de casa *</label>
            <input type="text" id="direccion" name="direccion" maxlength="70" required value="<?= e($d['direccion']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Información de contacto</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="telefono">Teléfono *</label>
            <input type="text" id="telefono" name="telefono" maxlength="20" required value="<?= e($d['telefono']) ?>">
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="50" value="<?= e($d['email']) ?>">
        </div>
    </div>

    <div class="acciones-centro">
        <?php if ($esNuevo): ?>
            <button type="reset" class="btn btn-gris">Limpiar</button>
        <?php else: ?>
            <a href="cliente_lista.php" class="btn btn-gris">Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-celeste"><?= e($textoBoton) ?></button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
