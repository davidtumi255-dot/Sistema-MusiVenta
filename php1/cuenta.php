<?php
// Actualizar cuenta: cada usuario cambia sus propios datos (pide usuario y contraseña actuales)
require __DIR__ . '/inicio.php';

$id = (int) $_SESSION['usuario_id'];
$st = $pdo->prepare('SELECT u.*, c.caja_numero, c.caja_nombre FROM usuario u INNER JOIN caja c ON c.caja_id = u.caja_id WHERE u.usuario_id = ?');
$st->execute([$id]);
$u = $st->fetch();
if (!$u) {
    ir('logout.php');
}
const CODIGOS_LECTOR = ['Código barras', 'Código SKU'];

$d = [
    'tipo_doc'  => $u['usuario_tipo_documento'],
    'documento' => $u['usuario_numero_documento'],
    'nombres'   => $u['usuario_nombre'],
    'apellidos' => $u['usuario_apellido'],
    'telefono'  => $u['usuario_telefono'],
    'genero'    => $u['usuario_genero'],
    'usuario'   => $u['usuario_usuario'],
    'email'     => $u['usuario_email'],
    'avatar'    => $u['usuario_foto'] !== '' ? $u['usuario_foto'] : 'img/avatares/avatar1.svg',
];
$lector = (string) (int) $u['usuario_lector'];
$lectorCodigo = in_array($u['usuario_lector_codigo'], CODIGOS_LECTOR, true) ? $u['usuario_lector_codigo'] : CODIGOS_LECTOR[0];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();

    // El cargo, la caja y el estado nunca se cambian desde aquí
    $p = array_merge($_POST, [
        'cargo'   => $u['usuario_cargo'],
        'caja_id' => (string) $u['caja_id'],
        'estado'  => $u['usuario_estado'],
    ]);
    [$d, $clave, $errores] = validar_usuario($pdo, $p, false, $id);

    $lector = $_POST['lector'] ?? '0';
    $lectorCodigo = $_POST['lector_codigo'] ?? CODIGOS_LECTOR[0];
    if (!in_array($lector, ['1', '0'], true)) {
        $errores[] = 'Indique si usa lector de código de barras.';
    }
    if (!in_array($lectorCodigo, CODIGOS_LECTOR, true)) {
        $errores[] = 'Seleccione el tipo de código que lee su lector.';
    }

    // Confirmación con el usuario y la contraseña actuales
    $usuarioActual = trim($_POST['usuario_actual'] ?? '');
    $claveActual = (string) ($_POST['clave_actual'] ?? '');
    if ($usuarioActual === '' || $claveActual === '') {
        $errores[] = 'Para actualizar sus datos escriba su nombre de usuario y su contraseña actuales.';
    } elseif ($usuarioActual !== $u['usuario_usuario'] || !password_verify($claveActual, $u['usuario_clave'])) {
        $errores[] = 'El usuario o la contraseña actual no son correctos.';
    }

    if (!$errores) {
        try {
            $sql = 'UPDATE usuario SET usuario_nombre = ?, usuario_apellido = ?, usuario_email = ?, usuario_usuario = ?, usuario_foto = ?,
                        usuario_tipo_documento = ?, usuario_numero_documento = ?, usuario_telefono = ?, usuario_genero = ?,
                        usuario_lector = ?, usuario_lector_codigo = ?';
            $params = [
                $d['nombres'], $d['apellidos'], $d['email'], $d['usuario'], $d['avatar'],
                $d['tipo_doc'], $d['documento'], $d['telefono'], $d['genero'], (int) $lector, $lectorCodigo,
            ];
            if ($clave !== '') {
                $sql .= ', usuario_clave = ?';
                $params[] = password_hash($clave, PASSWORD_BCRYPT, ['cost' => 12]);
            }
            $sql .= ' WHERE usuario_id = ?';
            $params[] = $id;
            $pdo->prepare($sql)->execute($params);

            $_SESSION['nombre']  = $d['nombres'] . ' ' . $d['apellidos'];
            $_SESSION['usuario'] = $d['usuario'];
            $_SESSION['foto']    = $d['avatar'];
            flash('ok', 'Su cuenta se actualizó correctamente.');
            ir('cuenta.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudo actualizar la cuenta. Intente de nuevo.';
        }
    }
}

$titulo = 'Actualizar cuenta';
$activo = 'config';
$mod = 'cuenta';
$tab = 'cuenta';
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
    <h2>Información personal</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="tipo_doc">Tipo de documento *</label>
            <select id="tipo_doc" name="tipo_doc" required>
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
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="20" value="<?= e($d['telefono']) ?>">
        </div>
    </div>

    <div class="cuenta-opciones sub-panel">
        <div>
            <h2>Género</h2>
            <div class="opciones-radio" style="flex-direction:column;gap:10px;">
                <?php foreach (GENEROS as $g): ?>
                    <label><input type="radio" name="genero" value="<?= e($g) ?>" required <?= $g === $d['genero'] ? 'checked' : '' ?>> <?= e($g) ?></label>
                <?php endforeach; ?>
            </div>
        </div>
        <div>
            <h2>Configuración de lector de código de barras</h2>
            <div class="cuenta-opciones" style="gap:40px;">
                <div class="opciones-radio" style="flex-direction:column;gap:10px;">
                    <label><input type="radio" name="lector" value="1" <?= $lector === '1' ? 'checked' : '' ?>> Usar lector</label>
                    <label><input type="radio" name="lector" value="0" <?= $lector === '0' ? 'checked' : '' ?>> No usar lector</label>
                </div>
                <div class="opciones-radio" style="flex-direction:column;gap:10px;">
                    <?php foreach (CODIGOS_LECTOR as $c): ?>
                        <label><input type="radio" name="lector_codigo" value="<?= e($c) ?>" <?= $c === $lectorCodigo ? 'checked' : '' ?>> <?= e($c) ?></label>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="ayuda">Con el lector activado, el campo «Código de producto» de ventas y cotizaciones busca por el tipo de código elegido.</div>
        </div>
    </div>

    <h2 class="sub-panel">Caja de ventas</h2>
    <p class="texto-cuenta">Caja No.<?= (int) $u['caja_numero'] ?> - <?= e($u['caja_nombre']) ?> (Actual)</p>

    <h2 class="sub-panel">Información de la cuenta</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="usuario">Nombre de usuario *</label>
            <input type="text" id="usuario" name="usuario" maxlength="30" required value="<?= e($d['usuario']) ?>">
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="50" value="<?= e($d['email']) ?>">
        </div>
    </div>
    <p class="aviso-cuenta">Si desea actualizar su contraseña en el sistema debe de introducir una nueva contraseña y repetirla</p>
    <div class="form-grid">
        <div class="campo">
            <label for="clave">Nueva contraseña</label>
            <input type="password" id="clave" name="clave" maxlength="72" autocomplete="new-password">
        </div>
        <div class="campo">
            <label for="clave2">Repetir nueva contraseña</label>
            <input type="password" id="clave2" name="clave2" maxlength="72" autocomplete="new-password">
        </div>
    </div>

    <h2 class="sub-panel">Avatar</h2>
    <div class="avatares">
        <?php for ($i = 1; $i <= AVATARES; $i++): ?>
            <?php $ruta = "img/avatares/avatar$i.svg"; ?>
            <label>
                <input type="radio" name="avatar" value="<?= e($ruta) ?>" required <?= $ruta === $d['avatar'] ? 'checked' : '' ?>>
                <img src="<?= e($ruta) ?>" alt="Avatar <?= $i ?>">
            </label>
        <?php endfor; ?>
    </div>

    <p class="aviso-cuenta">Para poder actualizar los datos en el sistema debe de introducir su nombre de usuario y su contraseña actual</p>
    <div class="form-grid">
        <div class="campo">
            <label for="usuario_actual">Usuario *</label>
            <input type="text" id="usuario_actual" name="usuario_actual" maxlength="30" required autocomplete="off">
        </div>
        <div class="campo">
            <label for="clave_actual">Contraseña *</label>
            <input type="password" id="clave_actual" name="clave_actual" maxlength="72" required autocomplete="current-password">
        </div>
    </div>

    <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Actualizar</button></div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
<?php require __DIR__ . '/pie.php'; ?>
