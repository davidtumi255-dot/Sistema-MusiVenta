<?php
// Formulario de proveedor (lo usan proveedor_nuevo.php y proveedor_editar.php)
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
    <h2>Datos del proveedor</h2>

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
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" required value="<?= e($d['nombre']) ?>">
        </div>
        <div class="campo">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion" maxlength="150" value="<?= e($d['direccion']) ?>">
        </div>
        <div class="campo">
            <label for="estado">Estado *</label>
            <select id="estado" name="estado" required>
                <?php foreach (ESTADOS as $s): ?>
                    <option value="<?= e($s) ?>" <?= $s === $d['estado'] ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h2 style="margin-top:30px;">Información de contacto</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="encargado">Nombre del encargado</label>
            <input type="text" id="encargado" name="encargado" maxlength="100" value="<?= e($d['encargado']) ?>">
        </div>
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="20" value="<?= e($d['telefono']) ?>">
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
            <a href="proveedor_lista.php" class="btn btn-gris">Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-celeste"><?= e($textoBoton) ?></button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
