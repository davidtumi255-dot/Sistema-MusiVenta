<?php
// Genera los reportes en PDF (los pide reporte_form.php)
require __DIR__ . '/../php1/inicio.php';
require __DIR__ . '/../php1/pdf_simple.php';

function fallo(string $mensaje): void
{
    http_response_code(400);
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Reporte</title></head>'
       . '<body style="font-family:Arial,sans-serif;padding:30px;"><h2>No se pudo generar el reporte</h2><p>'
       . e($mensaje) . '</p><p><a href="javascript:window.close()">Cerrar esta pestaña</a></p></body></html>';
    exit;
}

// Ventas (sin anuladas) entre dos fechas. $cond = [[sql, valor], ...]
function ventas_para_reporte(PDO $pdo, string $desde, string $hasta, array $cond = []): array
{
    $where = ["v.venta_estado <> 'Anulada'", 'v.venta_fecha BETWEEN ? AND ?'];
    $params = [$desde, $hasta];
    foreach ($cond as [$sql, $valor]) {
        $where[] = $sql;
        $params[] = $valor;
    }
    $st = $pdo->prepare(
        'SELECT v.venta_codigo, v.venta_fecha, v.venta_hora, v.venta_tipo, v.venta_estado, v.venta_total,
                c.cliente_nombre, c.cliente_apellido, u.usuario_nombre, u.usuario_apellido,
                COALESCE((SELECT SUM(d.venta_detalle_cantidad * d.venta_detalle_precio_compra) FROM venta_detalle d WHERE d.venta_codigo = v.venta_codigo), 0) AS costo
         FROM venta v
         INNER JOIN cliente c ON c.cliente_id = v.cliente_id
         INNER JOIN usuario u ON u.usuario_id = v.usuario_id
         WHERE ' . implode(' AND ', $where) . '
         ORDER BY v.venta_fecha, v.venta_id'
    );
    $st->execute($params);
    return $st->fetchAll();
}

// Movimientos de efectivo entre dos fechas
function movimientos_para_reporte(PDO $pdo, string $desde, string $hasta, array $cond = []): array
{
    $where = ['m.movimiento_fecha BETWEEN ? AND ?'];
    $params = [$desde, $hasta];
    foreach ($cond as [$sql, $valor]) {
        $where[] = $sql;
        $params[] = $valor;
    }
    $st = $pdo->prepare(
        'SELECT m.*, c.caja_numero, u.usuario_nombre, u.usuario_apellido
         FROM movimiento m
         INNER JOIN caja c ON c.caja_id = m.caja_id
         INNER JOIN usuario u ON u.usuario_id = m.usuario_id
         WHERE ' . implode(' AND ', $where) . '
         ORDER BY m.movimiento_fecha, m.movimiento_id'
    );
    $st->execute($params);
    return $st->fetchAll();
}

function pdf_de_ventas(string $titulo, array $lineas, array $ventas): PdfSimple
{
    $pdf = new PdfSimple($titulo, $lineas);
    $total = 0;
    $costo = 0;
    $filas = [];
    foreach ($ventas as $i => $v) {
        $total += (int) round((float) $v['venta_total'] * 100);
        $costo += (int) round((float) $v['costo'] * 100);
        $filas[] = [
            $i + 1, $v['venta_codigo'], fecha_hora_pe($v['venta_fecha'], $v['venta_hora']),
            $v['cliente_nombre'] . ' ' . $v['cliente_apellido'], $v['usuario_nombre'] . ' ' . $v['usuario_apellido'],
            $v['venta_tipo'], $v['venta_estado'], soles((float) $v['venta_total']),
        ];
    }
    $pdf->resumen([
        'Ventas realizadas'    => count($ventas),
        'Total en ventas'      => soles($total / 100),
        'Costo de ventas'      => soles($costo / 100),
        'Ganancias'            => soles(($total - $costo) / 100),
    ]);
    $pdf->tabla(
        [['#', 4, 'C'], ['Código', 13], ['Fecha', 17], ['Cliente', 19], ['Vendedor', 19], ['Tipo', 8], ['Estado', 9], ['Total', 11, 'R']],
        $filas,
        $ventas ? ['', '', '', '', '', '', 'Total', soles($total / 100)] : []
    );
    return $pdf;
}

function pdf_de_movimientos(string $titulo, array $lineas, array $movs): PdfSimple
{
    $pdf = new PdfSimple($titulo, $lineas, true);
    $entradas = 0;
    $retiros = 0;
    $filas = [];
    foreach ($movs as $i => $m) {
        $cents = (int) round((float) $m['movimiento_cantidad'] * 100);
        if ($m['movimiento_tipo'] === 'Retiro de efectivo') { $retiros += $cents; } else { $entradas += $cents; }
        $filas[] = [
            $i + 1, 'Caja N.' . $m['caja_numero'], fecha_hora_pe($m['movimiento_fecha'], $m['movimiento_hora']), $m['movimiento_tipo'],
            soles($m['movimiento_anterior']), soles($m['movimiento_cantidad']), soles($m['movimiento_actual']),
            $m['usuario_nombre'] . ' ' . $m['usuario_apellido'], $m['movimiento_motivo'],
        ];
    }
    $pdf->resumen([
        'Movimientos'           => count($movs),
        'Entradas de efectivo'  => soles($entradas / 100),
        'Retiros de efectivo'   => soles($retiros / 100),
    ]);
    $pdf->tabla(
        [['#', 4, 'C'], ['Caja', 9], ['Fecha y hora', 15], ['Tipo', 13], ['E. anterior', 11, 'R'], ['Cantidad', 11, 'R'], ['E. actual', 11, 'R'], ['Usuario', 16], ['Motivo', 20]],
        $filas
    );
    return $pdf;
}

// ---------------------------------------------------------------- datos recibidos
$r       = $_GET['r'] ?? '';
$desde   = trim($_GET['desde'] ?? '');
$hasta   = trim($_GET['hasta'] ?? '');
$tipoRep = $_GET['tipo_rep'] ?? 'ventas';
$orden   = $_GET['orden'] ?? 'nombre_asc';

if (!in_array($r, ['general', 'historial', 'usuarios', 'clientes', 'cajas', 'cajasusuarios', 'inventario', 'costo'], true)) {
    fallo('Reporte no válido.');
}
$conFechas = !in_array($r, ['inventario', 'costo'], true);
if ($conFechas) {
    $err = validar_rango($desde, $hasta);
    if ($err !== '') {
        fallo($err);
    }
}

$empresa = '';
try {
    $empresa = (string) $pdo->query('SELECT empresa_nombre FROM empresa LIMIT 1')->fetchColumn();
} catch (Throwable $ex) {
    $empresa = '';
}
$empresa = $empresa !== '' ? $empresa : 'MusiVenta - Instrumentos Musicales';
$lineas = [$empresa, 'Reporte generado por: ' . $_SESSION['nombre']];
if ($conFechas) {
    $lineas[] = 'Periodo: del ' . fecha_pe($desde) . ' al ' . fecha_pe($hasta);
}

// Usuario, caja y cliente elegidos
$usuario = $caja = $cliente = null;
if (in_array($r, ['usuarios', 'cajasusuarios'], true)) {
    $st = $pdo->prepare('SELECT * FROM usuario WHERE usuario_id = ?');
    $st->execute([(int) ($_GET['usuario'] ?? 0)]);
    $usuario = $st->fetch();
    if (!$usuario) { fallo('Seleccione un usuario.'); }
    $lineas[] = 'Usuario: ' . $usuario['usuario_nombre'] . ' ' . $usuario['usuario_apellido'];
}
if (in_array($r, ['cajas', 'cajasusuarios'], true)) {
    $st = $pdo->prepare('SELECT * FROM caja WHERE caja_id = ?');
    $st->execute([(int) ($_GET['caja'] ?? 0)]);
    $caja = $st->fetch();
    if (!$caja) { fallo('Seleccione una caja.'); }
    $lineas[] = 'Caja: N.' . $caja['caja_numero'] . ' - ' . $caja['caja_nombre'];
}
if ($r === 'clientes') {
    $st = $pdo->prepare('SELECT * FROM cliente WHERE cliente_id = ?');
    $st->execute([(int) ($_GET['cliente'] ?? 0)]);
    $cliente = $st->fetch();
    if (!$cliente) { fallo('Seleccione un cliente.'); }
    $lineas[] = 'Cliente: ' . $cliente['cliente_nombre'] . ' ' . $cliente['cliente_apellido'] . ' (' . $cliente['cliente_numero_documento'] . ')';
}

$archivo = 'reporte_' . $r . '_' . date('Ymd_His') . '.pdf';

// ---------------------------------------------------------------- cada reporte
switch ($r) {
    case 'general':
        pdf_de_ventas('Reporte general de ventas', $lineas, ventas_para_reporte($pdo, $desde, $hasta))->salida($archivo);
        break;

    case 'historial':
        if (!in_array($tipoRep, ['todas', 'contado', 'credito'], true)) { $tipoRep = 'todas'; }
        $cond = [];
        if ($tipoRep === 'contado') { $cond[] = ["v.venta_tipo = ?", 'Contado']; }
        if ($tipoRep === 'credito') { $cond[] = ["v.venta_tipo = ?", 'Crédito']; }
        $lineas[] = 'Tipo: ' . ['todas' => 'Todas las ventas (Contado y Crédito)', 'contado' => 'Ventas al contado', 'credito' => 'Ventas al crédito'][$tipoRep];
        pdf_de_ventas('Reporte historial de ventas', $lineas, ventas_para_reporte($pdo, $desde, $hasta, $cond))->salida($archivo);
        break;

    case 'usuarios':
    case 'clientes':
    case 'cajas':
    case 'cajasusuarios':
        if (!in_array($tipoRep, ['ventas', 'movimientos'], true) || ($r === 'clientes' && $tipoRep !== 'ventas')) { $tipoRep = 'ventas'; }
        $condV = [];
        $condM = [];
        if ($usuario) { $condV[] = ['v.usuario_id = ?', (int) $usuario['usuario_id']]; $condM[] = ['m.usuario_id = ?', (int) $usuario['usuario_id']]; }
        if ($caja)    { $condV[] = ['v.caja_id = ?', (int) $caja['caja_id']];          $condM[] = ['m.caja_id = ?', (int) $caja['caja_id']]; }
        if ($cliente) { $condV[] = ['v.cliente_id = ?', (int) $cliente['cliente_id']]; }
        $nombres = ['usuarios' => 'por usuario', 'clientes' => 'por cliente', 'cajas' => 'por caja', 'cajasusuarios' => 'por caja y usuario'];
        if ($tipoRep === 'movimientos') {
            pdf_de_movimientos('Reporte de movimientos ' . $nombres[$r], $lineas, movimientos_para_reporte($pdo, $desde, $hasta, $condM))->salida($archivo);
        } else {
            pdf_de_ventas('Reporte de ventas ' . $nombres[$r], $lineas, ventas_para_reporte($pdo, $desde, $hasta, $condV))->salida($archivo);
        }
        break;

    case 'inventario':
    case 'costo':
        if (!isset(ORDEN_INVENTARIO[$orden])) { $orden = 'nombre_asc'; }
        $lineas[] = 'Ordenado por: ' . ORDEN_INVENTARIO[$orden][0];
        $prods = $pdo->query(
            'SELECT p.*, c.categoria_nombre FROM producto p LEFT JOIN categoria c ON c.categoria_id = p.categoria_id ORDER BY ' . ORDEN_INVENTARIO[$orden][1]
        )->fetchAll();
        $unidades = 0;
        $filas = [];
        if ($r === 'inventario') {
            foreach ($prods as $i => $p) {
                $unidades += (int) $p['producto_stock_total'];
                $filas[] = [$i + 1, $p['producto_codigo'], $p['producto_nombre'], $p['categoria_nombre'] ?? '', (int) $p['producto_stock_total'],
                            soles($p['producto_precio_compra']), soles($p['producto_precio_venta'])];
            }
            $pdf = new PdfSimple('Reporte de inventario', $lineas);
            $pdf->resumen(['Productos registrados' => count($prods), 'Unidades en stock' => $unidades]);
            $pdf->tabla(
                [['#', 4, 'C'], ['Código', 14], ['Producto', 28], ['Categoría', 18], ['Stock', 8, 'R'], ['P. compra', 14, 'R'], ['P. venta', 14, 'R']],
                $filas
            );
        } else {
            $costoTotal = 0;
            foreach ($prods as $i => $p) {
                $stock = (int) $p['producto_stock_total'];
                $costo = (int) round($stock * (float) $p['producto_precio_compra'] * 100);
                $unidades += $stock;
                $costoTotal += $costo;
                $filas[] = [$i + 1, $p['producto_codigo'], $p['producto_nombre'], $stock, soles($p['producto_precio_compra']), soles($costo / 100)];
            }
            $pdf = new PdfSimple('Reporte de costo de inventario', $lineas);
            $pdf->resumen(['Productos registrados' => count($prods), 'Unidades en stock' => $unidades, 'Costo total del inventario' => soles($costoTotal / 100)]);
            $pdf->tabla(
                [['#', 4, 'C'], ['Código', 16], ['Producto', 34], ['Stock', 9, 'R'], ['P. compra', 15, 'R'], ['Costo total', 17, 'R']],
                $filas,
                $prods ? ['', '', 'Total', $unidades, '', soles($costoTotal / 100)] : []
            );
        }
        $pdf->salida($archivo);
        break;
}
