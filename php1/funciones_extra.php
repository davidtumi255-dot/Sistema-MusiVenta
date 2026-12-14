<?php
// Funciones de Movimientos en cajas, Devoluciones, Kardex y Reportes

const TIPOS_MOV = ['Entrada de efectivo', 'Retiro de efectivo'];
const MESES = [1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril', 5 => 'mayo', 6 => 'junio',
               7 => 'julio', 8 => 'agosto', 9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'];

// Texto con decimales (o con coma) -> centavos enteros. Devuelve null si no es un número válido.
function a_centavos($valor): ?int
{
    $v = str_replace(',', '.', trim((string) $valor));
    if ($v === '' || !is_numeric($v)) {
        return null;
    }
    return (int) round((float) $v * 100);
}

// Valida un rango de fechas AAAA-MM-DD. Devuelve mensaje de error o '' si está bien.
function validar_rango(string $desde, string $hasta): string
{
    if (!fecha_valida($desde) || !fecha_valida($hasta)) {
        return 'Ingrese la fecha inicial y la fecha final.';
    }
    if ($desde > $hasta) {
        return 'La fecha inicial no puede ser mayor que la final.';
    }
    return '';
}

// Insignia (i) que muestra el motivo al hacer clic
function boton_motivo(string $motivo): string
{
    $m = $motivo === '' ? 'Sin motivo' : $motivo;
    return '<button type="button" class="btn-info" title="' . e($m) . '" data-motivo="' . e($m) . '" onclick="alert(this.dataset.motivo)">i</button>';
}

// ---- Reportes ----

// Orden de los reportes de inventario: clave => [texto, ORDER BY]
const ORDEN_INVENTARIO = [
    'nombre_asc'  => ['Nombre (ascendente)', 'p.producto_nombre ASC'],
    'nombre_desc' => ['Nombre (descendente)', 'p.producto_nombre DESC'],
    'stock_asc'   => ['Stock (de menor a mayor)', 'p.producto_stock_total ASC, p.producto_nombre ASC'],
    'stock_desc'  => ['Stock (de mayor a menor)', 'p.producto_stock_total DESC, p.producto_nombre ASC'],
    'precio_asc'  => ['Precio de venta (de menor a mayor)', 'p.producto_precio_venta ASC, p.producto_nombre ASC'],
    'precio_desc' => ['Precio de venta (de mayor a menor)', 'p.producto_precio_venta DESC, p.producto_nombre ASC'],
];

// Cantidad de ventas, total vendido y costo de lo vendido entre dos fechas (sin contar ventas anuladas)
function resumen_ventas(PDO $pdo, string $desde, string $hasta): array
{
    $st = $pdo->prepare(
        "SELECT v.venta_total,
                COALESCE((SELECT SUM(d.venta_detalle_cantidad * d.venta_detalle_precio_compra) FROM venta_detalle d WHERE d.venta_codigo = v.venta_codigo), 0) AS costo
         FROM venta v
         WHERE v.venta_estado <> 'Anulada' AND v.venta_fecha BETWEEN ? AND ?"
    );
    $st->execute([$desde, $hasta]);
    $n = 0;
    $total = 0;
    $costo = 0;
    foreach ($st->fetchAll() as $f) {
        $n++;
        $total += (int) round((float) $f['venta_total'] * 100);
        $costo += (int) round((float) $f['costo'] * 100);
    }
    return ['n' => $n, 'total' => $total / 100, 'costo' => $costo / 100, 'ganancia' => ($total - $costo) / 100];
}
