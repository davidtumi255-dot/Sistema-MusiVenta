<?php
// Funciones de la tienda del cliente (catálogo, carrito, compras y devoluciones)

const CAJA_ONLINE = 'Tienda en línea';   // caja donde se registran las compras y reembolsos de los clientes

// Cantidad de unidades en el carrito
function carrito_unidades(): int
{
    return array_sum($_SESSION['carrito'] ?? []);
}

// Crea la ficha de cliente (tabla cliente) que usan las ventas y los reportes del panel
function crear_cliente(PDO $pdo, string $nombres, string $apellidos, string $email,
                       string $tipoDoc = 'Otro', string $documento = 'N/A', string $telefono = ''): int
{
    $pdo->prepare(
        "INSERT INTO cliente (cliente_tipo_documento, cliente_numero_documento, cliente_nombre, cliente_apellido,
            cliente_provincia, cliente_ciudad, cliente_direccion, cliente_telefono, cliente_email)
         VALUES (?, ?, ?, ?, 'N/A', 'N/A', 'N/A', ?, ?)"
    )->execute([$tipoDoc !== '' ? mb_substr($tipoDoc, 0, 20) : 'Otro', $documento !== '' ? $documento : 'N/A', $nombres, $apellidos,
        $telefono !== '' ? $telefono : 'N/A', $email !== '' ? $email : 'N/A']);
    return (int) $pdo->lastInsertId();
}

// Ficha de cliente de la sesión actual (si la cuenta no la tiene todavía, la crea)
function cliente_id_sesion(PDO $pdo): int
{
    $st = $pdo->prepare('SELECT usuario_nombre, usuario_apellido, usuario_email, usuario_tipo_documento, usuario_numero_documento, usuario_telefono, cliente_id FROM usuario WHERE usuario_id = ?');
    $st->execute([$_SESSION['usuario_id']]);
    $u = $st->fetch();
    if (!$u) {
        throw new RuntimeException('Su cuenta ya no existe.');
    }
    if ($u['cliente_id']) {
        $st = $pdo->prepare('SELECT COUNT(*) FROM cliente WHERE cliente_id = ?');
        $st->execute([(int) $u['cliente_id']]);
        if ($st->fetchColumn() > 0) {
            return (int) $u['cliente_id'];
        }
    }
    $id = crear_cliente($pdo, $u['usuario_nombre'], $u['usuario_apellido'], $u['usuario_email'],
        (string) $u['usuario_tipo_documento'], (string) $u['usuario_numero_documento'], (string) $u['usuario_telefono']);
    $pdo->prepare('UPDATE usuario SET cliente_id = ? WHERE usuario_id = ?')->execute([$id, $_SESSION['usuario_id']]);
    return $id;
}

// Caja "Tienda en línea" (si no existe, se crea)
function caja_online(PDO $pdo): array
{
    $sql = 'SELECT * FROM caja WHERE caja_nombre = ? ORDER BY caja_id LIMIT 1 FOR UPDATE';
    $st = $pdo->prepare($sql);
    $st->execute([CAJA_ONLINE]);
    $c = $st->fetch();
    if (!$c) {
        $numero = (int) $pdo->query('SELECT COALESCE(MAX(caja_numero), 0) + 1 FROM caja')->fetchColumn();
        $pdo->prepare("INSERT INTO caja (caja_numero, caja_nombre, caja_efectivo, caja_estado) VALUES (?, ?, 0, 'Habilitada')")
            ->execute([$numero, CAJA_ONLINE]);
        $st->execute([CAJA_ONLINE]);
        $c = $st->fetch();
    }
    return $c;
}

// Productos del carrito con su precio actual. Devuelve [líneas, total en centavos].
// Los productos que ya no se pueden comprar se sacan del carrito.
function carrito_detalle(PDO $pdo): array
{
    $lineas = [];
    $total = 0;
    $st = $pdo->prepare("SELECT * FROM producto WHERE producto_id = ? AND producto_estado = 'Habilitado'");
    foreach (($_SESSION['carrito'] ?? []) as $pid => $cant) {
        $st->execute([(int) $pid]);
        $p = $st->fetch();
        if (!$p || (int) $p['producto_stock_total'] < 1) {
            unset($_SESSION['carrito'][$pid]);
            continue;
        }
        $cant = min((int) $cant, (int) $p['producto_stock_total']);
        $_SESSION['carrito'][$pid] = $cant;
        $cents = precio_unitario_cents($p, false);
        $lineas[] = ['p' => $p, 'cantidad' => $cant, 'cents' => $cents, 'subtotal' => $cents * $cant];
        $total += $cents * $cant;
    }
    return [$lineas, $total];
}

// Solo se permite volver a páginas de la tienda
function volver_tienda(string $destino): string
{
    return preg_match('/^tienda[a-z_]*\.php(\?[A-Za-z0-9=&%_.+-]*)?$/', $destino) ? $destino : 'tienda.php';
}
