-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 17-11-2024 a las 17:38:25
-- Versión del servidor: 8.0.30
-- Versión de PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `pitzaz`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `telefono`, `direccion`) VALUES
(1, 'Angel Ulises jimenez carrales', '5518111110', 'La paz'),
(2, 'Ester Abigail Martinez Cianca', '5512121212', 'La paz');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pedido`
--

CREATE TABLE `detalles_pedido` (
  `id_detalle` int NOT NULL,
  `id_pedido` int DEFAULT NULL,
  `id_producto` int DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `sin_ingrediente` varchar(50) NOT NULL,
  `refresco` varchar(50) NOT NULL,
  `comer_aqui` varchar(50) NOT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `detalles_pedido`
--

INSERT INTO `detalles_pedido` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `sin_ingrediente`, `refresco`, `comer_aqui`, `subtotal`) VALUES
(1, 1, 2, 1, 'normal', 'no refresco', 'si', 500.00),
(2, 2, 5, 1, 'normal', 'coca cola', 'no', 300.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleados`
--

CREATE TABLE `empleados` (
  `id_empleado` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `edad` int NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `imagen` longblob,
  `imagen_tipo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empleados`
--

INSERT INTO `empleados` (`id_empleado`, `nombre`, `edad`, `telefono`, `direccion`, `imagen`, `imagen_tipo`) VALUES
(10, 'demetra', 32, '5516151413', 'virginia', '', 'image/jpeg'),
(11, 'Claudia Angelica Reyes Cruz', 32, '5514131211', 'santa fe', '', 'image/jpeg');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `general`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `general` (
`id_cliente` int
,`cliente_nombre` varchar(100)
,`cliente_telefono` varchar(20)
,`cliente_direccion` varchar(200)
,`fecha_pedido` date
,`cantidad` int
,`producto_nombre` varchar(100)
,`producto_precio` decimal(10,2)
,`producto_descripcion` text
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `historial_cambio`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `historial_cambio` (
`id_cliente` int
,`cliente_nombre` varchar(100)
,`cliente_telefono` varchar(20)
,`cliente_direccion` varchar(200)
,`fecha_pedido` date
,`producto_nombre` varchar(100)
,`producto_descripcion` text
,`cantidad` int
,`sin_ingrediente` varchar(50)
,`refresco` varchar(50)
,`comer_aqui` varchar(50)
,`total_esperado` decimal(10,2)
,`total_calculado` decimal(32,2)
,`Cambio_Final` decimal(33,2)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int NOT NULL,
  `id_cliente` int DEFAULT NULL,
  `fecha_pedido` date DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_cliente`, `fecha_pedido`, `total`) VALUES
(1, 1, '2024-09-07', 1000.00),
(2, 2, '2024-09-07', 500.00);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `pedidos_unidos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `pedidos_unidos` (
`id_detalle` int
,`id_pedido` int
,`id_producto` int
,`cantidad` int
,`subtotal` decimal(10,2)
,`id_cliente` int
,`fecha_pedido` date
,`total` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `descripcion` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `precio`, `descripcion`) VALUES
(1, 'Gran planeta', 200.00, '12 rebanadas'),
(2, 'Andromeda', 500.00, '20 rebanadas'),
(3, 'Galaxia', 250.00, '10 rebanadas, en mis sueños mis recuerdos'),
(4, 'Vialactea', 400.00, '15 rebanadas,piña, queso'),
(5, 'Asteroide', 300.00, '12 rebanadas, peperoni, piña, queso, jamon');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `refrescos`
--

CREATE TABLE `refrescos` (
  `id_refresco` int NOT NULL,
  `litros` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura para la vista `general`
--
DROP TABLE IF EXISTS `general`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `general`  AS SELECT `c`.`id_cliente` AS `id_cliente`, `c`.`nombre` AS `cliente_nombre`, `c`.`telefono` AS `cliente_telefono`, `c`.`direccion` AS `cliente_direccion`, `p`.`fecha_pedido` AS `fecha_pedido`, `dp`.`cantidad` AS `cantidad`, `pr`.`nombre` AS `producto_nombre`, `pr`.`precio` AS `producto_precio`, `pr`.`descripcion` AS `producto_descripcion` FROM (((`clientes` `c` left join `pedidos` `p` on((`p`.`id_cliente` = `c`.`id_cliente`))) left join `detalles_pedido` `dp` on((`dp`.`id_pedido` = `p`.`id_pedido`))) left join `productos` `pr` on((`dp`.`id_producto` = `pr`.`id_producto`))) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `historial_cambio`
--
DROP TABLE IF EXISTS `historial_cambio`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `historial_cambio`  AS SELECT `c`.`id_cliente` AS `id_cliente`, `c`.`nombre` AS `cliente_nombre`, `c`.`telefono` AS `cliente_telefono`, `c`.`direccion` AS `cliente_direccion`, `p`.`fecha_pedido` AS `fecha_pedido`, `pr`.`nombre` AS `producto_nombre`, `pr`.`descripcion` AS `producto_descripcion`, `dp`.`cantidad` AS `cantidad`, `dp`.`sin_ingrediente` AS `sin_ingrediente`, `dp`.`refresco` AS `refresco`, `dp`.`comer_aqui` AS `comer_aqui`, `p`.`total` AS `total_esperado`, coalesce(sum(`dp`.`subtotal`),0) AS `total_calculado`, (`p`.`total` - coalesce(sum(`dp`.`subtotal`),0)) AS `Cambio_Final` FROM (((`clientes` `c` left join `pedidos` `p` on((`p`.`id_cliente` = `c`.`id_cliente`))) left join `detalles_pedido` `dp` on((`dp`.`id_pedido` = `p`.`id_pedido`))) left join `productos` `pr` on((`dp`.`id_producto` = `pr`.`id_producto`))) GROUP BY `c`.`id_cliente`, `p`.`fecha_pedido`, `pr`.`nombre`, `pr`.`descripcion`, `dp`.`cantidad`, `dp`.`sin_ingrediente`, `dp`.`refresco`, `dp`.`comer_aqui`, `p`.`total` ;

-- --------------------------------------------------------

--
-- Estructura para la vista `pedidos_unidos`
--
DROP TABLE IF EXISTS `pedidos_unidos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`ulises`@`localhost` SQL SECURITY DEFINER VIEW `pedidos_unidos`  AS SELECT `dp`.`id_detalle` AS `id_detalle`, `dp`.`id_pedido` AS `id_pedido`, `dp`.`id_producto` AS `id_producto`, `dp`.`cantidad` AS `cantidad`, `dp`.`subtotal` AS `subtotal`, `p`.`id_cliente` AS `id_cliente`, `p`.`fecha_pedido` AS `fecha_pedido`, `p`.`total` AS `total` FROM (`detalles_pedido` `dp` join `pedidos` `p` on((`dp`.`id_pedido` = `p`.`id_pedido`))) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `empleados`
--
ALTER TABLE `empleados`
  ADD PRIMARY KEY (`id_empleado`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `fk_cliente` (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `refrescos`
--
ALTER TABLE `refrescos`
  ADD PRIMARY KEY (`id_refresco`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  MODIFY `id_detalle` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `refrescos`
--
ALTER TABLE `refrescos`
  MODIFY `id_refresco` int NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  ADD CONSTRAINT `detalles_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`),
  ADD CONSTRAINT `detalles_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
