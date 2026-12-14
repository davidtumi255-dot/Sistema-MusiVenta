<?php
// Generador de PDF muy sencillo (sin librerías externas): títulos, resúmenes y tablas con la fuente Helvetica.

class PdfSimple
{
    // Ancho de cada carácter (ASCII 32 a 126) de Helvetica, en milésimas de punto
    private const ANCHOS = [
        278, 278, 355, 556, 556, 889, 667, 191, 333, 333, 389, 584, 278, 333, 278, 278,
        556, 556, 556, 556, 556, 556, 556, 556, 556, 556, 278, 278, 584, 584, 584, 556,
        1015, 667, 667, 722, 722, 667, 611, 778, 722, 278, 500, 667, 556, 833, 722, 778,
        667, 778, 722, 667, 611, 722, 667, 944, 667, 667, 611, 278, 278, 278, 469, 556,
        333, 556, 556, 500, 556, 556, 278, 556, 556, 222, 222, 500, 222, 833, 556, 556,
        556, 556, 333, 500, 278, 556, 500, 722, 500, 500, 500, 334, 260, 334, 584,
    ];

    private array $paginas = [];
    private string $buf = '';
    private float $y = 0;
    private float $w;
    private float $h;
    private float $margen = 40;
    private string $titulo;
    private array $lineas;

    public function __construct(string $titulo, array $lineas = [], bool $horizontal = false)
    {
        $this->titulo = $titulo;
        $this->lineas = $lineas;
        $this->w = $horizontal ? 841.89 : 595.28;
        $this->h = $horizontal ? 595.28 : 841.89;
        $this->nuevaPagina();
    }

    // ---- utilidades de texto ----
    private function cp(string $s): string
    {
        $r = function_exists('iconv') ? @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $s) : false;
        if ($r === false) {
            $r = mb_convert_encoding($s, 'Windows-1252', 'UTF-8');
        }
        return $r;
    }

    private function esc(string $s): string
    {
        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $s);
    }

    private function ancho(string $s, float $size, bool $negrita): float
    {
        $t = 0;
        $n = strlen($s);
        for ($i = 0; $i < $n; $i++) {
            $c = ord($s[$i]);
            $t += ($c >= 32 && $c <= 126) ? self::ANCHOS[$c - 32] : 556;
        }
        return $t * $size / 1000 * ($negrita ? 1.07 : 1);
    }

    // Recorta el texto (con "...") para que quepa en $max puntos
    private function ajustar(string $s, float $max, float $size, bool $negrita): string
    {
        if ($this->ancho($s, $size, $negrita) <= $max) {
            return $s;
        }
        while ($s !== '' && $this->ancho($s . '...', $size, $negrita) > $max) {
            $s = substr($s, 0, -1);
        }
        return $s . '...';
    }

    // ---- operaciones de dibujo (y se mide desde arriba) ----
    private function num(float $n): string
    {
        return sprintf('%F', $n);
    }

    private function rectRelleno(float $x, float $y, float $ancho, float $alto, array $rgb): void
    {
        $this->buf .= sprintf("%F %F %F rg %F %F %F %F re f 0 g\n", $rgb[0], $rgb[1], $rgb[2], $x, $this->h - $y - $alto, $ancho, $alto);
    }

    private function linea(float $x1, float $y1, float $x2, float $y2): void
    {
        $this->buf .= sprintf("0.7 G 0.5 w %F %F m %F %F l S\n", $x1, $this->h - $y1, $x2, $this->h - $y2);
    }

    private function escribir(float $x, float $y, string $txt, float $size, bool $negrita = false, array $color = [0, 0, 0], string $alin = 'L', float $ancho = 0): void
    {
        $txt = $this->cp($txt);
        if ($ancho > 0) {
            $txt = $this->ajustar($txt, $ancho, $size, $negrita);
            $tw = $this->ancho($txt, $size, $negrita);
            if ($alin === 'R') { $x += $ancho - $tw; }
            elseif ($alin === 'C') { $x += ($ancho - $tw) / 2; }
        }
        $this->buf .= sprintf("BT %F %F %F rg /%s %F Tf %F %F Td (%s) Tj ET 0 g\n",
            $color[0], $color[1], $color[2], $negrita ? 'F2' : 'F1', $size, $x, $this->h - $y, $this->esc($txt));
    }

    // ---- páginas ----
    private function nuevaPagina(): void
    {
        if ($this->buf !== '') {
            $this->paginas[] = $this->buf;
        }
        $this->buf = '';
        $m = $this->margen;
        $this->escribir($m, $m + 14, $this->titulo, 16, true, [0.19, 0.31, 0.56]);
        $this->y = $m + 30;
        foreach ($this->lineas as $l) {
            $this->escribir($m, $this->y + 9, $l, 9, false, [0.3, 0.3, 0.3]);
            $this->y += 13;
        }
        $this->linea($m, $this->y + 2, $this->w - $m, $this->y + 2);
        $this->y += 14;
    }

    private function asegurar(float $alto): bool
    {
        if ($this->y + $alto > $this->h - $this->margen - 14) {
            $this->nuevaPagina();
            return true;
        }
        return false;
    }

    // ---- contenido ----
    public function subtitulo(string $txt): void
    {
        $this->asegurar(30);
        $this->escribir($this->margen, $this->y + 12, $txt, 12, true);
        $this->y += 20;
    }

    // Lista de datos "Etiqueta: valor"
    public function resumen(array $pares): void
    {
        foreach ($pares as $etiqueta => $valor) {
            $this->asegurar(16);
            $this->escribir($this->margen, $this->y + 10, $etiqueta . ':', 10, true);
            $this->escribir($this->margen + 190, $this->y + 10, (string) $valor, 10);
            $this->y += 15;
        }
        $this->y += 6;
    }

    // $cols = [[encabezado, peso, alineación L|R|C], ...]; $filas = arreglo de arreglos de texto; $pie = fila final opcional
    public function tabla(array $cols, array $filas, array $pie = []): void
    {
        $m = $this->margen;
        $total = $this->w - 2 * $m;
        $suma = 0;
        foreach ($cols as $c) { $suma += $c[1]; }
        $anchos = [];
        foreach ($cols as $c) { $anchos[] = $total * $c[1] / $suma; }

        $encabezado = function () use ($cols, $anchos, $m, $total): void {
            $this->rectRelleno($m, $this->y, $total, 18, [0.19, 0.31, 0.56]);
            $x = $m;
            foreach ($cols as $i => $c) {
                $this->escribir($x + 3, $this->y + 12.5, $c[0], 8.5, true, [1, 1, 1], $c[2] ?? 'L', $anchos[$i] - 6);
                $x += $anchos[$i];
            }
            $this->y += 18;
        };

        $this->asegurar(40);
        $encabezado();

        if (!$filas) {
            $this->escribir($m + 3, $this->y + 14, 'No hay datos para el rango seleccionado.', 9, false, [0.4, 0.4, 0.4]);
            $this->y += 22;
            return;
        }
        foreach ($filas as $n => $fila) {
            if ($this->asegurar(18)) {
                $encabezado();
            }
            if ($n % 2 === 1) {
                $this->rectRelleno($m, $this->y, $total, 16, [0.94, 0.96, 0.99]);
            }
            $x = $m;
            foreach ($cols as $i => $c) {
                $this->escribir($x + 3, $this->y + 11.5, (string) ($fila[$i] ?? ''), 8.5, false, [0, 0, 0], $c[2] ?? 'L', $anchos[$i] - 6);
                $x += $anchos[$i];
            }
            $this->y += 16;
        }
        $this->linea($m, $this->y, $m + $total, $this->y);
        if ($pie) {
            $this->asegurar(20);
            $this->rectRelleno($m, $this->y, $total, 18, [0.85, 0.89, 0.95]);
            $x = $m;
            foreach ($cols as $i => $c) {
                $this->escribir($x + 3, $this->y + 12.5, (string) ($pie[$i] ?? ''), 8.5, true, [0, 0, 0], $c[2] ?? 'L', $anchos[$i] - 6);
                $x += $anchos[$i];
            }
            $this->y += 18;
        }
        $this->y += 10;
    }

    // ---- salida ----
    public function contenido(): string
    {
        $paginas = $this->paginas;
        $paginas[] = $this->buf;
        $total = count($paginas);

        $out = "%PDF-1.4\n";
        $offs = [];
        $objeto = function (string $cuerpo) use (&$out, &$offs): void {
            $offs[] = strlen($out);
            $out .= count($offs) . " 0 obj\n" . $cuerpo . "\nendobj\n";
        };

        $kids = [];
        for ($i = 0; $i < $total; $i++) {
            $kids[] = (5 + 2 * $i) . ' 0 R';
        }
        $objeto('<< /Type /Catalog /Pages 2 0 R >>');
        $objeto('<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $total . ' >>');
        $objeto('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>');
        $objeto('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>');

        foreach ($paginas as $i => $contenido) {
            $pie = $this->cp('Página ' . ($i + 1) . ' de ' . $total . ' - Generado el ' . date('d/m/Y h:i a'));
            $contenido .= sprintf("BT 0.4 g /F1 8 Tf %F %F Td (%s) Tj ET\n", $this->margen, 22.0, $this->esc($pie));
            $objeto(sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %F %F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                $this->w, $this->h, 6 + 2 * $i));
            $objeto('<< /Length ' . strlen($contenido) . " >>\nstream\n" . $contenido . "endstream");
        }

        $inicioXref = strlen($out);
        $n = count($offs) + 1;
        $out .= "xref\n0 $n\n0000000000 65535 f \n";
        foreach ($offs as $o) {
            $out .= sprintf("%010d 00000 n \n", $o);
        }
        $out .= "trailer\n<< /Size $n /Root 1 0 R >>\nstartxref\n$inicioXref\n%%EOF\n";
        return $out;
    }

    public function salida(string $nombre): void
    {
        $datos = $this->contenido();
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $nombre . '"');
        header('Content-Length: ' . strlen($datos));
        echo $datos;
        exit;
    }
}
