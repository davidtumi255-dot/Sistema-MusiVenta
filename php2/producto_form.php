<?php
// Formulario de producto (lo usan producto_nuevo.php y producto_editar.php)
// Espera: $d (valores), $errores, $textoBoton, $esNuevo, $categorias, $proveedores y opcionalmente $fotoActual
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

<form method="post" enctype="multipart/form-data" class="panel-caja" autocomplete="off">
    <?= csrf_campo() ?>

    <h2>Código y SKU</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="codigo">Código de barras *</label>
            <input type="text" id="codigo" name="codigo" maxlength="77" required value="<?= e($d['codigo']) ?>">
        </div>
        <div class="campo">
            <label for="sku">SKU</label>
            <input type="text" id="sku" name="sku" maxlength="40" value="<?= e($d['sku']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Información del producto</h2>
    <div class="form-grid">
        <div class="campo" style="grid-column: 1 / -1;">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" maxlength="100" required value="<?= e($d['nombre']) ?>">
        </div>
        <div class="campo">
            <label for="stock">Stock o existencias *</label>
            <input type="number" id="stock" name="stock" min="0" step="1" required value="<?= e($d['stock']) ?>">
        </div>
        <div class="campo">
            <label for="stock_minimo">Stock mínimo *</label>
            <input type="number" id="stock_minimo" name="stock_minimo" min="0" step="1" required value="<?= e($d['stock_minimo']) ?>">
        </div>
        <div class="campo">
            <label for="unidad">Presentación del producto *</label>
            <select id="unidad" name="unidad" required>
                <option value="">Seleccione una opción</option>
                <?php foreach (UNIDADES as $u): ?>
                    <option value="<?= e($u) ?>" <?= $u === $d['unidad'] ? 'selected' : '' ?>><?= e($u) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="precio_compra">Precio de compra (S/, con impuesto incluido) *</label>
            <input type="number" id="precio_compra" name="precio_compra" min="0" step="0.01" required value="<?= e($d['precio_compra']) ?>">
        </div>
        <div class="campo">
            <label for="precio_venta">Precio de venta (S/, con impuesto incluido) *</label>
            <input type="number" id="precio_venta" name="precio_venta" min="0" step="0.01" required value="<?= e($d['precio_venta']) ?>">
        </div>
        <div class="campo">
            <label for="precio_mayoreo">Precio de venta por mayoreo (S/, con impuesto incluido) *</label>
            <input type="number" id="precio_mayoreo" name="precio_mayoreo" min="0" step="0.01" required value="<?= e($d['precio_mayoreo']) ?>">
        </div>
        <div class="campo">
            <label for="descuento">Descuento (%) en venta *</label>
            <input type="number" id="descuento" name="descuento" min="0" max="100" step="1" required value="<?= e($d['descuento']) ?>">
        </div>
        <div class="campo">
            <label for="marca">Marca *</label>
            <input type="text" id="marca" name="marca" maxlength="35" required value="<?= e($d['marca']) ?>">
        </div>
        <div class="campo">
            <label for="modelo">Modelo</label>
            <input type="text" id="modelo" name="modelo" maxlength="35" value="<?= e($d['modelo']) ?>">
        </div>
        <div class="campo">
            <label for="color">Color</label>
            <input type="text" id="color" name="color" maxlength="30" value="<?= e($d['color']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Vencimiento del producto</h2>
    <div class="form-grid">
        <div class="opciones-radio" style="flex-direction:column;gap:10px;">
            <label><input type="radio" name="vence" value="1" <?= $d['vence'] === '1' ? 'checked' : '' ?>> Sí vence</label>
            <label><input type="radio" name="vence" value="0" <?= $d['vence'] !== '1' ? 'checked' : '' ?>> No vence</label>
        </div>
        <div class="campo">
            <label for="fecha_venc">Fecha de vencimiento (día/mes/año)</label>
            <input type="date" id="fecha_venc" name="fecha_venc" value="<?= e($d['fecha_venc']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Garantía de fábrica</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="garantia_unidad">Unidad de tiempo *</label>
            <select id="garantia_unidad" name="garantia_unidad" required>
                <?php foreach (GARANTIA_UNIDADES as $g): ?>
                    <option value="<?= e($g) ?>" <?= $g === $d['garantia_unidad'] ? 'selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="garantia">Tiempo de garantía *</label>
            <input type="number" id="garantia" name="garantia" min="0" max="999" step="1" required value="<?= e($d['garantia']) ?>">
        </div>
    </div>

    <h2 style="margin-top:30px;">Proveedor, categoría &amp; estado</h2>
    <div class="form-grid">
        <div class="campo">
            <label for="proveedor_id">Proveedor *</label>
            <select id="proveedor_id" name="proveedor_id" required>
                <option value="">Seleccione una opción</option>
                <?php foreach ($proveedores as $p): ?>
                    <option value="<?= (int) $p['proveedor_id'] ?>" <?= (string) $p['proveedor_id'] === (string) $d['proveedor_id'] ? 'selected' : '' ?>>
                        <?= e($p['proveedor_nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!$proveedores): ?>
                <div class="ayuda">No hay proveedores habilitados. <a href="proveedor_nuevo.php">Registre uno</a>.</div>
            <?php endif; ?>
        </div>
        <div class="campo">
            <label for="categoria_id">Categoría *</label>
            <select id="categoria_id" name="categoria_id" required>
                <option value="">Seleccione una opción</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= (int) $c['categoria_id'] ?>" <?= (string) $c['categoria_id'] === (string) $d['categoria_id'] ? 'selected' : '' ?>>
                        <?= e($c['categoria_nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="estado">Estado del producto *</label>
            <select id="estado" name="estado" required>
                <?php foreach (ESTADOS as $s): ?>
                    <option value="<?= e($s) ?>" <?= $s === $d['estado'] ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <h2 style="margin-top:30px;">Foto o imagen del producto</h2>
    <div class="campo">
        <?php if (!empty($fotoActual)): ?>
            <img src="<?= e($fotoActual) ?>" alt="Foto actual" class="foto-actual">
        <?php endif; ?>
        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        <div class="ayuda">Tipos de archivo permitidos: JPG, JPEG, PNG o WEBP. Tamaño máximo 3 MB. Resolución recomendada 300 px × 300 px o superior, manteniendo el aspecto cuadrado (1:1).<?= !empty($fotoActual) ? ' Si no elige una, se conserva la actual.' : '' ?></div>
    </div>

    <div class="acciones-centro">
        <?php if ($esNuevo): ?>
            <button type="reset" class="btn btn-gris">Limpiar</button>
        <?php else: ?>
            <a href="producto_lista.php" class="btn btn-gris">Cancelar</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-celeste"><?= e($textoBoton) ?></button>
    </div>
    <p class="nota-campos">Los campos marcados con * son obligatorios</p>
</form>

<script>
    // La fecha de vencimiento solo se usa si el producto vence; la garantía solo si no es "N/A"
    (function () {
        var radios = document.querySelectorAll('input[name="vence"]');
        var fecha = document.getElementById('fecha_venc');
        var unidad = document.getElementById('garantia_unidad');
        var tiempo = document.getElementById('garantia');
        function ajustar() {
            var vence = document.querySelector('input[name="vence"]:checked').value === '1';
            fecha.disabled = !vence;
            fecha.required = vence;
            var sinGarantia = unidad.value === 'N/A';
            tiempo.disabled = sinGarantia;
            if (sinGarantia) { tiempo.value = '0'; }
        }
        radios.forEach(function (r) { r.addEventListener('change', ajustar); });
        unidad.addEventListener('change', ajustar);
        fecha.form.addEventListener('reset', function () { setTimeout(ajustar, 0); });
        ajustar();
    })();
</script>
