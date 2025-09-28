-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 28-09-2025 a las 00:55:58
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
(2, 'ester cianca', '5512121212', 'La paz'),
(3, 'Alejandro magno', '5513121311', 'roma italia'),
(4, 'Tomas preuss', '5516161515', 'chile');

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
(1, 1, 2, 1, 'normal', 'no refresco', 'si', 160.00),
(2, 2, 5, 1, 'normal', 'coca cola', 'no', 180.00),
(3, 3, 1, 1, 'normal', 'fanta', 'si', 160.00),
(4, 4, 16, 1, 'normal', 'pepsi', 'si', 100.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id_usuario` int NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id_usuario`, `usuario`, `contrasena`) VALUES
(1, 'angel', '12345'),
(2, 'tete', '12345'),
(1, 'angel', '12345'),
(2, 'tete', '12345');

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
(11, 'Claudia Angelica Reyes Cruz', 32, '5514131211', 'santa fe', '', 'image/jpeg'),
(12, 'america', 27, '5512121212', 'la paz ', '', 'image/jpeg'),
(13, 'lopez ', 12, '5512121212', 'los reyes', 0x2e2e2f6173736574732f696d616765732f37353235393535315f3236373837383630313135323831375f353933333031323639313730353131393537305f6e2e6a7067, NULL),
(14, 'los reyes', 15, '5512121212', 'los aeropuertos', 0x2e2e2f6173736574732f696d616765732f34343266756c6c2d636f7572746e65792d6a696e65732e6a7067, NULL),
(15, 'tomas', 16, '55121212', 'los reyes', 0x2e2e2f6173736574732f696d616765732f33373166756c6c2d636f7572746e65792d6a696e65732e6a7067, NULL),
(16, 'Angel Ulises jimenez carrales', 32, NULL, NULL, NULL, NULL);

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
-- Estructura de tabla para la tabla `imagenes`
--

CREATE TABLE `imagenes` (
  `id` int NOT NULL,
  `nombre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `pais` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `edad` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `correo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `matricula` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha` date DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `imagenes`
--

INSERT INTO `imagenes` (`id`, `nombre`, `pais`, `edad`, `correo`, `matricula`, `fecha`, `url`) VALUES
(48, 'Angel Ulises jimenez carrales', 'México', '32', 'oyiye@hotmail.com', '196010017', '2021-07-01', 'WhatsApp Image 2024-06-24 at 9.36.23 AM.jpeg'),
(49, 'claudia angelica reyes cruz', 'México', '33', 'caludia_caldo@hotmail.com', '19191919', '2024-12-05', 'claudia.jpg'),
(50, 'Courtney Jines', 'Mexico', '33', 'abigail@hotmail.com', '196010016', '2024-12-08', 'jinez.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mostrador`
--

CREATE TABLE `mostrador` (
  `id` int NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `pais` varchar(255) NOT NULL,
  `fecha` date DEFAULT NULL,
  `imagen` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `mostrador`
--

INSERT INTO `mostrador` (`id`, `nombre`, `pais`, `fecha`, `imagen`) VALUES
(1, 'Andromeda', 'México', '2024-12-25', '1735160215_Andromeda.jpg'),
(2, 'Asteroide', 'mexico', '2024-12-25', '1735160171_Asteroide.jpg'),
(3, 'Galaxia', 'chile', '2024-12-18', '1735160116_Galaxia.jpg'),
(4, 'Vialactea', 'Mexico', '2024-12-24', '1735160541_vialactea.jpg'),
(5, 'Gran planeta', 'México', '2024-12-17', '1735174659_1735160171_Asteroide.jpg');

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
(1, 1, '2024-09-07', 200.00),
(2, 2, '2024-09-07', 200.00),
(3, 3, '2025-02-09', 170.00),
(4, 4, '2025-02-08', 200.00);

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
(1, 'Gran planeta', 150.00, '12 rebanadas'),
(2, 'Andromeda', 160.00, '20 rebanadas'),
(3, 'Galaxia', 250.00, '10 rebanadas, en mis sueños mis recuerdos'),
(4, 'Vialactea', 190.00, '15 rebanadas,piña, queso'),
(5, 'Asteroide', 180.00, '12 rebanadas, peperoni, piña, queso, jamon'),
(16, 'Interestelar', 100.00, '11 rebanadas');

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
-- Indices de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mostrador`
--
ALTER TABLE `mostrador`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  MODIFY `id_detalle` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `empleados`
--
ALTER TABLE `empleados`
  MODIFY `id_empleado` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT de la tabla `mostrador`
--
ALTER TABLE `mostrador`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
