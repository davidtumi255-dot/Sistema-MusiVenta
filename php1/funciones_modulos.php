<?php
// Funciones de los módulos Cajas, Categorías, Proveedores y Compras

const ESTADOS_F = ['Habilitada', 'Deshabilitada'];   // cajas y categorías
const TIPOS_DOC = ['DNI', 'RUC', 'Carnet de extranjería', 'Pasaporte', 'Otro'];
// IGV e IMPUESTO_NOMBRE se definen en inicio.php (vienen de Datos de la empresa)
const POR_PAGINA = 10;
const GARANTIA_UNIDADES = ['N/A', 'Días', 'Semanas', 'Meses', 'Años'];
const CARGOS    = ['Administrador', 'Cajero'];
const GENEROS   = ['Masculino', 'Femenino'];
const ESTADOS_CUENTA = ['Activa', 'Inactiva'];
const AVATARES  = 12;                                // img/avatares/avatar1.svg ... avatar12.svg

// Dinero con formato: S/ 1,250.00
function soles($valor): string
{
    return 'S/ ' . number_format((float) $valor, 2);
}

// Fecha AAAA-MM-DD -> DD/MM/AAAA
function fecha_pe(string $f): string
{
    $t = strtotime($f);
    return $t ? date('d/m/Y', $t) : $f;
}

// Valida que sea una fecha real AAAA-MM-DD
function fecha_valida(string $f): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $f);
    return $d && $d->format('Y-m-d') === $f;
}

// Botones de páginas conservando los filtros. $base = 'caja_lista.php'
function nav_paginas(int $pagina, int $paginas, string $base, array $filtros = []): string
{
    if ($paginas <= 1) {
        return '';
    }
    $filtros = array_filter($filtros, fn($v) => $v !== '' && $v !== null);
    $html = '<nav class="paginacion">';
    for ($i = 1; $i <= $paginas; $i++) {
        if ($i === $pagina) {
            $html .= '<span class="actual">' . $i . '</span>';
        } else {
            $html .= '<a href="' . e($base . '?' . http_build_query($filtros + ['pagina' => $i])) . '">' . $i . '</a>';
        }
    }
    return $html . '</nav>';
}

// Lee el número de página y calcula el desplazamiento. Devuelve [pagina, paginas, offset]
function paginar(int $total): array
{
    $paginas = max(1, (int) ceil($total / POR_PAGINA));
    $pagina  = min($paginas, max(1, (int) ($_GET['pagina'] ?? 1)));
    return [$pagina, $paginas, ($pagina - 1) * POR_PAGINA];
}

// ---- Cajas ----
function validar_caja(PDO $pdo, array $p, int $idActual = 0): array
{
    $d = [
        'numero'   => trim($p['numero'] ?? ''),
        'nombre'   => trim($p['nombre'] ?? ''),
        'estado'   => $p['estado'] ?? '',
        'efectivo' => str_replace(',', '.', trim($p['efectivo'] ?? '')),
    ];
    $err = [];

    if (!ctype_digit($d['numero']) || (int) $d['numero'] < 1 || strlen($d['numero']) > 5) {
        $err[] = 'El número de caja debe ser un entero positivo.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM caja WHERE caja_numero = ? AND caja_id <> ?');
        $st->execute([(int) $d['numero'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ya existe una caja con ese número.';
        }
    }
    if ($d['nombre'] === '') {
        $err[] = 'El nombre o código de la caja es obligatorio.';
    } elseif (mb_strlen($d['nombre']) > 100) {
        $err[] = 'El nombre es demasiado largo (máximo 100 caracteres).';
    }
    if (!in_array($d['estado'], ESTADOS_F, true)) {
        $err[] = 'Seleccione un estado válido.';
    }
    if (!is_numeric($d['efectivo']) || (float) $d['efectivo'] < 0 || (float) $d['efectivo'] > 999999999) {
        $err[] = 'El efectivo debe ser un número válido (0 o más).';
    }
    return [$d, $err];
}

// ---- Categorías ----
function validar_categoria(PDO $pdo, array $p, int $idActual = 0): array
{
    $d = [
        'nombre'    => trim($p['nombre'] ?? ''),
        'ubicacion' => trim($p['ubicacion'] ?? ''),
        'estado'    => $p['estado'] ?? '',
    ];
    $err = [];

    if ($d['nombre'] === '') {
        $err[] = 'El nombre de la categoría es obligatorio.';
    } elseif (mb_strlen($d['nombre']) > 50) {
        $err[] = 'El nombre es demasiado largo (máximo 50 caracteres).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM categoria WHERE categoria_nombre = ? AND categoria_id <> ?');
        $st->execute([$d['nombre'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ya existe una categoría con ese nombre.';
        }
    }
    if ($d['ubicacion'] === '') {
        $err[] = 'El pasillo o ubicación es obligatorio.';
    } elseif (mb_strlen($d['ubicacion']) > 150) {
        $err[] = 'La ubicación es demasiado larga (máximo 150 caracteres).';
    }
    if (!in_array($d['estado'], ESTADOS_F, true)) {
        $err[] = 'Seleccione un estado válido.';
    }
    return [$d, $err];
}

// ---- Proveedores ----
function validar_proveedor(PDO $pdo, array $p, int $idActual = 0): array
{
    $d = [
        'tipo_doc'  => $p['tipo_doc'] ?? '',
        'documento' => trim($p['documento'] ?? ''),
        'nombre'    => trim($p['nombre'] ?? ''),
        'direccion' => trim($p['direccion'] ?? ''),
        'estado'    => $p['estado'] ?? '',
        'encargado' => trim($p['encargado'] ?? ''),
        'telefono'  => trim($p['telefono'] ?? ''),
        'email'     => trim($p['email'] ?? ''),
    ];
    $err = [];

    if (!in_array($d['tipo_doc'], TIPOS_DOC, true)) {
        $err[] = 'Seleccione un tipo de documento.';
    }
    if ($d['documento'] === '') {
        $err[] = 'El número de documento es obligatorio.';
    } elseif (mb_strlen($d['documento']) > 35) {
        $err[] = 'El número de documento es demasiado largo (máximo 35 caracteres).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM proveedor WHERE proveedor_numero_documento = ? AND proveedor_id <> ?');
        $st->execute([$d['documento'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ya existe un proveedor con ese número de documento.';
        }
    }
    if ($d['nombre'] === '') {
        $err[] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($d['nombre']) > 100) {
        $err[] = 'El nombre es demasiado largo (máximo 100 caracteres).';
    }
    if (mb_strlen($d['direccion']) > 150) {
        $err[] = 'La dirección es demasiado larga (máximo 150 caracteres).';
    }
    if (!in_array($d['estado'], ESTADOS, true)) {
        $err[] = 'Seleccione un estado válido.';
    }
    if (mb_strlen($d['encargado']) > 100) {
        $err[] = 'El nombre del encargado es demasiado largo (máximo 100 caracteres).';
    }
    if (mb_strlen($d['telefono']) > 20) {
        $err[] = 'El teléfono es demasiado largo (máximo 20 caracteres).';
    }
    if ($d['email'] !== '' && (mb_strlen($d['email']) > 50 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL))) {
        $err[] = 'El email no es válido (máximo 50 caracteres).';
    }
    return [$d, $err];
}

// ---- Clientes ----
function validar_cliente(PDO $pdo, array $p, int $idActual = 0): array
{
    $d = [
        'tipo_doc'  => $p['tipo_doc'] ?? '',
        'documento' => trim($p['documento'] ?? ''),
        'nombres'   => trim($p['nombres'] ?? ''),
        'apellidos' => trim($p['apellidos'] ?? ''),
        'provincia' => trim($p['provincia'] ?? ''),
        'ciudad'    => trim($p['ciudad'] ?? ''),
        'direccion' => trim($p['direccion'] ?? ''),
        'telefono'  => trim($p['telefono'] ?? ''),
        'email'     => trim($p['email'] ?? ''),
    ];
    $err = [];

    if (!in_array($d['tipo_doc'], TIPOS_DOC, true)) {
        $err[] = 'Seleccione un tipo de documento.';
    }
    if ($d['documento'] === '') {
        $err[] = 'El número de documento es obligatorio.';
    } elseif (mb_strlen($d['documento']) > 35) {
        $err[] = 'El número de documento es demasiado largo (máximo 35 caracteres).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM cliente WHERE cliente_numero_documento = ? AND cliente_id <> ?');
        $st->execute([$d['documento'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ya existe un cliente con ese número de documento.';
        }
    }
    foreach (['nombres' => ['Los nombres', 50], 'apellidos' => ['Los apellidos', 50],
              'provincia' => ['El estado, provincia o departamento', 30], 'ciudad' => ['La ciudad o distrito', 30],
              'direccion' => ['La dirección', 70], 'telefono' => ['El teléfono', 20]] as $campo => [$nombre, $max]) {
        if ($d[$campo] === '') {
            $err[] = "$nombre es obligatorio.";
        } elseif (mb_strlen($d[$campo]) > $max) {
            $err[] = "$nombre es demasiado largo (máximo $max caracteres).";
        }
    }
    if ($d['email'] !== '' && (mb_strlen($d['email']) > 50 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL))) {
        $err[] = 'El email no es válido (máximo 50 caracteres).';
    }
    return [$d, $err];
}

// ---- Usuarios ----
// $nuevo = true exige contraseña; al actualizar, una contraseña vacía conserva la actual.
function validar_usuario(PDO $pdo, array $p, bool $nuevo, int $idActual = 0): array
{
    $d = [
        'tipo_doc'  => $p['tipo_doc'] ?? '',
        'documento' => trim($p['documento'] ?? ''),
        'cargo'     => $p['cargo'] ?? '',
        'nombres'   => trim($p['nombres'] ?? ''),
        'apellidos' => trim($p['apellidos'] ?? ''),
        'telefono'  => trim($p['telefono'] ?? ''),
        'genero'    => $p['genero'] ?? '',
        'caja_id'   => trim($p['caja_id'] ?? ''),
        'usuario'   => trim($p['usuario'] ?? ''),
        'email'     => trim($p['email'] ?? ''),
        'estado'    => $p['estado'] ?? '',
        'avatar'    => $p['avatar'] ?? '',
    ];
    $clave  = (string) ($p['clave'] ?? '');
    $clave2 = (string) ($p['clave2'] ?? '');
    $err = [];

    if (!in_array($d['tipo_doc'], TIPOS_DOC, true)) {
        $err[] = 'Seleccione un tipo de documento.';
    }
    if ($d['documento'] === '') {
        $err[] = 'El número de documento es obligatorio.';
    } elseif (mb_strlen($d['documento']) > 35) {
        $err[] = 'El número de documento es demasiado largo (máximo 35 caracteres).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE usuario_numero_documento = ? AND usuario_id <> ?');
        $st->execute([$d['documento'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ya existe un usuario con ese número de documento.';
        }
    }
    if (!in_array($d['cargo'], CARGOS, true)) {
        $err[] = 'Seleccione un cargo.';
    }
    foreach (['nombres' => 'Los nombres', 'apellidos' => 'Los apellidos'] as $campo => $nombre) {
        if ($d[$campo] === '') {
            $err[] = "$nombre son obligatorios.";
        } elseif (mb_strlen($d[$campo]) > 50) {
            $err[] = "$nombre son demasiado largos (máximo 50 caracteres).";
        }
    }
    if (mb_strlen($d['telefono']) > 20) {
        $err[] = 'El teléfono es demasiado largo (máximo 20 caracteres).';
    }
    if (!in_array($d['genero'], GENEROS, true)) {
        $err[] = 'Seleccione el género.';
    }

    // Caja de ventas: debe existir y estar habilitada (o ser la que ya tenía el usuario)
    if (!ctype_digit($d['caja_id'])) {
        $err[] = 'Seleccione una caja de ventas.';
    } else {
        $st = $pdo->prepare("SELECT COUNT(*) FROM caja WHERE caja_id = ? AND (caja_estado = 'Habilitada'
                             OR caja_id = (SELECT caja_id FROM usuario WHERE usuario_id = ?))");
        $st->execute([(int) $d['caja_id'], $idActual]);
        if ($st->fetchColumn() == 0) {
            $err[] = 'La caja seleccionada no existe o está deshabilitada.';
        }
    }

    // Cuenta
    if (!preg_match('/^[A-Za-z0-9._-]{4,30}$/', $d['usuario'])) {
        $err[] = 'El nombre de usuario debe tener de 4 a 30 caracteres (letras, números, punto, guion o guion bajo).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE usuario_usuario = ? AND usuario_id <> ?');
        $st->execute([$d['usuario'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ese nombre de usuario ya está en uso.';
        }
    }
    if ($d['email'] !== '') {
        if (mb_strlen($d['email']) > 50 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $err[] = 'El email no es válido (máximo 50 caracteres).';
        } else {
            $st = $pdo->prepare('SELECT COUNT(*) FROM usuario WHERE usuario_email = ? AND usuario_id <> ?');
            $st->execute([$d['email'], $idActual]);
            if ($st->fetchColumn() > 0) {
                $err[] = 'Ese email ya está registrado en otro usuario.';
            }
        }
    }
    if ($nuevo || $clave !== '' || $clave2 !== '') {
        if (mb_strlen($clave) < 7) {
            $err[] = 'La contraseña debe tener al menos 7 caracteres.';
        } elseif (strlen($clave) > 72) {
            $err[] = 'La contraseña es demasiado larga (máximo 72 caracteres).';
        } elseif ($clave !== $clave2) {
            $err[] = 'Las contraseñas no coinciden.';
        }
    }
    if (!in_array($d['estado'], ESTADOS_CUENTA, true)) {
        $err[] = 'Seleccione el estado de la cuenta.';
    }
    if (!preg_match('/^img\/avatares\/avatar([1-9]|1[0-2])\.svg$/', $d['avatar'])) {
        $err[] = 'Seleccione un avatar.';
    }
    return [$d, $clave, $err];
}

// Solo los administradores pueden gestionar usuarios
function exigir_admin(): void
{
    if (($_SESSION['cargo'] ?? '') !== 'Administrador') {
        flash('error', 'Solo un administrador puede gestionar usuarios.');
        ir('panel.php');
    }
}

// ======================= Ventas y Cotizaciones =======================

// Código aleatorio de 10 caracteres (sin letras ni números que se confunden)
function codigo_aleatorio(): string
{
    $c = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $s = '';
    for ($i = 0; $i < 10; $i++) {
        $s .= $c[random_int(0, strlen($c) - 1)];
    }
    return $s;
}

// Precio unitario en centavos: mayoreo, o precio de venta con el descuento del producto
function precio_unitario_cents(array $p, bool $mayoreo): int
{
    if ($mayoreo) {
        return (int) round((float) $p['producto_precio_mayoreo'] * 100);
    }
    $precio = (float) $p['producto_precio_venta'] * (100 - (int) $p['producto_descuento']) / 100;
    return (int) round($precio * 100);
}

// Los precios incluyen IGV. $base = suma de cantidad × precio (en centavos).
// Subtotal + IGV - Descuento = Total
function totales_pos(int $baseCents, int $descuentoPct): array
{
    $desc = (int) round($baseCents * $descuentoPct / 100);
    $sub  = (int) round($baseCents / (1 + IGV));
    return ['descuento' => $desc, 'total' => $baseCents - $desc, 'subtotal' => $sub, 'igv' => $baseCents - $sub];
}

// Lee y valida los productos del carrito (JSON enviado por el formulario).
// Devuelve [líneas por producto, errores]. Solo un administrador puede cambiar el precio.
function leer_items_pos(PDO $pdo, $json, bool $mayoreo, bool $admin, bool $verStock, bool $bloquear): array
{
    $items = is_string($json) ? json_decode($json, true) : null;
    $lineas = [];
    $err = [];
    if (!is_array($items) || !$items) {
        return [[], ['Agregue al menos un producto.']];
    }
    $sql = 'SELECT * FROM producto WHERE producto_id = ?' . ($bloquear ? ' FOR UPDATE' : '');
    $st = $pdo->prepare($sql);
    foreach ($items as $it) {
        $pid  = (int) ($it['id'] ?? 0);
        $cant = $it['cantidad'] ?? '';
        if ($pid <= 0 || !is_numeric($cant) || (int) $cant != $cant || (int) $cant < 1 || (int) $cant > 999999) {
            return [[], ['Hay productos con una cantidad no válida.']];
        }
        $st->execute([$pid]);
        $p = $st->fetch();
        if (!$p) {
            return [[], ['Uno de los productos ya no existe.']];
        }
        if ($p['producto_estado'] !== 'Habilitado') {
            return [[], ['El producto «' . $p['producto_nombre'] . '» está deshabilitado.']];
        }
        $cents = precio_unitario_cents($p, $mayoreo);
        if ($admin && isset($it['precio']) && is_numeric($it['precio']) && (float) $it['precio'] >= 0 && (float) $it['precio'] <= 999999999) {
            $cents = (int) round((float) $it['precio'] * 100);
        }
        if (isset($lineas[$pid])) {
            $lineas[$pid]['cantidad'] += (int) $cant;
            $lineas[$pid]['cents'] = $cents;
        } else {
            $lineas[$pid] = [
                'id' => $pid, 'codigo' => $p['producto_codigo'], 'nombre' => $p['producto_nombre'],
                'cantidad' => (int) $cant, 'cents' => $cents,
                'compra_cents' => (int) round((float) $p['producto_precio_compra'] * 100),
                'stock' => (int) $p['producto_stock_total'],
            ];
        }
    }
    if ($verStock) {
        foreach ($lineas as $l) {
            if ($l['cantidad'] > $l['stock']) {
                $err[] = 'Stock insuficiente de «' . $l['nombre'] . '» (disponible: ' . $l['stock'] . ').';
            }
        }
    }
    return [$lineas, $err];
}

// Fecha + hora guardadas -> "04-11-2026 03:45 pm"
function fecha_hora_pe(string $fecha, string $hora): string
{
    $t = strtotime($fecha);
    return ($t ? date('d-m-Y', $t) : $fecha) . ' ' . $hora;
}

// Etiqueta de estado de una venta
function insignia_estado(string $estado): string
{
    $clase = ['Pagada' => 'estado-pagada', 'Pendiente' => 'estado-pendiente', 'Anulada' => 'estado-anulada'][$estado] ?? '';
    return '<span class="insignia-estado ' . $clase . '">' . e($estado) . '</span>';
}

// Los clientes para el selector de ventas y cotizaciones
function lista_clientes(PDO $pdo): array
{
    return $pdo->query('SELECT cliente_id, cliente_nombre, cliente_apellido, cliente_numero_documento FROM cliente ORDER BY cliente_id')->fetchAll();
}

// La caja del usuario que inició sesión
function caja_actual(PDO $pdo): ?array
{
    $st = $pdo->prepare('SELECT * FROM caja WHERE caja_id = ?');
    $st->execute([(int) ($_SESSION['caja_id'] ?? 0)]);
    $c = $st->fetch();
    return $c ?: null;
}
