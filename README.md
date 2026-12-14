![image alt](https://github.com/davidtumi255-dot/Sistema-MusiVenta/blob/6425f24116ed24a710a7a3cf1df579af48e225a7/logo.png)
# MusiVenta: Sistema de ventas online para instrumentos musicales
 
Sistema web de punto de venta (POS), inventario y tienda en línea para una tienda de instrumentos y accesorios musicales. Permite registrar ventas y cotizaciones, controlar productos, cajas, compras, movimientos de efectivo, devoluciones y kardex, y generar reportes en PDF. Además incluye una tienda en línea donde los clientes se registran, compran con carrito, confirman su pago y consultan sus compras.
 
Nombre interno del sistema: **SysVentas-InstMusicales**.
 
## Datos generales
 
- **Autor:** Jhon David Tumi Machaca
- **Docente:** Ing. René Choqquetinco
- **Curso:** Análisis y Diseño de Sistemas
- **Versión:** 1.0
- **Plataforma:** Aplicación web (PHP y MySQL) que funciona en el navegador, ejecutada en Windows con XAMPP
- **Idioma de la interfaz:** Español (Perú, moneda en soles S/, impuesto IGV 18%)
- **Fecha:** 13/12/2026
 
## Funcionalidades principales
 
**Personal (administradores y cajeros)**
 
- **Ventas:** punto de venta (POS), venta a mayoreo, al contado, a crédito y pendientes de pago, con registro de pagos, detalle y ticket imprimible. También hay una sección de ventas anuladas.
- **Cotizaciones:** creación, listado, detalle y conversión del presupuesto.
- **Productos y categorías:** alta, edición y eliminación, con foto, detalle, SKU, stock mínimo, precio de mayoreo, descuentos, fecha de vencimiento y garantía. Incluye reportes de más vendidos y productos con stock bajo.
- **Compras y proveedores:** registro de compras a proveedores y actualización del stock.
- **Clientes:** alta y gestión de la ficha de cada cliente.
- **Cajas y movimientos:** apertura de cajas, entradas y retiros de efectivo que actualizan el saldo de la caja.
- **Devoluciones:** se registran con el botón "Devolver" dentro del detalle de una venta (cualquier usuario) o de una compra (solo administrador). Una venta con devoluciones ya no puede anularse.
- **Kardex:** historial de entradas y salidas por producto, calculado a partir de compras, ventas y devoluciones.
- **Reportes en PDF:** se generan y se abren en una pestaña nueva.
- **Configuraciones:** datos de la empresa y actualización de la cuenta de cada usuario.
 
**Tienda en línea (clientes)**
 
- Cualquier persona puede crear su cuenta desde el enlace "Regístrese aquí" en la pantalla de inicio.
- Los clientes agregan productos al carrito y pulsan "Continuar al pago". En la pantalla de pago ven el resumen (subtotal, IGV, descuento y total), indican cuánto pagan, ven el cambio y pueden dejar un comentario. Luego confirman el pago.
- En "Mis compras" pueden abrir el ticket de pago y pedir devoluciones.
- Sus compras se registran en la caja "Tienda en línea" y aparecen en el panel del personal.
 
## Roles y permisos
 
| Cargo | Acceso |
|---|---|
| Administrador | Todos los módulos, incluidas las devoluciones de compras y la gestión de usuarios. |
| Cajero | Ventas, cotizaciones, clientes, movimientos, devoluciones de ventas y consultas. |
| Cliente | Solo la tienda en línea: productos, categorías, carrito, mis compras y devoluciones. |
 
Los clientes que se registran reciben siempre el cargo "Cliente" y no pueden elegirlo en el formulario. Al entrar, los clientes ven un menú propio y no tienen acceso a las páginas de administración.
 
## Tecnologías utilizadas
 
- **PHP** (con PDO para la conexión y consultas preparadas)
- **MySQL / MariaDB** (base de datos `ventas`)
- **HTML, CSS y JavaScript** (carrito del punto de venta en `js/pos.js`)
- Contraseñas cifradas con **bcrypt** (`password_hash` / `password_verify`)
 
## Requisitos
 
- [XAMPP](https://www.apachefriends.org/) con Apache y MySQL (MariaDB) activos
- phpMyAdmin (incluido en XAMPP) para importar la base de datos
- Navegador web actualizado (Chrome, Edge o Firefox)
 
## Instalación
 
1. Abra phpMyAdmin en `http://localhost/phpmyadmin`.
2. Si ya existe una base de datos llamada `ventas`, elimínela con la opción **Eliminar base de datos**. Se perderán sus datos.
3. Vaya a **Importar**, seleccione el archivo `base_de_datos/ventas_completo.sql` y pulse **Importar**. Este archivo crea la base de datos con todos los módulos.
4. Copie la carpeta `Sistema-MusiVenta` dentro de `C:\xampp\htdocs\`. Si tenía una versión anterior, reemplace los archivos. Copie también el archivo oculto `.htaccess`.
5. Abra en el navegador: `http://localhost/Sistema-MusiVenta/`.
 
Los archivos PHP están organizados en dos carpetas: `php1/` (sistema del personal) y `php2/` (tienda en línea). El archivo `.htaccess` permite que las direcciones sigan siendo las mismas, por ejemplo `http://localhost/Sistema-MusiVenta/panel.php`.
 
La conexión a la base de datos está en `php1/conexion.php`. Por defecto usa el usuario `root` sin contraseña, que es la configuración de XAMPP. Cámbielo si su MySQL tiene otros datos.
 
La base de datos incluye 6 categorías (Cuerdas, Viento de madera, Viento de metal, Percusión, Teclados, y Accesorios y repuestos), 58 productos (38 instrumentos y 20 accesorios) con precios referenciales y stock inicial, y registros de ejemplo en cada tabla. Ajuste los precios y el stock desde el módulo Productos.
 
## Uso
 
1. Ingrese con su usuario y contraseña en la pantalla de inicio.
2. Desde el **Dashboard** y el menú lateral, acceda al módulo que necesita.
3. Para una venta en mostrador, abra **Nueva venta** en el módulo de ventas, agregue productos al carrito, elija el cliente y el tipo de pago, y confirme.
4. Para registrar una devolución, abra el detalle de la venta o compra y use el botón **Devolver**.
5. Para generar un reporte, abra el módulo de reportes, elija los filtros y genere el PDF.
6. Para cambiar sus datos o contraseña, vaya a **Configuraciones > Actualizar cuenta**.
 
Cierre sesión desde la barra superior al terminar. Si cambia el cargo de un usuario, pídale que vuelva a iniciar sesión para que el cambio tenga efecto.
 
> Por seguridad, cambie las contraseñas de ejemplo y borre los registros de prueba que no necesite antes de usar el sistema con datos reales.
 
## Solución de problemas
 
- **"No se pudo conectar a la base de datos":** revise que MySQL esté activo en XAMPP y los datos de `php1/conexion.php`.
- **"Columna desconocida" o "tabla no existe":** la base de datos no se importó completa. Elimine `ventas` e importe de nuevo `ventas_completo.sql`.
- **Las direcciones dan error 404:** revise que el archivo `.htaccess` esté copiado dentro de `Sistema-MusiVenta`.
- **Un cargo nuevo no se refleja:** cierre sesión y vuelva a entrar.
 
## Estructura del proyecto
 
```
Sistema-MusiVenta/
├── .htaccess                           Redirige las direcciones a php1/ y php2/
├── base_de_datos/ventas_completo.sql   Script completo de la base de datos
├── css/                                Estilos (estilo.css, tema.css)
├── img/                                Logo, avatares y fotos de productos
├── js/pos.js                           Carrito del punto de venta
├── index.html                          Pantalla de inicio de sesión y registro
├── php1/                               Sistema del personal
│   ├── conexion.php                    Conexión a la base de datos
│   ├── login.php / logout.php          Inicio y cierre de sesión
│   ├── panel.php / cabecera.php        Dashboard y plantilla común
│   ├── venta_*.php / cotizacion_*.php  Ventas y cotizaciones
│   ├── producto_*.php / categoria_*.php  Catálogo e inventario
│   ├── compra_*.php / proveedor_*.php  Compras
│   ├── cliente_*.php / usuario_*.php   Clientes y usuarios
│   ├── caja_*.php / movimiento_*.php   Cajas y movimientos de efectivo
│   ├── devolucion_*.php                Devoluciones
│   ├── kardex_*.php                    Kardex por producto
│   ├── reporte_*.php / pdf_simple.php  Reportes en PDF
│   ├── empresa.php / cuenta.php        Configuraciones
│   └── funciones*.php                  Funciones compartidas
└── php2/                               Tienda en línea para clientes
    ├── tienda_*.php                    Catálogo, carrito, pago, compras y devoluciones
    ├── registro.php                    Registro de nuevos clientes
    └── venta_*.php / producto_*.php    Páginas de apoyo del personal
```
 
## Capturas de pantalla
 
![image alt] (https://github.com/davidtumi255-dot/Sistema-MusiVenta/blob/a48840d3649c3ae8feb5c24959505d265781f974/Captura%20de%20pantalla%20(1).png)
![image alt] (https://github.com/davidtumi255-dot/Sistema-MusiVenta/blob/21e0c31d036a77d496dadcae52131cf00dc7a5f2/Captura%20de%20pantalla%20(3).png)
## Licencia
 
Este proyecto se distribuye para uso académico. Ajuste esta sección a la licencia que corresponda (MIT, GPL u otra).
 
---
 
Elaborado por Jhon David Tumi Machaca para el curso de Análisis y Diseño de Sistemas, Instituto de Educación Superior Tecnológico Público Santa Lucía, 2026.
 

