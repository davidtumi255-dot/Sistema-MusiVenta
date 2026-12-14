<?php
// Funciones de ayuda compartidas por las páginas del sistema

const STOCK_MINIMO = 5;
const UNIDADES = ['Unidad', 'Par', 'Juego', 'Set', 'Caja', 'Paquete', 'Frasco'];
const ESTADOS  = ['Habilitado', 'Deshabilitado'];

// Escapa texto para mostrarlo en HTML de forma segura
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// ---- Protección CSRF para los formularios ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_validar(): void
{
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) {
        http_response_code(400);
        die('Solicitud no válida. Recargue la página e intente de nuevo.');
    }
}

// ---- Mensajes y redirecciones ----
function flash(string $tipo, string $mensaje): void
{
    $_SESSION['flash'] = [$tipo, $mensaje];
}

function ir(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// ---- Productos ----

// Valida los datos del formulario de producto. Devuelve [datos, errores].
function validar_producto(PDO $pdo, array $p, int $idActual = 0): array
{
    $num = fn($v) => str_replace(',', '.', trim((string) $v));
    $d = [
        'codigo'         => trim($p['codigo'] ?? ''),
        'sku'            => trim($p['sku'] ?? ''),
        'nombre'         => trim($p['nombre'] ?? ''),
        'stock'          => trim($p['stock'] ?? ''),
        'stock_minimo'   => trim($p['stock_minimo'] ?? ''),
        'unidad'         => $p['unidad'] ?? '',
        'precio_compra'  => $num($p['precio_compra'] ?? ''),
        'precio_venta'   => $num($p['precio_venta'] ?? ''),
        'precio_mayoreo' => $num($p['precio_mayoreo'] ?? ''),
        'descuento'      => trim($p['descuento'] ?? ''),
        'marca'          => trim($p['marca'] ?? ''),
        'modelo'         => trim($p['modelo'] ?? ''),
        'color'          => trim($p['color'] ?? ''),
        'vence'          => ($p['vence'] ?? '0') === '1' ? '1' : '0',
        'fecha_venc'     => trim($p['fecha_venc'] ?? ''),
        'garantia_unidad'=> $p['garantia_unidad'] ?? '',
        'garantia'       => trim($p['garantia'] ?? ''),
        'estado'         => $p['estado'] ?? '',
        'proveedor_id'   => trim($p['proveedor_id'] ?? ''),
        'categoria_id'   => trim($p['categoria_id'] ?? ''),
    ];
    $err = [];

    // Código de barras (obligatorio y único)
    if ($d['codigo'] === '') {
        $err[] = 'El código de barras es obligatorio.';
    } elseif (mb_strlen($d['codigo']) > 77) {
        $err[] = 'El código de barras es demasiado largo (máximo 77 caracteres).';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM producto WHERE producto_codigo = ? AND producto_id <> ?');
        $st->execute([$d['codigo'], $idActual]);
        if ($st->fetchColumn() > 0) {
            $err[] = 'Ya existe un producto con ese código de barras.';
        }
    }
    if (mb_strlen($d['sku']) > 40) {
        $err[] = 'El SKU es demasiado largo (máximo 40 caracteres).';
    }

    if ($d['nombre'] === '') {
        $err[] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($d['nombre']) > 100) {
        $err[] = 'El nombre es demasiado largo (máximo 100 caracteres).';
    }

    if (!ctype_digit($d['stock']) || strlen($d['stock']) > 9) {
        $err[] = 'El stock debe ser un número entero (0 o más).';
    }
    if (!ctype_digit($d['stock_minimo']) || strlen($d['stock_minimo']) > 9) {
        $err[] = 'El stock mínimo debe ser un número entero (0 o más).';
    }
    if (!in_array($d['unidad'], UNIDADES, true)) {
        $err[] = 'Seleccione la presentación del producto.';
    }

    $preciosOk = true;
    foreach (['precio_compra' => 'compra', 'precio_venta' => 'venta', 'precio_mayoreo' => 'venta por mayoreo'] as $campo => $nombre) {
        if (!is_numeric($d[$campo]) || (float) $d[$campo] < 0 || (float) $d[$campo] > 999999999) {
            $err[] = "El precio de $nombre debe ser un número válido (0 o más).";
            $preciosOk = false;
        }
    }
    if ($preciosOk) {
        if ((float) $d['precio_venta'] < (float) $d['precio_compra']) {
            $err[] = 'El precio de venta no puede ser menor al precio de compra.';
        }
        if ((float) $d['precio_mayoreo'] < (float) $d['precio_compra']) {
            $err[] = 'El precio por mayoreo no puede ser menor al precio de compra.';
        }
    }
    if (!ctype_digit($d['descuento']) || (int) $d['descuento'] > 100) {
        $err[] = 'El descuento debe ser un número entero entre 0 y 100.';
    }

    if ($d['marca'] === '') {
        $err[] = 'La marca es obligatoria.';
    } elseif (mb_strlen($d['marca']) > 35) {
        $err[] = 'La marca es demasiado larga (máximo 35 caracteres).';
    }
    if (mb_strlen($d['modelo']) > 35) {
        $err[] = 'El modelo es demasiado largo (máximo 35 caracteres).';
    }
    if (mb_strlen($d['color']) > 30) {
        $err[] = 'El color es demasiado largo (máximo 30 caracteres).';
    }

    // Vencimiento
    if ($d['vence'] === '1') {
        if (!fecha_valida($d['fecha_venc'])) {
            $err[] = 'Ingrese una fecha de vencimiento válida.';
        }
    } else {
        $d['fecha_venc'] = '';
    }

    // Garantía de fábrica
    if (!in_array($d['garantia_unidad'], GARANTIA_UNIDADES, true)) {
        $err[] = 'Seleccione la unidad de tiempo de la garantía.';
    } elseif ($d['garantia_unidad'] === 'N/A') {
        $d['garantia'] = '0';
    } elseif (!ctype_digit($d['garantia']) || (int) $d['garantia'] > 999) {
        $err[] = 'El tiempo de garantía debe ser un número entre 0 y 999.';
    }

    if (!in_array($d['estado'], ESTADOS, true)) {
        $err[] = 'Seleccione un estado válido.';
    }

    if (!ctype_digit($d['proveedor_id'])) {
        $err[] = 'Seleccione un proveedor.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM proveedor WHERE proveedor_id = ?');
        $st->execute([(int) $d['proveedor_id']]);
        if ($st->fetchColumn() == 0) {
            $err[] = 'El proveedor seleccionado no existe.';
        }
    }
    if (!ctype_digit($d['categoria_id'])) {
        $err[] = 'Seleccione una categoría.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM categoria WHERE categoria_id = ?');
        $st->execute([(int) $d['categoria_id']]);
        if ($st->fetchColumn() == 0) {
            $err[] = 'La categoría seleccionada no existe.';
        }
    }

    return [$d, $err];
}

// Guarda la foto subida en img/productos/. Devuelve la ruta, o null si no hubo foto o hubo error.
function guardar_foto(array $f, ?string &$error = null): ?string
{
    $error = null;
    if (!isset($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $error = 'No se pudo subir la imagen.';
        return null;
    }
    if ($f['size'] > 3 * 1024 * 1024) {
        $error = 'La imagen no debe pesar más de 3 MB.';
        return null;
    }
    $info = @getimagesize($f['tmp_name']);
    $permitidos = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($permitidos[$info[2]])) {
        $error = 'La imagen debe ser JPG, PNG o WEBP.';
        return null;
    }
    $dir = dirname(__DIR__) . '/img/productos';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $nombre = 'prod_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $permitidos[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nombre)) {
        $error = 'No se pudo guardar la imagen en el servidor.';
        return null;
    }
    return 'img/productos/' . $nombre;
}

// Borra una foto de producto (solo dentro de img/productos/)
function borrar_foto(?string $ruta): void
{
    if ($ruta && strpos($ruta, 'img/productos/') === 0 && strpos($ruta, '..') === false) {
        $archivo = dirname(__DIR__) . '/' . $ruta;
        if (is_file($archivo)) {
            @unlink($archivo);
        }
    }
}
