-- =====================================================================
-- MusiVenta - BASE DE DATOS COMPLETA (un solo archivo)
-- Instalación desde cero: crea la base "ventas" con todas sus tablas.
--
-- Cómo usarlo (phpMyAdmin): pestaña "Importar" > elegir este archivo > Continuar.
-- Si ya existe una base "ventas" anterior, bórrela primero
-- (phpMyAdmin > ventas > Operaciones > Eliminar la base de datos) y luego importe.
-- ATENCIÓN: eso borra los datos que tenga guardados.
-- Usuario inicial: admin
-- =====================================================================


-- ---------------------------------------------------------------------
-- PARTE: Base original: cajas, categorías, clientes, empresa, productos, usuarios y ventas
-- ---------------------------------------------------------------------
-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 21-09-2023 a las 23:37:41
-- Versión del servidor: 5.7.33
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `ventas` DEFAULT CHARACTER SET utf8 COLLATE utf8_spanish2_ci;
USE `ventas`;

--
-- Base de datos: `ventas` (Tienda de instrumentos musicales - Perú)
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja`
--

CREATE TABLE `caja` (
  `caja_id` int(5) NOT NULL,
  `caja_numero` int(5) NOT NULL,
  `caja_nombre` varchar(100) COLLATE utf8_spanish2_ci NOT NULL,
  `caja_efectivo` decimal(30,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `caja`
--

INSERT INTO `caja` (`caja_id`, `caja_numero`, `caja_nombre`, `caja_efectivo`) VALUES
(1, 1, 'Caja Principal', '0.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `categoria_id` int(7) NOT NULL,
  `categoria_nombre` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `categoria_ubicacion` varchar(150) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `categoria`
--

-- (Sin categorías de ejemplo: se agregan desde el módulo Categorías)

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `cliente_id` int(10) NOT NULL,
  `cliente_tipo_documento` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_numero_documento` varchar(35) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_nombre` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_apellido` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_provincia` varchar(30) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_ciudad` varchar(30) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_direccion` varchar(70) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_telefono` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `cliente_email` varchar(50) COLLATE utf8_spanish2_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`cliente_id`, `cliente_tipo_documento`, `cliente_numero_documento`, `cliente_nombre`, `cliente_apellido`, `cliente_provincia`, `cliente_ciudad`, `cliente_direccion`, `cliente_telefono`, `cliente_email`) VALUES
(1, 'Otro', 'N/A', 'Público', 'General', 'N/A', 'N/A', 'N/A', 'N/A', 'N/A');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresa`
--

CREATE TABLE `empresa` (
  `empresa_id` int(11) NOT NULL,
  `empresa_nombre` varchar(90) COLLATE utf8_spanish2_ci NOT NULL,
  `empresa_telefono` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `empresa_email` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `empresa_direccion` varchar(100) COLLATE utf8_spanish2_ci NOT NULL,
  `empresa_ruc` varchar(11) COLLATE utf8_spanish2_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `producto_id` int(20) NOT NULL,
  `producto_codigo` varchar(77) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_nombre` varchar(100) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_stock_total` int(25) NOT NULL,
  `producto_tipo_unidad` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_precio_compra` decimal(30,2) NOT NULL,
  `producto_precio_venta` decimal(30,2) NOT NULL,
  `producto_marca` varchar(35) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_modelo` varchar(35) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_color` varchar(30) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  `producto_garantia` int(3) NOT NULL DEFAULT 0,
  `producto_estado` varchar(20) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_foto` varchar(500) COLLATE utf8_spanish2_ci NOT NULL,
  `categoria_id` int(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `usuario_id` int(7) NOT NULL,
  `usuario_nombre` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `usuario_apellido` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `usuario_email` varchar(50) COLLATE utf8_spanish2_ci NOT NULL,
  `usuario_usuario` varchar(30) COLLATE utf8_spanish2_ci NOT NULL,
  `usuario_clave` varchar(535) COLLATE utf8_spanish2_ci NOT NULL,
  `usuario_foto` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  `caja_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`usuario_id`, `usuario_nombre`, `usuario_apellido`, `usuario_email`, `usuario_usuario`, `usuario_clave`, `usuario_foto`, `caja_id`) VALUES
(1, 'Administrador', 'Principal', '', 'naveyink', '$2y$12$neCURNpzCjxBmOU2aViqRu5FATtfb9yPpdWQVti7PrVCUjoLCYO0u', '', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta`
--

CREATE TABLE `venta` (
  `venta_id` int(30) NOT NULL,
  `venta_codigo` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  `venta_fecha` date NOT NULL,
  `venta_hora` varchar(17) COLLATE utf8_spanish2_ci NOT NULL,
  `venta_total` decimal(30,2) NOT NULL,
  `venta_pagado` decimal(30,2) NOT NULL,
  `venta_cambio` decimal(30,2) NOT NULL,
  `usuario_id` int(7) NOT NULL,
  `cliente_id` int(10) NOT NULL,
  `caja_id` int(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `venta_detalle`
--

CREATE TABLE `venta_detalle` (
  `venta_detalle_id` int(100) NOT NULL,
  `venta_detalle_cantidad` int(10) NOT NULL,
  `venta_detalle_precio_compra` decimal(30,2) NOT NULL,
  `venta_detalle_precio_venta` decimal(30,2) NOT NULL,
  `venta_detalle_total` decimal(30,2) NOT NULL,
  `venta_detalle_descripcion` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  `venta_codigo` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `caja`
--
ALTER TABLE `caja`
  ADD PRIMARY KEY (`caja_id`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`categoria_id`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`cliente_id`);

--
-- Indices de la tabla `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`empresa_id`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`producto_id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`usuario_id`),
  ADD KEY `caja_id` (`caja_id`);

--
-- Indices de la tabla `venta`
--
ALTER TABLE `venta`
  ADD PRIMARY KEY (`venta_id`),
  ADD UNIQUE KEY `venta_codigo` (`venta_codigo`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `cliente_id` (`cliente_id`),
  ADD KEY `caja_id` (`caja_id`);

--
-- Indices de la tabla `venta_detalle`
--
ALTER TABLE `venta_detalle`
  ADD PRIMARY KEY (`venta_detalle_id`),
  ADD KEY `venta_id` (`venta_codigo`),
  ADD KEY `producto_id` (`producto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `caja`
--
ALTER TABLE `caja`
  MODIFY `caja_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `categoria_id` int(7) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `cliente_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `empresa_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `producto_id` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `usuario_id` int(7) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `venta`
--
ALTER TABLE `venta`
  MODIFY `venta_id` int(30) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `venta_detalle`
--
ALTER TABLE `venta_detalle`
  MODIFY `venta_detalle_id` int(100) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `producto_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`categoria_id`);

--
-- Filtros para la tabla `venta`
--
ALTER TABLE `venta`
  ADD CONSTRAINT `venta_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  ADD CONSTRAINT `venta_ibfk_2` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`cliente_id`),
  ADD CONSTRAINT `venta_ibfk_3` FOREIGN KEY (`caja_id`) REFERENCES `caja` (`caja_id`);

--
-- Filtros para la tabla `venta_detalle`
--
ALTER TABLE `venta_detalle`
  ADD CONSTRAINT `venta_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`producto_id`),
  ADD CONSTRAINT `venta_detalle_ibfk_3` FOREIGN KEY (`venta_codigo`) REFERENCES `venta` (`venta_codigo`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- ---------------------------------------------------------------------
-- PARTE: Cajas, Categorías, Proveedores y Compras
-- ---------------------------------------------------------------------
-- Módulos nuevos de MusiVenta: Cajas, Categorías, Proveedores y Compras
-- Importar DESPUÉS de ventas.sql (una sola vez).
USE `ventas`;

-- Estado de cajas y categorías
ALTER TABLE `caja`
  ADD COLUMN `caja_estado` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Habilitada';
ALTER TABLE `categoria`
  ADD COLUMN `categoria_estado` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Habilitada';

-- Proveedores
CREATE TABLE `proveedor` (
  `proveedor_id` int(10) NOT NULL AUTO_INCREMENT,
  `proveedor_tipo_documento` varchar(30) COLLATE utf8_spanish2_ci NOT NULL,
  `proveedor_numero_documento` varchar(35) COLLATE utf8_spanish2_ci NOT NULL,
  `proveedor_nombre` varchar(100) COLLATE utf8_spanish2_ci NOT NULL,
  `proveedor_direccion` varchar(150) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  `proveedor_estado` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Habilitado',
  `proveedor_encargado` varchar(100) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  `proveedor_telefono` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  `proveedor_email` varchar(50) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`proveedor_id`),
  UNIQUE KEY `proveedor_numero_documento` (`proveedor_numero_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Compras
CREATE TABLE `compra` (
  `compra_id` int(10) NOT NULL AUTO_INCREMENT,
  `compra_fecha` date NOT NULL,
  `compra_subtotal` decimal(30,2) NOT NULL,
  `compra_igv` decimal(30,2) NOT NULL,
  `compra_total` decimal(30,2) NOT NULL,
  `proveedor_id` int(10) NOT NULL,
  `usuario_id` int(7) NOT NULL,
  PRIMARY KEY (`compra_id`),
  KEY `proveedor_id` (`proveedor_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `compra_ibfk_1` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedor` (`proveedor_id`),
  CONSTRAINT `compra_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `compra_detalle` (
  `compra_detalle_id` int(10) NOT NULL AUTO_INCREMENT,
  `compra_id` int(10) NOT NULL,
  `producto_id` int(20) NOT NULL,
  `compra_detalle_cantidad` int(10) NOT NULL,
  `compra_detalle_precio` decimal(30,2) NOT NULL,
  `compra_detalle_subtotal` decimal(30,2) NOT NULL,
  PRIMARY KEY (`compra_detalle_id`),
  KEY `compra_id` (`compra_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `compra_detalle_ibfk_1` FOREIGN KEY (`compra_id`) REFERENCES `compra` (`compra_id`) ON DELETE CASCADE,
  CONSTRAINT `compra_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`producto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- ---------------------------------------------------------------------
-- PARTE: Usuarios, Clientes y Productos
-- ---------------------------------------------------------------------
-- Usuarios, Clientes y Productos de MusiVenta (campos nuevos)
-- Importar DESPUÉS de ventas.sql y modulos_nuevos.sql (una sola vez).
USE `ventas`;

-- Usuarios: documento, cargo, teléfono, género, estado de la cuenta
ALTER TABLE `usuario`
  ADD COLUMN `usuario_tipo_documento` varchar(30) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `usuario_numero_documento` varchar(35) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `usuario_cargo` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Cajero',
  ADD COLUMN `usuario_telefono` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `usuario_genero` varchar(15) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `usuario_estado` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Activa';
UPDATE `usuario` SET `usuario_cargo` = 'Administrador' WHERE `usuario_id` = 1;

-- Productos: SKU, stock mínimo, mayoreo, descuento, vencimiento, garantía y proveedor
ALTER TABLE `producto`
  ADD COLUMN `producto_sku` varchar(40) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `producto_stock_minimo` int(10) NOT NULL DEFAULT 5,
  ADD COLUMN `producto_precio_mayoreo` decimal(30,2) NOT NULL DEFAULT 0.00,
  ADD COLUMN `producto_descuento` int(3) NOT NULL DEFAULT 0,
  ADD COLUMN `producto_vence` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN `producto_fecha_vencimiento` date DEFAULT NULL,
  ADD COLUMN `producto_garantia_unidad` varchar(15) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Meses',
  ADD COLUMN `proveedor_id` int(10) DEFAULT NULL,
  ADD KEY `proveedor_id` (`proveedor_id`),
  ADD CONSTRAINT `producto_ibfk_proveedor` FOREIGN KEY (`proveedor_id`) REFERENCES `proveedor` (`proveedor_id`) ON DELETE SET NULL;
-- Los productos que ya existían usan su precio de venta como precio por mayoreo
UPDATE `producto` SET `producto_precio_mayoreo` = `producto_precio_venta`;

-- ---------------------------------------------------------------------
-- PARTE: Ventas y Cotizaciones
-- ---------------------------------------------------------------------
-- Ventas y Cotizaciones de MusiVenta
-- Importar DESPUÉS de ventas.sql, modulos_nuevos.sql y usuarios_clientes_productos.sql (una sola vez).
-- No agrega datos de ejemplo: solo campos y tablas nuevas.
USE `ventas`;

-- Ventas: tipo (contado/crédito), estado, descuento y desglose del total
ALTER TABLE `venta`
  ADD COLUMN `venta_tipo` varchar(10) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Contado',
  ADD COLUMN `venta_precio` varchar(10) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Regular',
  ADD COLUMN `venta_estado` varchar(12) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Pagada',
  ADD COLUMN `venta_descuento` int(3) NOT NULL DEFAULT 0,
  ADD COLUMN `venta_descuento_monto` decimal(30,2) NOT NULL DEFAULT 0.00,
  ADD COLUMN `venta_subtotal` decimal(30,2) NOT NULL DEFAULT 0.00,
  ADD COLUMN `venta_igv` decimal(30,2) NOT NULL DEFAULT 0.00,
  ADD COLUMN `venta_comentario` varchar(200) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '';

-- Pagos posteriores de las ventas al crédito
CREATE TABLE `venta_pago` (
  `pago_id` int(10) NOT NULL AUTO_INCREMENT,
  `venta_id` int(30) NOT NULL,
  `pago_fecha` date NOT NULL,
  `pago_hora` varchar(17) COLLATE utf8_spanish2_ci NOT NULL,
  `pago_monto` decimal(30,2) NOT NULL,
  `usuario_id` int(7) NOT NULL,
  `caja_id` int(5) NOT NULL,
  PRIMARY KEY (`pago_id`),
  KEY `venta_id` (`venta_id`),
  CONSTRAINT `venta_pago_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `venta` (`venta_id`),
  CONSTRAINT `venta_pago_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  CONSTRAINT `venta_pago_ibfk_3` FOREIGN KEY (`caja_id`) REFERENCES `caja` (`caja_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Cotizaciones
CREATE TABLE `cotizacion` (
  `cotizacion_id` int(10) NOT NULL AUTO_INCREMENT,
  `cotizacion_codigo` varchar(40) COLLATE utf8_spanish2_ci NOT NULL,
  `cotizacion_fecha` date NOT NULL,
  `cotizacion_hora` varchar(17) COLLATE utf8_spanish2_ci NOT NULL,
  `cotizacion_precio` varchar(10) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Regular',
  `cotizacion_descuento` int(3) NOT NULL DEFAULT 0,
  `cotizacion_descuento_monto` decimal(30,2) NOT NULL DEFAULT 0.00,
  `cotizacion_subtotal` decimal(30,2) NOT NULL DEFAULT 0.00,
  `cotizacion_igv` decimal(30,2) NOT NULL DEFAULT 0.00,
  `cotizacion_total` decimal(30,2) NOT NULL,
  `usuario_id` int(7) NOT NULL,
  `cliente_id` int(10) NOT NULL,
  `caja_id` int(5) NOT NULL,
  PRIMARY KEY (`cotizacion_id`),
  UNIQUE KEY `cotizacion_codigo` (`cotizacion_codigo`),
  KEY `usuario_id` (`usuario_id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `caja_id` (`caja_id`),
  CONSTRAINT `cotizacion_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  CONSTRAINT `cotizacion_ibfk_2` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`cliente_id`),
  CONSTRAINT `cotizacion_ibfk_3` FOREIGN KEY (`caja_id`) REFERENCES `caja` (`caja_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE `cotizacion_detalle` (
  `cotizacion_detalle_id` int(10) NOT NULL AUTO_INCREMENT,
  `cotizacion_id` int(10) NOT NULL,
  `producto_id` int(20) NOT NULL,
  `cotizacion_detalle_cantidad` int(10) NOT NULL,
  `cotizacion_detalle_precio` decimal(30,2) NOT NULL,
  `cotizacion_detalle_total` decimal(30,2) NOT NULL,
  `cotizacion_detalle_codigo` varchar(77) COLLATE utf8_spanish2_ci NOT NULL,
  `cotizacion_detalle_descripcion` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  PRIMARY KEY (`cotizacion_detalle_id`),
  KEY `cotizacion_id` (`cotizacion_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `cotizacion_detalle_ibfk_1` FOREIGN KEY (`cotizacion_id`) REFERENCES `cotizacion` (`cotizacion_id`) ON DELETE CASCADE,
  CONSTRAINT `cotizacion_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`producto_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- ---------------------------------------------------------------------
-- PARTE: Movimientos en cajas y Devoluciones
-- ---------------------------------------------------------------------
-- Movimientos en cajas y Devoluciones de MusiVenta
-- Importar DESPUÉS de ventas_cotizaciones.sql (una sola vez).
-- No agrega datos de ejemplo: solo tablas nuevas. Kardex y Reportes usan las tablas que ya existen.
USE `ventas`;

-- Movimientos de efectivo (entradas y retiros) en las cajas
CREATE TABLE `movimiento` (
  `movimiento_id` int(10) NOT NULL AUTO_INCREMENT,
  `movimiento_fecha` date NOT NULL,
  `movimiento_hora` varchar(17) COLLATE utf8_spanish2_ci NOT NULL,
  `movimiento_tipo` varchar(25) COLLATE utf8_spanish2_ci NOT NULL,
  `movimiento_anterior` decimal(30,2) NOT NULL,
  `movimiento_cantidad` decimal(30,2) NOT NULL,
  `movimiento_actual` decimal(30,2) NOT NULL,
  `movimiento_motivo` varchar(200) COLLATE utf8_spanish2_ci NOT NULL,
  `caja_id` int(5) NOT NULL,
  `usuario_id` int(7) NOT NULL,
  PRIMARY KEY (`movimiento_id`),
  KEY `caja_id` (`caja_id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `movimiento_fecha` (`movimiento_fecha`),
  CONSTRAINT `movimiento_ibfk_1` FOREIGN KEY (`caja_id`) REFERENCES `caja` (`caja_id`),
  CONSTRAINT `movimiento_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Devoluciones de ventas y de compras
CREATE TABLE `devolucion` (
  `devolucion_id` int(10) NOT NULL AUTO_INCREMENT,
  `devolucion_fecha` date NOT NULL,
  `devolucion_hora` varchar(17) COLLATE utf8_spanish2_ci NOT NULL,
  `devolucion_tipo` varchar(25) COLLATE utf8_spanish2_ci NOT NULL,
  `producto_id` int(20) NOT NULL,
  `devolucion_cantidad` int(10) NOT NULL,
  `devolucion_precio` decimal(30,2) NOT NULL,
  `devolucion_total` decimal(30,2) NOT NULL,
  `devolucion_reembolso` decimal(30,2) NOT NULL DEFAULT 0.00,
  `devolucion_motivo` varchar(200) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  `venta_id` int(30) DEFAULT NULL,
  `compra_id` int(10) DEFAULT NULL,
  `usuario_id` int(7) NOT NULL,
  `caja_id` int(5) DEFAULT NULL,
  PRIMARY KEY (`devolucion_id`),
  KEY `producto_id` (`producto_id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `venta_id` (`venta_id`),
  KEY `compra_id` (`compra_id`),
  KEY `devolucion_fecha` (`devolucion_fecha`),
  CONSTRAINT `devolucion_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `producto` (`producto_id`),
  CONSTRAINT `devolucion_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`),
  CONSTRAINT `devolucion_ibfk_3` FOREIGN KEY (`venta_id`) REFERENCES `venta` (`venta_id`),
  CONSTRAINT `devolucion_ibfk_4` FOREIGN KEY (`compra_id`) REFERENCES `compra` (`compra_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- ---------------------------------------------------------------------
-- PARTE: Productos (la base se entrega sin productos)
-- ---------------------------------------------------------------------
USE `ventas`;

-- (Sin productos de ejemplo: se agregan desde el módulo Productos)

-- ---------------------------------------------------------------------
-- PARTE: Datos de la empresa y configuración de cuenta (lector de código)
-- ---------------------------------------------------------------------
USE `ventas`;

ALTER TABLE `empresa`
  MODIFY `empresa_ruc` varchar(35) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `empresa_tipo_documento` varchar(30) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'RUC',
  ADD COLUMN `empresa_logo` varchar(200) COLLATE utf8_spanish2_ci NOT NULL DEFAULT '',
  ADD COLUMN `empresa_impuesto_nombre` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'IGV',
  ADD COLUMN `empresa_impuesto_porcentaje` decimal(5,2) NOT NULL DEFAULT 18.00,
  ADD COLUMN `empresa_mostrar_impuesto` tinyint(1) NOT NULL DEFAULT 1;

INSERT INTO `empresa` (`empresa_nombre`, `empresa_telefono`, `empresa_email`, `empresa_direccion`, `empresa_ruc`, `empresa_logo`)
SELECT 'MusiVenta - Instrumentos Musicales', '', '', '', '', 'img/logo.png' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `empresa`);

ALTER TABLE `usuario`
  ADD COLUMN `usuario_lector` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN `usuario_lector_codigo` varchar(20) COLLATE utf8_spanish2_ci NOT NULL DEFAULT 'Código barras';

-- ---------------------------------------------------------------------
-- PARTE: Categorías y productos de MusiVenta (precios referenciales en S/, ajústelos a su mercado)
-- ---------------------------------------------------------------------
USE `ventas`;

INSERT INTO `categoria` (`categoria_nombre`, `categoria_ubicacion`) VALUES
('Cuerdas', 'Sala 1 - Cuerdas'),
('Viento de madera', 'Sala 2 - Viento de madera'),
('Viento de metal', 'Sala 3 - Viento de metal'),
('Percusión', 'Sala 4 - Percusión'),
('Teclados', 'Sala 5 - Teclados'),
('Accesorios y repuestos', 'Sala 6 - Accesorios');

INSERT INTO `producto`
(`producto_codigo`, `producto_nombre`, `producto_stock_total`, `producto_tipo_unidad`, `producto_precio_compra`, `producto_precio_venta`, `producto_precio_mayoreo`, `producto_marca`, `producto_modelo`, `producto_color`, `producto_garantia`, `producto_garantia_unidad`, `producto_estado`, `producto_foto`, `producto_stock_minimo`, `producto_descuento`, `producto_vence`, `categoria_id`) VALUES
('CUE-001', 'Guitarra', 15, 'Unidad', 350.00, 450.00, 410.00, 'Yamaha', 'F310', 'Natural', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Cuerdas' LIMIT 1)),
('CUE-002', 'Violín', 10, 'Unidad', 380.00, 520.00, 470.00, 'Cremona', 'SV-75 4/4', 'Marrón', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Cuerdas' LIMIT 1)),
('CUE-003', 'Violonchelo', 6, 'Unidad', 1300.00, 1700.00, 1550.00, 'Cremona', 'SC-100 4/4', 'Marrón', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Cuerdas' LIMIT 1)),
('CUE-004', 'Charango', 12, 'Unidad', 150.00, 230.00, 200.00, 'Artesanal', 'Estándar', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Cuerdas' LIMIT 1)),
('CUE-005', 'Arpa', 6, 'Unidad', 1400.00, 1850.00, 1700.00, 'Artesanal', 'Paraguaya 36 cuerdas', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Cuerdas' LIMIT 1)),
('CUE-006', 'Bajo eléctrico', 8, 'Unidad', 850.00, 1150.00, 1050.00, 'Squier', 'Affinity Precision', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Cuerdas' LIMIT 1)),
('MAD-001', 'Quena', 30, 'Unidad', 25.00, 45.00, 35.00, 'Artesanal', 'De caña', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-002', 'Zampoña', 20, 'Unidad', 60.00, 100.00, 85.00, 'Artesanal', '2 hileras', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-003', 'Pinkillo', 18, 'Unidad', 30.00, 55.00, 45.00, 'Artesanal', 'Estándar', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-004', 'Tarka', 18, 'Unidad', 35.00, 60.00, 50.00, 'Artesanal', 'Estándar', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-005', 'Antara', 18, 'Unidad', 40.00, 70.00, 58.00, 'Artesanal', 'Estándar', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-006', 'Flauta traversa', 10, 'Unidad', 1200.00, 1500.00, 1400.00, 'Yamaha', 'YFL-222', 'Plateado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-007', 'Flautín', 8, 'Unidad', 1000.00, 1300.00, 1200.00, 'Yamaha', 'YPC-32', 'Plateado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-008', 'Clarinete', 8, 'Unidad', 1500.00, 1900.00, 1750.00, 'Yamaha', 'YCL-255', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-009', 'Saxofón soprano', 6, 'Unidad', 2600.00, 3200.00, 3000.00, 'Jupiter', 'JSS-747', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-010', 'Saxofón alto', 8, 'Unidad', 2400.00, 3000.00, 2800.00, 'Jupiter', 'JAS-500', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MAD-011', 'Saxofón tenor', 6, 'Unidad', 2900.00, 3600.00, 3350.00, 'Jupiter', 'JTS-500', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de madera' LIMIT 1)),
('MET-001', 'Trompeta bajo', 8, 'Unidad', 1100.00, 1450.00, 1300.00, 'Jupiter', 'JTR-500', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('MET-002', 'Barítono', 6, 'Unidad', 2800.00, 3500.00, 3250.00, 'Jupiter', 'JBR-700', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('MET-003', 'Helicón', 6, 'Unidad', 5200.00, 6500.00, 6000.00, 'Jupiter', 'JSP-1000', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('MET-004', 'Tuba', 6, 'Unidad', 4800.00, 6000.00, 5600.00, 'Jupiter', 'JTU-1000', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('MET-005', 'Bombardino', 6, 'Unidad', 2600.00, 3300.00, 3050.00, 'Jupiter', 'JEP-300', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('MET-006', 'Trombón bajo', 6, 'Unidad', 2400.00, 3000.00, 2800.00, 'Jupiter', 'JTB-700', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('MET-007', 'Corneta', 8, 'Unidad', 1000.00, 1350.00, 1200.00, 'Jupiter', 'JCR-700', 'Dorado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Viento de metal' LIMIT 1)),
('PER-001', 'Tarola', 12, 'Unidad', 280.00, 380.00, 340.00, 'Pearl', '14"', 'Negro', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-002', 'Bombo', 8, 'Unidad', 450.00, 620.00, 560.00, 'Genérica', 'Sinfónico 26"', 'Negro', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-003', 'Platillos', 12, 'Par', 220.00, 320.00, 290.00, 'Paiste', '101 14"', 'Dorado', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-004', 'Xilófono', 10, 'Unidad', 150.00, 230.00, 200.00, 'Stagg', '25 notas', 'Natural', 6, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-005', 'Tambor', 12, 'Unidad', 180.00, 270.00, 240.00, 'Artesanal', 'Andino 16"', 'Natural', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-006', 'Batería', 6, 'Unidad', 1900.00, 2500.00, 2300.00, 'Pearl', 'Roadshow 5 piezas', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-007', 'Timbal', 6, 'Unidad', 900.00, 1200.00, 1100.00, 'LP', 'Timbales 14"-15"', 'Plateado', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('PER-008', 'Congas', 8, 'Unidad', 750.00, 980.00, 900.00, 'LP', 'Aspire', 'Rojo', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Percusión' LIMIT 1)),
('TEC-001', 'Teclado arreglista', 6, 'Unidad', 3200.00, 3900.00, 3700.00, 'Yamaha', 'PSR-SX600', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Teclados' LIMIT 1)),
('TEC-002', 'Teclado de 61 teclas', 15, 'Unidad', 520.00, 690.00, 630.00, 'Casio', 'CT-X700', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Teclados' LIMIT 1)),
('TEC-003', 'Teclado de 76 teclas', 8, 'Unidad', 980.00, 1300.00, 1200.00, 'Casio', 'WK-7600', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Teclados' LIMIT 1)),
('TEC-004', 'Teclado de 88 teclas', 8, 'Unidad', 1500.00, 1950.00, 1800.00, 'Casio', 'CDP-S160', 'Negro', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Teclados' LIMIT 1)),
('TEC-005', 'Acordeón de botones', 6, 'Unidad', 2200.00, 2800.00, 2600.00, 'Hohner', 'Corona II', 'Rojo', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Teclados' LIMIT 1)),
('TEC-006', 'Acordeón de teclas', 8, 'Unidad', 900.00, 1200.00, 1100.00, 'Hohner', '48 bajos', 'Rojo', 12, 'Meses', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Teclados' LIMIT 1)),
('ACC-001', 'Cuerdas de guitarra', 40, 'Juego', 35.00, 55.00, 48.00, 'D''Addario', 'EXP16', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-002', 'Cuerdas de charango', 30, 'Juego', 15.00, 28.00, 22.00, 'Artesanal', 'Nylon', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-003', 'Cuerdas de violín', 25, 'Juego', 45.00, 70.00, 60.00, 'D''Addario', 'Prelude 4/4', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-004', 'Cuerdas de violonchelo', 15, 'Juego', 140.00, 200.00, 180.00, 'D''Addario', 'Prelude 4/4', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-005', 'Cuerdas de bajo eléctrico', 15, 'Juego', 90.00, 135.00, 120.00, 'D''Addario', 'EXL165', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-006', 'Púas (guitarra, charango, bajo)', 60, 'Paquete', 6.00, 12.00, 9.00, 'Dunlop', '0.73', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-007', 'Capodastro (guitarra, charango)', 25, 'Unidad', 25.00, 45.00, 38.00, 'Planet Waves', 'NS', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-008', 'Resina para arco (violín, violonchelo)', 25, 'Unidad', 12.00, 22.00, 18.00, 'Hidersine', 'Estándar', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-009', 'Cañas (clarinete, saxofón)', 20, 'Caja', 85.00, 120.00, 105.00, 'Rico', 'Royal #2.5', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-010', 'Boquillas (saxofón, clarinete, trompeta, tuba, bombardino)', 15, 'Unidad', 60.00, 95.00, 82.00, 'Yamaha', '4C', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-011', 'Aceite para pistones (corneta, barítono, helicón, tuba, bombardino)', 30, 'Frasco', 10.00, 20.00, 16.00, 'Al Cass', 'Estándar', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-012', 'Baquetas (tarola, tambor, batería, xilófono)', 35, 'Par', 28.00, 45.00, 38.00, 'Vic Firth', '5A', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-013', 'Mazas de bombo', 15, 'Par', 35.00, 60.00, 50.00, 'Vic Firth', 'Estándar', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-014', 'Parches de repuesto (tarola, tambor, bombo, congas, timbal)', 25, 'Unidad', 45.00, 75.00, 65.00, 'Remo', 'Ambassador 14"', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-015', 'Pedal de sustain (teclado arreglista)', 15, 'Unidad', 35.00, 60.00, 50.00, 'Casio', 'SP-3', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-016', 'Correa (guitarra, bajo, saxofón, acordeón)', 25, 'Unidad', 30.00, 50.00, 42.00, 'Ernie Ball', '2"', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-017', 'Afinador (cuerdas y vientos)', 20, 'Unidad', 30.00, 50.00, 42.00, 'Snark', 'SN-5X', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-018', 'Atril para partituras', 15, 'Unidad', 40.00, 70.00, 58.00, 'Genérica', 'Plegable metálico', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-019', 'Estuche para quena y zampoña', 20, 'Unidad', 25.00, 45.00, 38.00, 'Genérica', 'Tela acolchada', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1)),
('ACC-020', 'Funda para guitarra, violín y saxofón', 20, 'Unidad', 35.00, 60.00, 50.00, 'Genérica', 'Acolchada 40"', '', 0, 'N/A', 'Habilitado', '', 5, 0, 0, (SELECT `categoria_id` FROM `categoria` WHERE `categoria_nombre` = 'Accesorios y repuestos' LIMIT 1));

-- ---------------------------------------------------------------------
-- PARTE: Registro de clientes desde el login
-- ---------------------------------------------------------------------
-- Los clientes que se registran no pertenecen a ninguna caja: caja_id puede quedar vacío.
USE `ventas`;
ALTER TABLE `usuario` MODIFY `caja_id` int(5) NULL DEFAULT NULL;

-- ---------------------------------------------------------------------
-- PARTE: Compras, devoluciones y catálogo para clientes registrados
-- ---------------------------------------------------------------------
USE `ventas`;

-- Cada cuenta de cliente apunta a su ficha en la tabla cliente (la usan las ventas y reportes)
ALTER TABLE `usuario`
  ADD COLUMN `cliente_id` int(10) NULL DEFAULT NULL,
  ADD KEY `usuario_cliente_id` (`cliente_id`),
  ADD CONSTRAINT `usuario_cliente_fk` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`cliente_id`) ON DELETE SET NULL;

-- Caja donde se registran las compras en línea de los clientes y sus reembolsos
INSERT INTO `caja` (`caja_numero`, `caja_nombre`, `caja_efectivo`, `caja_estado`) VALUES
(2, 'Tienda en línea', '0.00', 'Habilitada');

-- ---------------------------------------------------------------------
-- PARTE: Registros de ejemplo (5 a 10 por tabla) para probar todos los módulos
-- Todos los usuarios de ejemplo tienen la contraseña: Musi2026
-- ---------------------------------------------------------------------
USE `ventas`;

INSERT INTO `caja` (`caja_id`, `caja_numero`, `caja_nombre`, `caja_efectivo`, `caja_estado`) VALUES
(3, 3, 'Caja Mostrador', 0.00, 'Habilitada'),
(4, 4, 'Caja Eventos', 0.00, 'Habilitada'),
(5, 5, 'Caja Taller', 0.00, 'Habilitada');

INSERT INTO `cliente` (`cliente_id`, `cliente_tipo_documento`, `cliente_numero_documento`, `cliente_nombre`, `cliente_apellido`, `cliente_provincia`, `cliente_ciudad`, `cliente_direccion`, `cliente_telefono`, `cliente_email`) VALUES
(2, 'DNI', '72345611', 'Carlos', 'Mendoza Rojas', 'Lima', 'Lima', 'Jr. Cusco 245', '912345601', 'carlos.mendoza@correo.pe'),
(3, 'DNI', '73456722', 'Ana', 'Torres Gutiérrez', 'Arequipa', 'Arequipa', 'Av. Ejército 512', '912345602', 'ana.torres@correo.pe'),
(4, 'DNI', '74567833', 'Luis', 'Condori Mamani', 'Puno', 'Puno', 'Jr. Lima 118', '912345603', 'luis.condori@correo.pe'),
(5, 'DNI', '75678944', 'Elena', 'Vargas Poma', 'Cusco', 'Cusco', 'Calle Mesón 77', '912345604', 'elena.vargas@correo.pe'),
(6, 'DNI', '76789055', 'Miguel', 'Ramos Chávez', 'Lima', 'Lima', 'Av. Arequipa 1530', '912345605', 'miguel.ramos@correo.pe'),
(7, 'DNI', '77890166', 'Sofía', 'Delgado Núñez', 'Junín', 'Huancayo', 'Av. Giráldez 340', '912345606', 'sofia.delgado@correo.pe'),
(8, 'DNI', '78901277', 'Pedro', 'Apaza Ccori', 'Puno', 'Juliaca', 'Jr. San Román 902', '912345607', 'pedro.apaza@correo.pe');

INSERT INTO `usuario` (`usuario_id`, `usuario_nombre`, `usuario_apellido`, `usuario_email`, `usuario_usuario`, `usuario_clave`, `usuario_foto`, `caja_id`, `usuario_tipo_documento`, `usuario_numero_documento`, `usuario_cargo`, `usuario_telefono`, `usuario_genero`, `usuario_estado`, `cliente_id`) VALUES
(2, 'Lucía', 'Paredes Vega', 'lucia.paredes@musiventa.pe', 'lparedes', '$2y$12$NmLaz82c.IMiK3/8mYweqe/xxmxUtRj/cX0odVMIz6guICVEK4qR.', 'img/avatares/avatar2.svg', 1, 'DNI', '45123678', 'Cajero', '987100201', 'Femenino', 'Activa', NULL),
(3, 'Jorge', 'Huamán Ríos', 'jorge.huaman@musiventa.pe', 'jhuaman', '$2y$12$uHpJji4QlBts50Jx9M08weAxk2z9.ftG5bSJm9SWE4Pa7VhyETcRC', 'img/avatares/avatar5.svg', 3, 'DNI', '46234789', 'Cajero', '987100202', 'Masculino', 'Activa', NULL),
(4, 'Administrador', 'Secundario', 'admin@musiventa.pe', 'admin', '$2y$12$9XT9ssV3xU/ZqNRHLgDgE.2TMQcP5IpcUviiHDfFdpkS.HGqt8pem', 'img/avatares/avatar7.svg', 1, 'DNI', '40345890', 'Administrador', '987100203', 'Femenino', 'Activa', NULL),
(5, 'Diego', 'Salazar Cruz', 'diego.salazar@musiventa.pe', 'dsalazar', '$2y$12$jg/CR48sXf8591Cjm4K2fuXjiKGhH4MfXW3g3zziVd3g8Co3Vi3LW', 'img/avatares/avatar3.svg', 4, 'DNI', '47456901', 'Cajero', '987100204', 'Masculino', 'Activa', NULL),
(6, 'Rosa', 'Flores Mamani', 'rosa.flores@musiventa.pe', 'rflores', '$2y$12$V07Gg9tKWyQ3/J.3IXdNDeLPEWKwuTY47oHh1avtc2y6XgyaEr1em', 'img/avatares/avatar9.svg', 5, 'DNI', '48567012', 'Cajero', '987100205', 'Femenino', 'Activa', NULL),
(7, 'Carlos', 'Mendoza Rojas', 'carlos.mendoza@correo.pe', 'cmendoza', '$2y$12$rR.m8Pa6OjIzSPlyvRXu/.zYs1mRnvfHFBxpwsSVNQ/nDWTwV1eje', 'img/avatares/avatar1.svg', NULL, 'DNI', '72345611', 'Cliente', '912345601', 'Masculino', 'Activa', 2),
(8, 'Ana', 'Torres Gutiérrez', 'ana.torres@correo.pe', 'atorres', '$2y$12$vHEqrBB6nk3nN95TRY1p4O9qUrVlCNTtfOBdq4qnXuGfwOQlnjx/.', 'img/avatares/avatar4.svg', NULL, 'DNI', '73456722', 'Cliente', '912345602', 'Femenino', 'Activa', 3),
(9, 'Luis', 'Condori Mamani', 'luis.condori@correo.pe', 'lcondori', '$2y$12$GxCXUDE3W7AOZPSVvg0zIuCmwpPQd6Yd63taXWN9XosSepnEjjkhK', 'img/avatares/avatar6.svg', NULL, 'DNI', '74567833', 'Cliente', '912345603', 'Masculino', 'Activa', 4);

INSERT INTO `proveedor` (`proveedor_id`, `proveedor_tipo_documento`, `proveedor_numero_documento`, `proveedor_nombre`, `proveedor_direccion`, `proveedor_estado`, `proveedor_encargado`, `proveedor_telefono`, `proveedor_email`) VALUES
(1, 'RUC', '20512345671', 'Distribuidora Musical Andes S.A.C.', 'Av. Industrial 450, Lima', 'Habilitado', 'Raúl Medina', '014567001', 'ventas@musicalandes.pe'),
(2, 'RUC', '20498765432', 'Instrumentos del Sur E.I.R.L.', 'Av. Ejército 890, Arequipa', 'Habilitado', 'Patricia Núñez', '054567002', 'contacto@instrumentosdelsur.pe'),
(3, 'RUC', '20601122334', 'Vientos y Metales Perú S.A.C.', 'Jr. Ayacucho 321, Lima', 'Habilitado', 'Héctor Salinas', '014567003', 'pedidos@vientosymetales.pe'),
(4, 'RUC', '20556677889', 'Percusión Total S.R.L.', 'Av. Brasil 1250, Lima', 'Habilitado', 'Julia Cárdenas', '014567004', 'ventas@percusiontotal.pe'),
(5, 'RUC', '10412345678', 'Artesanías Andinas Quispe', 'Jr. Puno 150, Juliaca', 'Habilitado', 'Wilfredo Quispe', '051567005', 'artesanias.quispe@correo.pe'),
(6, 'RUC', '20587654321', 'Accesorios Musicales Lima S.A.C.', 'Jr. Cusco 780, Lima', 'Habilitado', 'Tania Ríos', '014567006', 'ventas@accesoriosmusicales.pe');

-- Proveedor de cada producto
UPDATE `producto` SET `proveedor_id` = 1 WHERE `producto_codigo` LIKE 'CUE-%';
UPDATE `producto` SET `proveedor_id` = 3 WHERE `producto_codigo` LIKE 'MAD-%' OR `producto_codigo` LIKE 'MET-%';
UPDATE `producto` SET `proveedor_id` = 4 WHERE `producto_codigo` LIKE 'PER-%';
UPDATE `producto` SET `proveedor_id` = 2 WHERE `producto_codigo` LIKE 'TEC-%';
UPDATE `producto` SET `proveedor_id` = 6 WHERE `producto_codigo` LIKE 'ACC-%';
UPDATE `producto` SET `proveedor_id` = 5 WHERE `producto_marca` = 'Artesanal' AND `producto_codigo` NOT LIKE 'ACC-%';

INSERT INTO `compra` (`compra_id`, `compra_fecha`, `compra_subtotal`, `compra_igv`, `compra_total`, `proveedor_id`, `usuario_id`) VALUES
(1, '2026-11-10', 5400.00, 972.00, 6372.00, 1, 1),
(2, '2026-11-12', 10800.00, 1944.00, 12744.00, 3, 1),
(3, '2026-11-15', 2430.00, 437.40, 2867.40, 4, 4),
(4, '2026-11-18', 10160.00, 1828.80, 11988.80, 2, 1),
(5, '2026-11-30', 1970.00, 354.60, 2324.60, 6, 4),
(6, '2026-12-05', 2000.00, 360.00, 2360.00, 5, 1);

INSERT INTO `compra_detalle` (`compra_id`, `producto_id`, `compra_detalle_cantidad`, `compra_detalle_precio`, `compra_detalle_subtotal`) VALUES
(1, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-001' LIMIT 1), 10, 350.00, 3500.00),
(1, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-002' LIMIT 1), 5, 380.00, 1900.00),
(2, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-006' LIMIT 1), 4, 1200.00, 4800.00),
(2, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-008' LIMIT 1), 4, 1500.00, 6000.00),
(3, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'PER-001' LIMIT 1), 6, 280.00, 1680.00),
(3, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'PER-004' LIMIT 1), 5, 150.00, 750.00),
(4, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'TEC-002' LIMIT 1), 8, 520.00, 4160.00),
(4, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'TEC-004' LIMIT 1), 4, 1500.00, 6000.00),
(5, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-001' LIMIT 1), 20, 35.00, 700.00),
(5, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-009' LIMIT 1), 10, 85.00, 850.00),
(5, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-012' LIMIT 1), 15, 28.00, 420.00),
(6, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-001' LIMIT 1), 20, 25.00, 500.00),
(6, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-002' LIMIT 1), 10, 60.00, 600.00),
(6, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-004' LIMIT 1), 6, 150.00, 900.00);

INSERT INTO `venta` (`venta_id`, `venta_codigo`, `venta_fecha`, `venta_hora`, `venta_total`, `venta_pagado`, `venta_cambio`, `usuario_id`, `cliente_id`, `caja_id`, `venta_tipo`, `venta_precio`, `venta_estado`, `venta_descuento`, `venta_descuento_monto`, `venta_subtotal`, `venta_igv`, `venta_comentario`) VALUES
(1, 'VMYMS794U7-1', '2026-11-20', '10:15 am', 560.00, 600.00, 40.00, 2, 2, 1, 'Contado', 'Regular', 'Pagada', 0, 0.00, 474.58, 85.42, ''),
(2, 'MW86HTGPQA-2', '2026-11-21', '11:40 am', 430.00, 430.00, 0.00, 3, 3, 3, 'Contado', 'Mayoreo', 'Pagada', 0, 0.00, 364.41, 65.59, 'Pedido para academia de música'),
(3, 'F7X4MBYLYP-3', '2026-11-24', '04:20 pm', 655.50, 700.00, 44.50, 2, 4, 1, 'Contado', 'Regular', 'Pagada', 5, 34.50, 584.75, 105.25, ''),
(4, 'HTPUTJGSG5-4', '2026-11-26', '09:30 am', 2500.00, 1900.00, 0.00, 5, 5, 4, 'Crédito', 'Regular', 'Pendiente', 0, 0.00, 2118.64, 381.36, 'Pago en cuotas'),
(5, 'LGDYMGWTEU-5', '2026-11-28', '12:05 pm', 1500.00, 1500.00, 0.00, 6, 6, 5, 'Crédito', 'Regular', 'Pagada', 0, 0.00, 1271.19, 228.81, ''),
(6, 'WLSSEA4S4A-6', '2026-12-02', '03:10 pm', 470.00, 500.00, 30.00, 2, 1, 1, 'Contado', 'Regular', 'Pagada', 0, 0.00, 398.31, 71.69, ''),
(7, 'DGRBVHGYW7-7', '2026-12-04', '05:45 pm', 74.00, 100.00, 26.00, 7, 2, 2, 'Contado', 'Regular', 'Pagada', 0, 0.00, 62.71, 11.29, 'Compra en línea'),
(8, 'C3WP75HZS2-8', '2026-12-06', '10:50 am', 258.00, 260.00, 2.00, 8, 3, 2, 'Contado', 'Regular', 'Pagada', 0, 0.00, 218.64, 39.36, 'Compra en línea'),
(9, 'UYD5BUXUHV-9', '2026-12-08', '02:25 pm', 1350.00, 1350.00, 0.00, 3, 8, 3, 'Contado', 'Regular', 'Anulada', 0, 0.00, 1144.07, 205.93, 'Anulada: el cliente no completó el pedido'),
(10, '4WBXNDHLHH-10', '2026-12-11', '06:00 pm', 215.00, 220.00, 5.00, 9, 4, 2, 'Contado', 'Regular', 'Pagada', 0, 0.00, 182.20, 32.80, 'Compra en línea');

INSERT INTO `venta_detalle` (`venta_detalle_cantidad`, `venta_detalle_precio_compra`, `venta_detalle_precio_venta`, `venta_detalle_total`, `venta_detalle_descripcion`, `venta_codigo`, `producto_id`) VALUES
(1, 350.00, 450.00, 450.00, 'Guitarra', 'VMYMS794U7-1', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-001' LIMIT 1)),
(2, 35.00, 55.00, 110.00, 'Cuerdas de guitarra', 'VMYMS794U7-1', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-001' LIMIT 1)),
(5, 25.00, 35.00, 175.00, 'Quena', 'MW86HTGPQA-2', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-001' LIMIT 1)),
(3, 60.00, 85.00, 255.00, 'Zampoña', 'MW86HTGPQA-2', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-002' LIMIT 1)),
(1, 520.00, 690.00, 690.00, 'Teclado de 61 teclas', 'F7X4MBYLYP-3', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'TEC-002' LIMIT 1)),
(1, 1900.00, 2500.00, 2500.00, 'Batería', 'HTPUTJGSG5-4', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'PER-006' LIMIT 1)),
(1, 1200.00, 1500.00, 1500.00, 'Flauta traversa', 'LGDYMGWTEU-5', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-006' LIMIT 1)),
(1, 280.00, 380.00, 380.00, 'Tarola', 'WLSSEA4S4A-6', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'PER-001' LIMIT 1)),
(2, 28.00, 45.00, 90.00, 'Baquetas (tarola, tambor, batería, xilófono)', 'WLSSEA4S4A-6', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-012' LIMIT 1)),
(1, 30.00, 50.00, 50.00, 'Afinador (cuerdas y vientos)', 'DGRBVHGYW7-7', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-017' LIMIT 1)),
(2, 6.00, 12.00, 24.00, 'Púas (guitarra, charango, bajo)', 'DGRBVHGYW7-7', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-006' LIMIT 1)),
(1, 150.00, 230.00, 230.00, 'Charango', 'C3WP75HZS2-8', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-004' LIMIT 1)),
(1, 15.00, 28.00, 28.00, 'Cuerdas de charango', 'C3WP75HZS2-8', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-002' LIMIT 1)),
(1, 1000.00, 1350.00, 1350.00, 'Corneta', 'UYD5BUXUHV-9', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MET-007' LIMIT 1)),
(1, 85.00, 120.00, 120.00, 'Cañas (clarinete, saxofón)', '4WBXNDHLHH-10', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-009' LIMIT 1)),
(1, 60.00, 95.00, 95.00, 'Boquillas (saxofón, clarinete, trompeta, tuba, bombardino)', '4WBXNDHLHH-10', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-010' LIMIT 1));

INSERT INTO `venta_pago` (`venta_id`, `pago_fecha`, `pago_hora`, `pago_monto`, `usuario_id`, `caja_id`) VALUES
(4, '2026-12-03', '06:15 pm', 500.00, 5, 4),
(4, '2026-12-10', '10:05 am', 400.00, 5, 4),
(5, '2026-12-02', '03:30 pm', 600.00, 6, 5),
(5, '2026-12-09', '05:10 pm', 400.00, 6, 5);

INSERT INTO `cotizacion` (`cotizacion_id`, `cotizacion_codigo`, `cotizacion_fecha`, `cotizacion_hora`, `cotizacion_precio`, `cotizacion_descuento`, `cotizacion_descuento_monto`, `cotizacion_subtotal`, `cotizacion_igv`, `cotizacion_total`, `usuario_id`, `cliente_id`, `caja_id`) VALUES
(1, 'COT-2026-001', '2026-11-18', '09:10 am', 'Regular', 0, 0.00, 2118.64, 381.36, 2500.00, 2, 2, 1),
(2, 'COT-2026-002', '2026-11-23', '01:30 pm', 'Regular', 5, 52.00, 881.36, 158.64, 988.00, 3, 5, 3),
(3, 'COT-2026-003', '2026-11-27', '10:45 am', 'Mayoreo', 0, 0.00, 4745.76, 854.24, 5600.00, 5, 6, 4),
(4, 'COT-2026-004', '2026-12-01', '04:05 pm', 'Regular', 0, 0.00, 1703.39, 306.61, 2010.00, 2, 7, 1),
(5, 'COT-2026-005', '2026-12-07', '11:20 am', 'Regular', 0, 0.00, 2711.86, 488.14, 3200.00, 6, 8, 5),
(6, 'COT-2026-006', '2026-12-10', '03:40 pm', 'Regular', 5, 95.50, 1618.64, 291.36, 1814.50, 4, 3, 1);

INSERT INTO `cotizacion_detalle` (`cotizacion_id`, `producto_id`, `cotizacion_detalle_cantidad`, `cotizacion_detalle_precio`, `cotizacion_detalle_total`, `cotizacion_detalle_codigo`, `cotizacion_detalle_descripcion`) VALUES
(1, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'PER-006' LIMIT 1), 1, 2500.00, 2500.00, 'PER-006', 'Batería'),
(2, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-002' LIMIT 1), 2, 520.00, 1040.00, 'CUE-002', 'Violín'),
(3, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MET-004' LIMIT 1), 1, 5600.00, 5600.00, 'MET-004', 'Tuba'),
(4, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'TEC-004' LIMIT 1), 1, 1950.00, 1950.00, 'TEC-004', 'Teclado de 88 teclas'),
(4, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-015' LIMIT 1), 1, 60.00, 60.00, 'ACC-015', 'Pedal de sustain (teclado arreglista)'),
(5, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-009' LIMIT 1), 1, 3200.00, 3200.00, 'MAD-009', 'Saxofón soprano'),
(6, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'CUE-005' LIMIT 1), 1, 1850.00, 1850.00, 'CUE-005', 'Arpa'),
(6, (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-020' LIMIT 1), 1, 60.00, 60.00, 'ACC-020', 'Funda para guitarra, violín y saxofón');

INSERT INTO `movimiento` (`movimiento_fecha`, `movimiento_hora`, `movimiento_tipo`, `movimiento_anterior`, `movimiento_cantidad`, `movimiento_actual`, `movimiento_motivo`, `caja_id`, `usuario_id`) VALUES
('2026-11-19', '08:30 am', 'Entrada de efectivo', 0.00, 300.00, 300.00, 'Apertura de caja - sencillo', 1, 1),
('2026-11-19', '08:35 am', 'Entrada de efectivo', 0.00, 200.00, 200.00, 'Apertura de caja - sencillo', 3, 1),
('2026-11-19', '08:40 am', 'Entrada de efectivo', 0.00, 200.00, 200.00, 'Apertura de caja - sencillo', 4, 1),
('2026-11-19', '08:45 am', 'Entrada de efectivo', 0.00, 150.00, 150.00, 'Apertura de caja - sencillo', 5, 1),
('2026-12-03', '06:00 pm', 'Retiro de efectivo', 1930.50, 400.00, 1530.50, 'Depósito al banco', 1, 4),
('2026-12-05', '01:00 pm', 'Retiro de efectivo', 595.00, 250.00, 345.00, 'Pago de servicios del local', 3, 1),
('2026-12-08', '09:00 am', 'Retiro de efectivo', 320.00, 100.00, 220.00, 'Traslado a Caja Principal', 2, 1),
('2026-12-08', '09:05 am', 'Entrada de efectivo', 1485.50, 100.00, 1585.50, 'Traslado desde Tienda en línea', 1, 1);

INSERT INTO `devolucion` (`devolucion_fecha`, `devolucion_hora`, `devolucion_tipo`, `producto_id`, `devolucion_cantidad`, `devolucion_precio`, `devolucion_total`, `devolucion_reembolso`, `devolucion_motivo`, `venta_id`, `compra_id`, `usuario_id`, `caja_id`) VALUES
('2026-11-22', '09:40 am', 'Devolución de venta', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-001' LIMIT 1), 1, 55.00, 55.00, 55.00, 'Cuerdas de otro calibre', 1, NULL, 2, 1),
('2026-11-25', '12:10 pm', 'Devolución de venta', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-001' LIMIT 1), 1, 35.00, 35.00, 35.00, 'No era el tono pedido', 2, NULL, 3, 3),
('2026-12-05', '11:00 am', 'Devolución de venta', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-012' LIMIT 1), 1, 45.00, 45.00, 45.00, 'Compró un par de más', 6, NULL, 2, 1),
('2026-12-05', '05:20 pm', 'Devolución de venta', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'ACC-006' LIMIT 1), 1, 12.00, 12.00, 12.00, 'Calibre equivocado', 7, NULL, 7, 2),
('2026-11-16', '10:30 am', 'Devolución de compra', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'PER-001' LIMIT 1), 1, 280.00, 280.00, 0.00, 'Parche dañado de fábrica', NULL, 3, 1, NULL),
('2026-12-06', '09:15 am', 'Devolución de compra', (SELECT `producto_id` FROM `producto` WHERE `producto_codigo` = 'MAD-002' LIMIT 1), 1, 60.00, 60.00, 0.00, 'Zampoña con rajadura', NULL, 6, 1, NULL);

-- Efectivo actual de cada caja (suma de ventas, pagos, movimientos y reembolsos de arriba)
UPDATE `caja` SET `caja_efectivo` = 1585.50 WHERE `caja_id` = 1;
UPDATE `caja` SET `caja_efectivo` = 435.00 WHERE `caja_id` = 2;
UPDATE `caja` SET `caja_efectivo` = 345.00 WHERE `caja_id` = 3;
UPDATE `caja` SET `caja_efectivo` = 2100.00 WHERE `caja_id` = 4;
UPDATE `caja` SET `caja_efectivo` = 1650.00 WHERE `caja_id` = 5;

-- Datos de la empresa de ejemplo
UPDATE `empresa` SET `empresa_telefono` = '987654321', `empresa_email` = 'contacto@musiventa.pe', `empresa_direccion` = 'Av. Los Músicos 123, Lima', `empresa_ruc` = '20512345678' WHERE `empresa_id` = (SELECT `empresa_id` FROM (SELECT MIN(`empresa_id`) AS `empresa_id` FROM `empresa`) AS t);
