<?php
// Formulario de usuario (lo usan usuario_nuevo.php y usuario_editar.php)
// Espera: $d (valores), $errores, $textoBoton, $esNuevo, $cajas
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
    <h2>Información personal</h2>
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
            <label for="cargo">Cargo *</label>
            <select id="cargo" name="cargo" required>
                <option value="">Seleccione una opción</option>
                <?php foreach (CARGOS as $c): ?>
                    <option value="<?= e($c) ?>" <?= $c === $d['cargo'] ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="nombres">Nombres *</label>
            <input type="text" id="nombres" name="nombres" maxlength="50" required value="<?= e($d['nombres']) ?>">
        </div>
        <div class="campo">
            <label for="apellidos">Apellidos *</label>
            <input type="text" id="apellidos" name="apellidos" maxlength="50" required value="<?= e($d['apellidos']) ?>">
        </div>
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="20" value="<?= e($d['telefono']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Género</h2>
    <div class="opciones-radio">
        <?php foreach (GENEROS as $g): ?>
            <label><input type="radio" name="genero" value="<?= e($g) ?>" required <?= $g === $d['genero'] ? 'checked' : '' ?>> <?= e($g) ?></label>
        <?php endforeach; ?>
    </div>

    <h2 style="margin-top:30px;">Caja de ventas</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="caja_id">Caja asignada *</label>
            <select id="caja_id" name="caja_id" required>
                <option value="">Seleccione una opción</option>
                <?php foreach ($cajas as $c): ?>
                    <option value="<?= (int) $c['caja_id'] ?>" <?= (string) $c['caja_id'] === (string) $d['caja_id'] ? 'selected' : '' ?>>
                        Caja <?= (int) $c['caja_numero'] ?> - <?= e($c['caja_nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h2 style="margin-top:30px;">Información de la cuenta</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="usuario">Nombre de usuario *</label>
            <input type="text" id="usuario" name="usuario" maxlength="30" required value="<?= e($d['usuario']) ?>">
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="50" value="<?= e($d['email']) ?>">
        </div>
        <div class="campo">
            <label for="clave">Contraseña <?= $esNuevo ? '*' : '' ?></label>
            <input type="password" id="clave" name="clave" maxlength="72" autocomplete="new-password" <?= $esNuevo ? 'required' : '' ?>>
            <?php if (!$esNuevo): ?><div class="ayuda">Déjela en blanco para conservar la actual.</div><?php endif; ?>
        </div>
        <div class="campo">
            <label for="clave2">Repetir contraseña <?= $esNuevo ? '*' : '' ?></label>
            <input type="password" id="clave2" name="clave2" maxlength="72" autocomplete="new-password" <?= $esNuevo ? 'required' : '' ?>>
        </div>
        <div class="campo">
            <label for="estado">Estado de la cuenta *</label>
            <select id="estado" name="estado" required>
                <?php foreach (ESTADOS_CUENTA as $s): ?>
                    <option value="<?= e($s) ?>" <?= $s === $d['estado'] ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h2 style="margin-top:30px;">Avatar</h2>
    <div class="avatares">
        <?php for ($i = 1; $i <= AVATARES; $i++): ?>
            <?php $ruta = "img/avatares/avatar$i.svg"; ?>
            <label>
                <input type="radio" name="avatar" value="<?= e($ruta) ?>" required <?= $ruta === $d['avatar'] ? 'checked' : '' ?>>
                <img src="<?= e($ruta) ?>" alt="Avatar <?= $i ?>">
            </label>
        <?php endfor; ?>
    </div>

    <div class="acciones-centro">
        <?php if ($esNuevo): ?>
            <button type="reset" class="btn btn-gris">Limpiar</button>
        <?php else: ?>
            <a href="usuario_lista.php" class="btn btn-gris">Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-celeste"><?= e($textoBoton) ?></button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
