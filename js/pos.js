// Carrito de ventas y cotizaciones (lo usan venta_pos.php y cotizacion_pos.php)
// Configuración en window.POS = { modo, mayoreo, igv, esAdmin, url, items }
(function () {
    var cfg = window.POS;
    var items = Array.isArray(cfg.items) ? cfg.items : [];
    var esVenta = cfg.modo === 'venta';
    var $ = function (id) { return document.getElementById(id); };
    var tbody = $('pos-lineas');

    function cents(n) { return Math.round(n * 100); }
    function dinero(c) { return 'S/ ' + (c / 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
    function mensaje(texto, tipo) {
        var m = $('pos-msg');
        m.hidden = !texto;
        m.className = 'mensaje-verificar ' + (tipo || '');
        m.textContent = texto || '';
    }
    function td(tr, contenido) {
        var c = document.createElement('td');
        if (typeof contenido === 'string') { c.textContent = contenido; } else { c.appendChild(contenido); }
        tr.appendChild(c);
    }
    function descuentoPct() {
        var d = parseInt($('pos-descuento').value, 10);
        return isNaN(d) ? 0 : Math.min(100, Math.max(0, d));
    }
    function totales() {
        var base = 0;
        items.forEach(function (it) { base += it.cantidad * cents(it.precio); });
        var desc = Math.round(base * descuentoPct() / 100);
        var sub = Math.round(base / (1 + cfg.igv));
        return { base: base, descuento: desc, total: base - desc, subtotal: sub, igv: base - sub };
    }

    function dibujar() {
        tbody.innerHTML = '';
        if (!items.length) {
            var vacio = document.createElement('tr');
            var c = document.createElement('td');
            c.colSpan = 9; c.className = 'vacio'; c.textContent = 'No hay productos agregados';
            vacio.appendChild(c); tbody.appendChild(vacio);
        }
        items.forEach(function (it, i) {
            var tr = document.createElement('tr');
            td(tr, String(i + 1));
            td(tr, it.codigo);
            td(tr, it.nombre);
            td(tr, String(it.cantidad));
            td(tr, dinero(cents(it.precio)));
            td(tr, dinero(it.cantidad * cents(it.precio)));

            // Cambiar cantidad
            var caja1 = document.createElement('span'); caja1.className = 'ctl';
            var inCant = document.createElement('input'); inCant.type = 'number'; inCant.min = '1'; inCant.step = '1'; inCant.value = it.cantidad;
            var b1 = document.createElement('button'); b1.type = 'button'; b1.className = 'btn-ctl'; b1.title = 'Actualizar cantidad'; b1.textContent = '⟳';
            b1.addEventListener('click', function () {
                var v = parseInt(inCant.value, 10);
                if (!(v > 0)) { v = 1; }
                if (esVenta && it.stock !== undefined && v > it.stock) {
                    mensaje('Stock insuficiente de «' + it.nombre + '» (disponible: ' + it.stock + ').', 'error');
                    v = it.stock;
                }
                it.cantidad = v; dibujar();
            });
            caja1.appendChild(inCant); caja1.appendChild(b1); td(tr, caja1);

            // Cambiar precio (solo administradores)
            if (cfg.esAdmin) {
                var caja2 = document.createElement('span'); caja2.className = 'ctl';
                var inPrecio = document.createElement('input'); inPrecio.type = 'number'; inPrecio.min = '0'; inPrecio.step = '0.01'; inPrecio.value = it.precio;
                var b2 = document.createElement('button'); b2.type = 'button'; b2.className = 'btn-ctl'; b2.title = 'Actualizar precio'; b2.textContent = '⟳';
                b2.addEventListener('click', function () {
                    var v = parseFloat(inPrecio.value);
                    it.precio = v >= 0 ? v : 0; dibujar();
                });
                caja2.appendChild(inPrecio); caja2.appendChild(b2); td(tr, caja2);
            } else {
                td(tr, '—');
            }

            var quitar = document.createElement('button');
            quitar.type = 'button'; quitar.className = 'btn btn-rojo btn-chico'; quitar.textContent = 'Quitar';
            quitar.addEventListener('click', function () { items.splice(i, 1); dibujar(); });
            td(tr, quitar);
            tbody.appendChild(tr);
        });
        recalcular();
    }

    function recalcular() {
        var t = totales();
        $('t-sub').textContent = '+ ' + dinero(t.subtotal);
        $('t-igv').textContent = '+ ' + dinero(t.igv);
        $('t-desc').textContent = '- ' + dinero(t.descuento);
        $('t-tot').textContent = dinero(t.total);
        $('pos-items').value = JSON.stringify(items);
        if (esVenta) {
            var credito = document.querySelector('input[name="tipo"]:checked').value === 'Crédito';
            var pagado = cents(parseFloat($('pos-pagado').value) || 0);
            $('pos-cambio').value = credito ? '0.00' : (Math.max(0, pagado - t.total) / 100).toFixed(2);
        }
    }

    function agregar(p) {
        var existente = items.find(function (it) { return it.id === p.id; });
        if (existente) {
            if (esVenta && existente.cantidad + 1 > p.stock) { mensaje('Stock insuficiente de «' + p.nombre + '» (disponible: ' + p.stock + ').', 'error'); return; }
            existente.cantidad += 1;
        } else {
            items.push({ id: p.id, codigo: p.codigo, nombre: p.nombre, cantidad: 1, precio: p.precio, stock: p.stock });
        }
        mensaje('Producto agregado: ' + p.nombre, 'ok');
        dibujar();
    }

    function pedir(parametros, alRecibir) {
        var q = Object.keys(parametros).map(function (k) { return k + '=' + encodeURIComponent(parametros[k]); });
        q.push('modo=' + cfg.modo);
        if (cfg.mayoreo) { q.push('mayoreo=1'); }
        fetch(cfg.url + '?' + q.join('&'), { credentials: 'same-origin' })
            .then(function (r) { return r.json(); })
            .then(alRecibir)
            .catch(function () { mensaje('No se pudo consultar el producto. Intente de nuevo.', 'error'); });
    }

    function agregarPorCodigo() {
        var campo = $('pos-codigo');
        var codigo = campo.value.trim();
        if (!codigo) { mensaje('Ingrese el código de barras del producto.', 'error'); return; }
        pedir({ codigo: codigo }, function (r) {
            if (!r.ok) { mensaje(r.mensaje || 'Producto no encontrado.', 'error'); return; }
            agregar(r.producto);
            campo.value = ''; campo.focus();
        });
    }

    // Buscador de productos por nombre, marca o código
    var buscador = $('pos-buscador'), lista = $('pos-resultados'), campoQ = $('pos-q');
    function buscar() {
        var q = campoQ.value.trim();
        if (q.length < 2) { lista.innerHTML = ''; return; }
        pedir({ q: q }, function (r) {
            lista.innerHTML = '';
            if (!r.ok || !r.productos.length) {
                var li = document.createElement('li'); li.className = 'sin-resultados'; li.textContent = 'No se encontraron productos.'; lista.appendChild(li); return;
            }
            r.productos.forEach(function (p) {
                var li = document.createElement('li');
                var b = document.createElement('button'); b.type = 'button';
                b.textContent = p.nombre + ' — ' + p.codigo + ' — ' + dinero(cents(p.precio)) + (esVenta ? ' — stock: ' + p.stock : '');
                b.addEventListener('click', function () { agregar(p); });
                li.appendChild(b); lista.appendChild(li);
            });
        });
    }

    $('pos-agregar').addEventListener('click', agregarPorCodigo);
    $('pos-codigo').addEventListener('keydown', function (ev) { if (ev.key === 'Enter') { ev.preventDefault(); agregarPorCodigo(); } });
    $('pos-buscar-btn').addEventListener('click', function () { buscador.hidden = !buscador.hidden; if (!buscador.hidden) { campoQ.focus(); } });
    campoQ.addEventListener('input', buscar);
    campoQ.addEventListener('keydown', function (ev) { if (ev.key === 'Enter') { ev.preventDefault(); buscar(); } });
    $('pos-descuento').addEventListener('input', recalcular);
    if (esVenta) {
        $('pos-pagado').addEventListener('input', recalcular);
        document.querySelectorAll('input[name="tipo"]').forEach(function (r) { r.addEventListener('change', recalcular); });
    }
    $('pos-limpiar').addEventListener('click', function () { items = []; mensaje(''); dibujar(); });
    $('pos-form').addEventListener('submit', function (ev) {
        if (!items.length) { ev.preventDefault(); mensaje('Agregue al menos un producto.', 'error'); return; }
        if (esVenta) {
            var t = totales();
            var credito = document.querySelector('input[name="tipo"]:checked').value === 'Crédito';
            var pagado = cents(parseFloat($('pos-pagado').value) || 0);
            if (!credito && pagado < t.total) { ev.preventDefault(); mensaje('El total pagado por el cliente es menor al total de la venta.', 'error'); }
            if (credito && pagado > t.total) { ev.preventDefault(); mensaje('El pago inicial no puede ser mayor al total de la venta.', 'error'); }
        }
    });
    dibujar();
})();
