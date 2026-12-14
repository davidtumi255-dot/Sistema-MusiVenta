<?php
// Datos de la empresa: nombre, documento, contacto, logo e impuesto (solo administradores)
require __DIR__ . '/inicio.php';

if (($_SESSION['cargo'] ?? '') !== 'Administrador') {
    flash('error', 'Solo un administrador puede modificar los datos de la empresa.');
    ir('panel.php');
}

$emp = $pdo->query('SELECT * FROM empresa ORDER BY empresa_id LIMIT 1')->fetch() ?: null;
$d = [
    'tipo_doc'   => $emp['empresa_tipo_documento'] ?? 'RUC',
    'documento'  => $emp['empresa_ruc'] ?? '',
    'nombre'     => $emp['empresa_nombre'] ?? '',
    'direccion'  => $emp['empresa_direccion'] ?? '',
    'telefono'   => $emp['empresa_telefono'] ?? '',
    'email'      => $emp['empresa_email'] ?? '',
    'imp_nombre' => $emp['empresa_impuesto_nombre'] ?? 'IGV',
    'imp_pct'    => isset($emp['empresa_impuesto_porcentaje']) ? rtrim(rtrim(number_format((float) $emp['empresa_impuesto_porcentaje'], 2, '.', ''), '0'), '.') : '18',
    'mostrar'    => isset($emp['empresa_mostrar_impuesto']) ? (string) (int) $emp['empresa_mostrar_impuesto'] : '1',
];
$logoActual = $emp['empresa_logo'] ?? '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $d = [
        'tipo_doc'   => $_POST['tipo_doc'] ?? '',
        'documento'  => trim($_POST['documento'] ?? ''),
        'nombre'     => trim($_POST['nombre'] ?? ''),
        'direccion'  => trim($_POST['direccion'] ?? ''),
        'telefono'   => trim($_POST['telefono'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'imp_nombre' => trim($_POST['imp_nombre'] ?? ''),
        'imp_pct'    => str_replace(',', '.', trim($_POST['imp_pct'] ?? '')),
        'mostrar'    => $_POST['mostrar'] ?? '',
    ];

    if (!in_array($d['tipo_doc'], TIPOS_DOC, true)) {
        $errores[] = 'Seleccione el tipo de documento.';
    }
    if ($d['documento'] === '' || mb_strlen($d['documento']) > 35) {
        $errores[] = 'El número de documento es obligatorio (máximo 35 caracteres).';
    }
    if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 90) {
        $errores[] = 'El nombre de la empresa es obligatorio (máximo 90 caracteres).';
    }
    if (mb_strlen($d['direccion']) > 100) {
        $errores[] = 'La dirección es demasiado larga (máximo 100 caracteres).';
    }
    if (mb_strlen($d['telefono']) > 20) {
        $errores[] = 'El teléfono es demasiado largo (máximo 20 caracteres).';
    }
    if ($d['email'] !== '' && (mb_strlen($d['email']) > 50 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL))) {
        $errores[] = 'El email no es válido (máximo 50 caracteres).';
    }
    if ($d['imp_nombre'] === '' || mb_strlen($d['imp_nombre']) > 20) {
        $errores[] = 'El nombre del impuesto es obligatorio (máximo 20 caracteres).';
    }
    if (!is_numeric($d['imp_pct']) || (float) $d['imp_pct'] < 0 || (float) $d['imp_pct'] > 100) {
        $errores[] = 'El porcentaje del impuesto debe ser un número entre 0 y 100.';
    }
    if (!in_array($d['mostrar'], ['1', '0'], true)) {
        $errores[] = 'Indique si se muestran los impuestos en facturas y tickets.';
    }

    // Logo (opcional)
    $logoNuevo = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['logo'];
        $tipos = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
        $info = $f['error'] === UPLOAD_ERR_OK ? @getimagesize($f['tmp_name']) : false;
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errores[] = 'No se pudo subir el logo. Intente de nuevo.';
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $errores[] = 'El logo no puede pesar más de 2 MB.';
        } elseif (!$info || !isset($tipos[$info['mime']])) {
            $errores[] = 'El logo debe ser una imagen PNG, JPG o WEBP.';
        } else {
            $carpeta = dirname(__DIR__) . '/img/empresa';
            if (!is_dir($carpeta)) {
                @mkdir($carpeta, 0755, true);
            }
            $nombreArchivo = 'logo_' . date('YmdHis') . '_' . bin2hex(random_bytes(3)) . '.' . $tipos[$info['mime']];
            if (@move_uploaded_file($f['tmp_name'], $carpeta . '/' . $nombreArchivo)) {
                $logoNuevo = 'img/empresa/' . $nombreArchivo;
            } else {
                $errores[] = 'No se pudo guardar el logo en el servidor.';
            }
        }
    }

    if (!$errores) {
        try {
            $logoFinal = $logoNuevo !== '' ? $logoNuevo : $logoActual;
            $valores = [
                $d['nombre'], $d['telefono'], $d['email'], $d['direccion'], $d['documento'], $d['tipo_doc'], $logoFinal,
                $d['imp_nombre'], round((float) $d['imp_pct'], 2), (int) $d['mostrar'],
            ];
            if ($emp) {
                $pdo->prepare(
                    'UPDATE empresa SET empresa_nombre = ?, empresa_telefono = ?, empresa_email = ?, empresa_direccion = ?, empresa_ruc = ?,
                            empresa_tipo_documento = ?, empresa_logo = ?, empresa_impuesto_nombre = ?, empresa_impuesto_porcentaje = ?, empresa_mostrar_impuesto = ?
                     WHERE empresa_id = ?'
                )->execute(array_merge($valores, [(int) $emp['empresa_id']]));
            } else {
                $pdo->prepare(
                    'INSERT INTO empresa (empresa_nombre, empresa_telefono, empresa_email, empresa_direccion, empresa_ruc,
                            empresa_tipo_documento, empresa_logo, empresa_impuesto_nombre, empresa_impuesto_porcentaje, empresa_mostrar_impuesto)
                     VALUES (?,?,?,?,?,?,?,?,?,?)'
                )->execute($valores);
            }
            // Se borra el logo anterior si era uno subido desde aquí
            if ($logoNuevo !== '' && strpos($logoActual, 'img/empresa/') === 0 && is_file(dirname(__DIR__) . '/' . $logoActual)) {
                @unlink(dirname(__DIR__) . '/' . $logoActual);
            }
            flash('ok', 'Los datos de la empresa se actualizaron correctamente.');
            ir('empresa.php');
        } catch (PDOException $ex) {
            $errores[] = 'No se pudieron guardar los datos. Intente de nuevo.';
        }
    }
}

$vistaLogo = ($logoActual !== '' && is_file(dirname(__DIR__) . '/' . $logoActual)) ? $logoActual : 'img/logo.png';

$titulo = 'Datos de la empresa';
$activo = 'config';
$mod = 'empresa';
$tab = 'datos';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
?>
<?php if ($errores): ?>
    <div class="aviso aviso-error">
        <strong>Revise los datos:</strong>
        <ul><?php foreach ($errores as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="panel-caja" autocomplete="off">
    <?= csrf_campo() ?>
    <h2>Datos de la empresa</h2>
    <div class="empresa-fila">
        <div class="empresa-logo">
            <img id="logo-prev" src="<?= e($vistaLogo) ?>" alt="Logo de la empresa">
            <label class="btn-borde">
                Cambiar logo o imagen
                <input type="file" name="logo" accept="image/png,image/jpeg,image/webp" hidden
                       onchange="var f=this.files[0]; if (f) { document.getElementById('logo-prev').src = URL.createObjectURL(f); }">
            </label>
            <div class="ayuda">PNG, JPG o WEBP de hasta 2 MB.</div>
        </div>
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
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" maxlength="90" required value="<?= e($d['nombre']) ?>">
            </div>
            <div class="campo">
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" maxlength="100" value="<?= e($d['direccion']) ?>">
            </div>
        </div>
    </div>

    <h2 class="sub-panel">Información de contacto</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="20" value="<?= e($d['telefono']) ?>">
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" maxlength="50" value="<?= e($d['email']) ?>">
        </div>
    </div>

    <h2 class="sub-panel">Información de impuestos</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="imp_nombre">Nombre de impuesto *</label>
            <input type="text" id="imp_nombre" name="imp_nombre" maxlength="20" required value="<?= e($d['imp_nombre']) ?>">
        </div>
        <div class="campo">
            <label for="imp_pct">Impuesto porcentaje % *</label>
            <input type="number" id="imp_pct" name="imp_pct" min="0" max="100" step="0.01" required value="<?= e($d['imp_pct']) ?>">
        </div>
    </div>
    <p class="aviso-cuenta" style="text-align:left;">¿Mostrar impuestos en facturas y tickets?</p>
    <div class="opciones-radio">
        <label><input type="radio" name="mostrar" value="1" <?= $d['mostrar'] === '1' ? 'checked' : '' ?>> Sí</label>
        <label><input type="radio" name="mostrar" value="0" <?= $d['mostrar'] === '0' ? 'checked' : '' ?>> No</label>
    </div>
    <p class="ayuda">El porcentaje se aplica a las nuevas ventas, cotizaciones y compras. Los precios de los productos incluyen el impuesto.</p>

    <div class="acciones-centro"><button type="submit" class="btn btn-celeste">Actualizar</button></div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>
<?php require __DIR__ . '/pie.php'; ?>
