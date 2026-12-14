<?php
// Iconos SVG del panel (no necesitan internet). Usan el color del texto (currentColor).
$svg = fn(string $contenido) =>
    '<svg viewBox="0 0 64 64" width="84" height="84" fill="currentColor" aria-hidden="true">' . $contenido . '</svg>';

return [
    'cajas' => $svg('
        <rect x="24" y="6" width="16" height="10" rx="2"/>
        <rect x="8" y="20" width="48" height="26" rx="4"/>
        <rect x="14" y="48" width="36" height="8" rx="2"/>
        <g fill="var(--corte,#fff)">
            <circle cx="18" cy="28" r="2.5"/><circle cx="26" cy="28" r="2.5"/><circle cx="34" cy="28" r="2.5"/><circle cx="42" cy="28" r="2.5"/>
            <circle cx="22" cy="36" r="2.5"/><circle cx="30" cy="36" r="2.5"/><circle cx="38" cy="36" r="2.5"/><circle cx="46" cy="36" r="2.5"/>
        </g>'),

    'proveedores' => $svg('
        <rect x="14" y="16" width="30" height="26" rx="3"/>
        <path d="M46 24h8l8 10v8H46z"/>
        <rect x="1" y="20" width="10" height="3" rx="1.5"/><rect x="4" y="27" width="8" height="3" rx="1.5"/><rect x="1" y="34" width="10" height="3" rx="1.5"/>
        <circle cx="24" cy="46" r="7"/><circle cx="50" cy="46" r="7"/>
        <circle cx="24" cy="46" r="2.5" fill="var(--corte,#fff)"/><circle cx="50" cy="46" r="2.5" fill="var(--corte,#fff)"/>'),

    'categorias' => $svg('
        <path d="M6 8h22l28 28-20 20L6 28z"/>
        <circle cx="17" cy="19" r="4" fill="var(--corte,#fff)"/>
        <path d="M34 8h8l22 22-20 20" fill="none" stroke="currentColor" stroke-width="5" stroke-linejoin="round"/>'),

    'usuarios' => $svg('
        <circle cx="32" cy="18" r="11"/>
        <path d="M8 60c0-15 9-24 24-24s24 9 24 24z"/>
        <path d="M24 36l8 8 8-8" fill="none" stroke="var(--corte,#fff)" stroke-width="3"/>
        <path d="M32 40l-4 5 3 14h2l3-14z" fill="var(--corte,#fff)"/>'),

    'productos' => $svg('
        <rect x="22" y="4" width="20" height="20" rx="2"/>
        <rect x="4" y="30" width="24" height="26" rx="2"/>
        <rect x="36" y="30" width="24" height="26" rx="2"/>
        <g fill="var(--corte,#fff)"><rect x="27" y="4" width="10" height="8"/><rect x="11" y="30" width="10" height="8"/><rect x="43" y="30" width="10" height="8"/></g>'),

    'clientes' => $svg('
        <circle cx="32" cy="12" r="8"/>
        <path d="M10 10l14 20M54 10L40 30" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
        <rect x="23" y="24" width="18" height="22" rx="5"/>
        <rect x="23" y="42" width="8" height="18" rx="4"/><rect x="33" y="42" width="8" height="18" rx="4"/>'),

    'movimientos' => $svg('
        <rect x="4" y="12" width="56" height="40" rx="5"/>
        <text x="12" y="42" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="var(--corte,#fff)">$</text>
        <g fill="var(--corte,#fff)"><rect x="32" y="29" width="10" height="4" rx="1"/><rect x="46" y="29" width="10" height="4" rx="1"/></g>'),

    'ventas' => $svg('
        <g stroke="var(--corte,#fff)" stroke-width="2">
            <path d="M6 46v6c0 3.3 7.2 6 16 6s16-2.7 16-6v-6z"/><ellipse cx="22" cy="46" rx="16" ry="6"/>
            <path d="M6 38v8c0 3.3 7.2 6 16 6s16-2.7 16-6v-8z"/><ellipse cx="22" cy="38" rx="16" ry="6"/>
            <path d="M6 30v8c0 3.3 7.2 6 16 6s16-2.7 16-6v-8z"/><ellipse cx="22" cy="30" rx="16" ry="6"/>
            <path d="M32 28v8c0 3 5.4 5 12 5s12-2 12-5v-8z"/><ellipse cx="44" cy="28" rx="12" ry="5"/>
            <path d="M32 20v8c0 3 5.4 5 12 5s12-2 12-5v-8z"/><ellipse cx="44" cy="20" rx="12" ry="5"/>
        </g>'),

    'cotizaciones' => $svg('
        <path d="M14 4h26l14 14v42H14z"/>
        <path d="M40 4v14h14z" fill="var(--corte,#fff)" opacity=".55"/>
        <rect x="23" y="30" width="24" height="11" rx="2" fill="none" stroke="var(--corte,#fff)" stroke-width="3"/>
        <rect x="23" y="48" width="14" height="3" fill="var(--corte,#fff)"/>'),

    'devoluciones' => $svg('
        <circle cx="10" cy="10" r="6"/><circle cx="54" cy="10" r="6"/>
        <path d="M10 20l9 14M54 20l-9 14M18 38l-7 18M46 38l7 18" fill="none" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
        <rect x="18" y="26" width="28" height="18" rx="2"/>
        <rect x="26" y="26" width="12" height="7" fill="var(--corte,#fff)"/>'),

    'compras' => $svg('
        <path d="M14 4h26l14 14v42H14z"/>
        <path d="M40 4v14h14z" fill="var(--corte,#fff)" opacity=".55"/>
        <text x="24" y="50" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="var(--corte,#fff)">$</text>'),

    'kardex' => $svg('
        <rect x="19" y="6" width="26" height="28" rx="2"/>
        <rect x="27" y="6" width="10" height="9" fill="var(--corte,#fff)"/>
        <rect x="4" y="38" width="56" height="8"/>
        <rect x="8" y="48" width="12" height="8"/><rect x="26" y="48" width="12" height="8"/><rect x="44" y="48" width="12" height="8"/>'),

    'reportes' => $svg('
        <path d="M12 4h28l14 14v42H12z"/>
        <path d="M40 4v14h14z" fill="var(--corte,#fff)" opacity=".55"/>
        <text x="17" y="46" font-family="Arial, sans-serif" font-size="15" font-weight="bold" fill="var(--corte,#fff)">PDF</text>'),

    'dashboard' => $svg('
        <rect x="6" y="6" width="24" height="24" rx="4"/><rect x="34" y="6" width="24" height="24" rx="4"/>
        <rect x="6" y="34" width="24" height="24" rx="4"/><rect x="34" y="34" width="24" height="24" rx="4"/>'),

    'config' => $svg('
        <circle cx="32" cy="32" r="18"/>
        <g><rect x="28" y="4" width="8" height="14" rx="2"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(45 32 32)"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(90 32 32)"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(135 32 32)"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(180 32 32)"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(225 32 32)"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(270 32 32)"/>
           <rect x="28" y="4" width="8" height="14" rx="2" transform="rotate(315 32 32)"/></g>
        <circle cx="32" cy="32" r="7" fill="var(--corte,#fff)"/>'),
];
