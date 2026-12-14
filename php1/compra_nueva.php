<?php
require __DIR__ . '/inicio.php';

$proveedores = $pdo->query("SELECT proveedor_id, proveedor_nombre FROM proveedor WHERE proveedor_estado = 'Habilitado' ORDER BY proveedor_nombre")->fetchAll();
$fecha = date('Y-m-d');
$provSel = '';
$itemsJson = '[]';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $fecha   = trim($_POST['fecha'] ?? '');
    $provSel = trim($_POST['proveedor_id'] ?? '');
    $itemsJson = is_string($_POST['items'] ?? null) ? $_POST['items'] : '[]';
    $items = json_decode($itemsJson, true);

    if (!fecha_valida($fecha)) {
        $errores[] = 'La fecha no es válida.';
    } elseif ($fecha > date('Y-m-d')) {
        $errores[] = 'La fecha de la compra no puede ser futura.';
    }

    $st = $pdo->prepare("SELECT COUNT(*) FROM proveedor WHERE proveedor_id = ? AND proveedor_estado = 'Habilitado'");
    $st->execute([(int) $provSel]);
    if (!ctype_digit($provSel) || $st->fetchColumn() == 0) {
        $errores[] = 'Seleccione un proveedor habilitado.';
    }

    // Se juntan las líneas por producto y se validan contra la base de datos
    $lineas = [];
    if (!is_array($items) || !$items) {
        $errores[] = 'Agregue al menos un producto a la compra.';
    } else {
        foreach ($items as $it) {
            $pid    = (int) ($it['id'] ?? 0);
            $cant   = $it['cantidad'] ?? '';
            $precio = $it['precio'] ?? '';
            if ($pid <= 0 || !is_numeric($cant) || (int) $cant != $cant || (int) $cant < 1 || (int) $cant > 999999
                || !is_numeric($precio) || (float) $precio < 0 || (float) $precio > 999999999) {
                $errores[] = 'Hay productos con cantidad o precio no válidos.';
                break;
            }
            $st = $pdo->prepare('SELECT producto_id FROM producto WHERE producto_id = ?');
            $st->execute([$pid]);
            if (!$st->fetch()) {
                $errores[] = 'Uno de los productos ya no existe.';
                break;
            }
            // Si el mismo producto viene dos veces se suman las cantidades y se usa el último precio
            $cents = (int) round((float) $precio * 100);
            if (isset($lineas[$pid])) {
                $lineas[$pid]['cantidad'] += (int) $cant;
                $lineas[$pid]['cents'] = $cents;
            } else {
                $lineas[$pid] = ['cantidad' => (int) $cant, 'cents' => $cents];
            }
        }
    }

    if (!$errores) {
        $subCents = 0;
        foreach ($lineas as $l) {
            $subCents += $l['cantidad'] * $l['cents'];
        }
        $igvCents = (int) round($subCents * IGV);
        $totCents = $subCents + $igvCents;

        try {
            $pdo->beginTransaction();
            $pdo->prepare('INSERT INTO compra (compra_fecha, compra_subtotal, compra_igv, compra_total, proveedor_id, usuario_id) VALUES (?,?,?,?,?,?)')
                ->execute([$fecha, $subCents / 100, $igvCents / 100, $totCents / 100, (int) $provSel, $_SESSION['usuario_id']]);
            $compraId = (int) $pdo->lastInsertId();

            $insDet = $pdo->prepare('INSERT INTO compra_detalle (compra_id, producto_id, compra_detalle_cantidad, compra_detalle_precio, compra_detalle_subtotal) VALUES (?,?,?,?,?)');
            // El stock sube y el precio de compra del producto queda con el de esta compra
            $updProd = $pdo->prepare('UPDATE producto SET producto_stock_total = producto_stock_total + ?, producto_precio_compra = ? WHERE producto_id = ?');
            foreach ($lineas as $pid => $l) {
                $insDet->execute([$compraId, $pid, $l['cantidad'], $l['cents'] / 100, ($l['cantidad'] * $l['cents']) / 100]);
                $updProd->execute([$l['cantidad'], $l['cents'] / 100, $pid]);
            }
            $pdo->commit();
            flash('ok', 'Compra registrada correctamente. El stock de los productos fue actualizado.');
            ir('compra_detalle.php?id=' . $compraId);
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errores[] = 'No se pudo guardar la compra. Intente de nuevo.';
        }
    }
}

$titulo = 'Nueva compra';
$activo = 'compras';
$mod = 'compras';
$tab = 'nuevo';
require __DIR__ . '/cabecera.php';
require __DIR__ . '/modulo_tabs.php';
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

<form method="post" id="form-compra" class="panel-caja" autocomplete="off">
    <?= csrf_campo() ?>
    <input type="hidden" name="items" id="items" value="<?= e($itemsJson) ?>">

    <div class="compra-grid">
        <div>
            <p class="ayuda" style="font-size:14px;text-align:center;">
                Ingrese el código de barras del producto y luego haga clic en <strong>«Verificar producto»</strong>
                para cargar los datos en caso de que el producto ya esté registrado.
            </p>
            <div class="compra-verificar">
                <div class="campo">
                    <label for="codigo">Código de barras</label>
                    <input type="text" id="codigo" maxlength="77">
                </div>
                <button type="button" id="btn-verificar" class="btn btn-verificar">✔ VERIFICAR PRODUCTO</button>
            </div>
            <p id="msg-verificar" class="mensaje-verificar" hidden></p>

            <div class="tabla-caja">
                <table class="tabla tabla-compra">
                    <thead>
                        <tr><th>#</th><th>Código de barra</th><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th>Remover</th></tr>
                    </thead>
                    <tbody id="lineas">
                        <tr><td colspan="7" class="vacio">No hay productos agregados</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <h3>Datos de la compra</h3>
            <div class="campo" style="margin-bottom:14px;">
                <label for="fecha">Fecha *</label>
                <input type="date" id="fecha" name="fecha" required max="<?= date('Y-m-d') ?>" value="<?= e($fecha) ?>">
            </div>
            <div class="campo">
                <label for="proveedor_id">Proveedor *</label>
                <select id="proveedor_id" name="proveedor_id" required>
                    <option value="">Seleccione una opción</option>
                    <?php foreach ($proveedores as $pv): ?>
                        <option value="<?= (int) $pv['proveedor_id'] ?>" <?= (string) $pv['proveedor_id'] === $provSel ? 'selected' : '' ?>>
                            <?= e($pv['proveedor_nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$proveedores): ?>
                    <div class="ayuda">No hay proveedores habilitados. <a href="proveedor_nuevo.php">Registre uno</a>.</div>
                <?php endif; ?>
            </div>

            <div class="totales">
                <div><span>Subtotal</span><strong id="t-sub">S/ 0.00</strong></div>
                <div><span><?= e(IMPUESTO_NOMBRE) ?> (<?= (int) round(IGV * 100) ?>%)</span><strong id="t-igv">S/ 0.00</strong></div>
                <div class="total"><span>Total</span><strong id="t-tot">S/ 0.00</strong></div>
            </div>

            <div class="acciones-centro">
                <button type="button" id="btn-limpiar" class="btn btn-gris">Limpiar</button>
                <button type="submit" class="btn btn-celeste">Guardar</button>
            </div>
            <p class="nota-campos">Los campos marcados con * son obligatorios</p>
        </div>
    </div>
</form>

<script>
(function () {
    var IGV = <?= json_encode(IGV) ?>;
    var items = [];
    try { items = JSON.parse(document.getElementById('items').value) || []; } catch (e) { items = []; }

    var tbody = document.getElementById('lineas');
    var msg = document.getElementById('msg-verificar');
    var campoCodigo = document.getElementById('codigo');

    function dinero(n) { return 'S/ ' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
    function mostrarMsg(texto, tipo, enlace) {
        msg.hidden = false;
        msg.className = 'mensaje-verificar ' + tipo;
        msg.textContent = texto;
        if (enlace) {
            var a = document.createElement('a');
            a.href = enlace;
            a.textContent = ' Registrar nuevo producto';
            msg.appendChild(a);
        }
    }
    function celda(tr, contenido) {
        var td = document.createElement('td');
        if (typeof contenido === 'string') { td.textContent = contenido; } else { td.appendChild(contenido); }
        tr.appendChild(td);
        return td;
    }

    function dibujar() {
        tbody.innerHTML = '';
        if (!items.length) {
            var vacio = document.createElement('tr');
            var td = document.createElement('td');
            td.colSpan = 7; td.className = 'vacio'; td.textContent = 'No hay productos agregados';
            vacio.appendChild(td); tbody.appendChild(vacio);
        }
        var subtotal = 0;
        items.forEach(function (it, i) {
            var tr = document.createElement('tr');
            celda(tr, String(i + 1));
            celda(tr, it.codigo);
            celda(tr, it.nombre);

            var inCant = document.createElement('input');
            inCant.type = 'number'; inCant.min = '1'; inCant.step = '1'; inCant.value = it.cantidad;
            inCant.addEventListener('change', function () {
                var v = parseInt(inCant.value, 10);
                it.cantidad = v > 0 ? v : 1;
                dibujar();
            });
            celda(tr, inCant);

            var inPrecio = document.createElement('input');
            inPrecio.type = 'number'; inPrecio.min = '0'; inPrecio.step = '0.01'; inPrecio.value = it.precio;
            inPrecio.addEventListener('change', function () {
                var v = parseFloat(inPrecio.value);
                it.precio = v >= 0 ? v : 0;
                dibujar();
            });
            celda(tr, inPrecio);

            var sub = Math.round(it.cantidad * it.precio * 100) / 100;
            subtotal += Math.round(it.cantidad * it.precio * 100);
            celda(tr, dinero(sub));

            var quitar = document.createElement('button');
            quitar.type = 'button'; quitar.className = 'btn btn-rojo btn-chico'; quitar.textContent = 'Quitar';
            quitar.addEventListener('click', function () { items.splice(i, 1); dibujar(); });
            celda(tr, quitar);

            tbody.appendChild(tr);
        });
        var sub = subtotal / 100;
        var igv = Math.round(subtotal * IGV) / 100;
        document.getElementById('t-sub').textContent = dinero(sub);
        document.getElementById('t-igv').textContent = dinero(igv);
        document.getElementById('t-tot').textContent = dinero(sub + igv);
        document.getElementById('items').value = JSON.stringify(items);
    }

    function verificar() {
        var codigo = campoCodigo.value.trim();
        if (!codigo) { mostrarMsg('Ingrese un código de barras.', 'error'); return; }
        fetch('compra_producto.php?codigo=' + encodeURIComponent(codigo), { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(function (p) {
                if (!p.ok) {
                    mostrarMsg(p.mensaje || 'No se pudo verificar el producto.', 'error',
                        p.noexiste ? 'producto_nuevo.php?codigo=' + encodeURIComponent(codigo) : null);
                    return;
                }
                var existente = items.find(function (it) { return it.id === p.id; });
                if (existente) { existente.cantidad += 1; }
                else { items.push({ id: p.id, codigo: p.codigo, nombre: p.nombre, cantidad: 1, precio: p.precio }); }
                mostrarMsg('Producto agregado: ' + p.nombre, 'ok');
                campoCodigo.value = '';
                campoCodigo.focus();
                dibujar();
            })
            .catch(function () { mostrarMsg('No se pudo verificar el producto. Intente de nuevo.', 'error'); });
    }

    document.getElementById('btn-verificar').addEventListener('click', verificar);
    campoCodigo.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter') { ev.preventDefault(); verificar(); }
    });
    document.getElementById('btn-limpiar').addEventListener('click', function () {
        items = []; msg.hidden = true; campoCodigo.value = ''; dibujar();
    });
    document.getElementById('form-compra').addEventListener('submit', function (ev) {
        if (!items.length) { ev.preventDefault(); mostrarMsg('Agregue al menos un producto a la compra.', 'error'); }
    });
    dibujar();
})();
</script>
<?php require __DIR__ . '/pie.php'; ?>
