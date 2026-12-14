<?php
// Pantalla de venta (la usan venta_nueva.php y venta_mayoreo.php)
// Espera: $mayoreo, $d, $errores, $clientes, $caja, $esAdmin, $itemsIniciales
$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg>';
$itemsJs = [];
foreach ($itemsIniciales as $it) {
    if (!is_array($it)) { continue; }
    $itemsJs[] = [
        'id' => (int) ($it['id'] ?? 0), 'codigo' => (string) ($it['codigo'] ?? ''), 'nombre' => (string) ($it['nombre'] ?? ''),
        'cantidad' => max(1, (int) ($it['cantidad'] ?? 1)), 'precio' => (float) ($it['precio'] ?? 0), 'stock' => (int) ($it['stock'] ?? 0),
    ];
}
?>
<?php if ($errores): ?>
    <div class="aviso aviso-error">
        <strong>Revise los datos:</strong>
        <ul><?php foreach ($errores as $mensaje): ?><li><?= e($mensaje) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<form method="post" id="pos-form" class="panel-caja" autocomplete="off">
    <?= csrf_campo() ?>
    <input type="hidden" name="items" id="pos-items" value="[]">
    <div class="pos-grid">
        <div>
            <p class="pos-ayuda">
                Para agregar productos debe de digitar el código de barras en el campo «Código de producto» y luego presionar
                <strong><?= $check ?> AGREGAR PRODUCTO</strong> o presionar la tecla <strong>ENTER</strong>. También puede agregar el producto
                mediante la opción <strong><?= $ic['buscar'] ?> BUSCAR PRODUCTO</strong>. Si está utilizando lector de <strong>CÓDIGOS DE BARRAS</strong>,
                debe de conectar un lector de código de barras a su computadora, luego seleccionar el campo «Código de producto» y escanear el código con el lector.
            </p>
            <div class="pos-agregar">
                <button type="button" id="pos-buscar-btn" class="btn-texto"><?= $ic['buscar'] ?> Buscar producto</button>
                <div class="campo">
                    <label for="pos-codigo">Código de producto</label>
                    <input type="text" id="pos-codigo" maxlength="77" autofocus>
                </div>
                <button type="button" id="pos-agregar" class="btn-texto"><?= $check ?> Agregar producto</button>
            </div>
            <div id="pos-buscador" class="pos-buscador" hidden>
                <input type="search" id="pos-q" placeholder="Escriba el nombre, marca, modelo o código del producto" maxlength="100">
                <ul id="pos-resultados"></ul>
            </div>
            <p id="pos-msg" class="mensaje-verificar" hidden></p>

            <div class="tabla-caja">
                <table class="tabla tabla-pos tabla-venta">
                    <thead>
                        <tr><th>#</th><th>Código de barra</th><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th><th>⟳ Cantidad</th><th>⟳ Precio</th><th>Remover</th></tr>
                    </thead>
                    <tbody id="pos-lineas"><tr><td colspan="9" class="vacio">No hay productos agregados</td></tr></tbody>
                </table>
            </div>
        </div>

        <div>
            <h3>Datos de la venta</h3>
            <?php if ($mayoreo): ?><p class="etiqueta-mayoreo">Precios por mayoreo</p><?php endif; ?>
            <div class="campo">
                <label>Fecha</label>
                <input type="text" value="<?= date('d/m/Y') ?>" readonly>
            </div>
            <div class="campo">
                <label>Caja</label>
                <input type="text" value="<?= $caja ? 'Caja #' . (int) $caja['caja_numero'] . ' - ' . e($caja['caja_nombre']) : 'Sin caja asignada' ?>" readonly>
            </div>
            <div class="campo">
                <label for="cliente_id">Cliente</label>
                <div class="con-boton">
                    <select id="cliente_id" name="cliente_id" required>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= (int) $c['cliente_id'] ?>" <?= (string) $c['cliente_id'] === (string) $d['cliente_id'] ? 'selected' : '' ?>>
                                <?= e($c['cliente_nombre'] . ' ' . $c['cliente_apellido']) ?> (<?= e($c['cliente_numero_documento']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <a href="cliente_nuevo.php" target="_blank" rel="noopener" class="btn-icono" title="Registrar un cliente nuevo">+</a>
                </div>
            </div>
            <div class="campo">
                <label>Tipo de venta</label>
                <div class="opciones-radio" style="flex-direction:column;gap:8px;">
                    <label><input type="radio" name="tipo" value="Contado" <?= $d['tipo'] !== 'Crédito' ? 'checked' : '' ?>> Contado</label>
                    <label><input type="radio" name="tipo" value="Crédito" <?= $d['tipo'] === 'Crédito' ? 'checked' : '' ?>> Crédito</label>
                </div>
            </div>
            <div class="campo">
                <label for="pos-descuento">Descuento de venta (%)</label>
                <input type="number" id="pos-descuento" name="descuento" min="0" max="100" step="1" value="<?= e($d['descuento']) ?>">
            </div>
            <div class="campo">
                <label for="pos-pagado">Total pagado por cliente *</label>
                <input type="number" id="pos-pagado" name="pagado" min="0" step="0.01" placeholder="0.00" value="<?= e($d['pagado']) ?>">
            </div>
            <div class="campo">
                <label for="pos-cambio">Cambio devuelto a cliente</label>
                <input type="text" id="pos-cambio" value="0.00" readonly>
            </div>
            <div class="campo">
                <label for="comentario">Comentarios</label>
                <textarea id="comentario" name="comentario" rows="2" maxlength="200"><?= e($d['comentario']) ?></textarea>
            </div>

            <div class="totales">
                <div><span>Subtotal</span><strong id="t-sub">+ S/ 0.00</strong></div>
                <div><span><?= e(IMPUESTO_NOMBRE) ?> (<?= (int) round(IGV * 100) ?>%)</span><strong id="t-igv">+ S/ 0.00</strong></div>
                <div><span>Descuento</span><strong id="t-desc">- S/ 0.00</strong></div>
                <div class="total"><span>Total</span><strong id="t-tot">S/ 0.00</strong></div>
            </div>
            <div class="acciones-centro">
                <button type="button" id="pos-limpiar" class="btn btn-gris">Limpiar</button>
                <button type="submit" class="btn btn-celeste">Guardar venta</button>
            </div>
            <p class="nota-campos">Los campos marcados con * son obligatorios</p>
        </div>
    </div>
</form>

<script>
    window.POS = <?= json_encode([
        'modo' => 'venta', 'mayoreo' => $mayoreo, 'igv' => IGV, 'esAdmin' => $esAdmin,
        'url' => 'venta_producto.php', 'items' => $itemsJs,
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="js/pos.js"></script>
