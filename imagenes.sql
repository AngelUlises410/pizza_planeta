-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 24-11-2024 a las 21:48:24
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
-- Base de datos: `enfermeria4`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes`
--

CREATE TABLE `imagenes` (
  `id` int NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_spanish_ci NOT NULL,
  `pais` varchar(255) COLLATE utf8mb4_spanish_ci NOT NULL,
  `edad` varchar(255) COLLATE utf8mb4_spanish_ci NOT NULL,
  `correo` varchar(255) COLLATE utf8mb4_spanish_ci NOT NULL,
  `matricula` varchar(255) COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha` date DEFAULT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `imagenes`
--

INSERT INTO `imagenes` (`id`, `nombre`, `pais`, `edad`, `correo`, `matricula`, `fecha`, `url`) VALUES
(27, 'Courtney Jines', 'Estados Unidos', '32', 'courtneyjines@hotmail.com', 'californie', '2024-03-03', '../../assets/resources/331full-courtney-jines.jpg'),
(28, 'Angel Ulises', 'Mexico', '31', 'nick@hotmail.com', '102020', '1992-04-27', '../../assets/resources/89715384_126311535609654_7668127766265325269_n.jpg'),
(31, 'Reaven', 'Mexico', '16', 'teillier@hotmail.com', '7777', '2011-10-20', '../../assets/resources/reivin1.jpg'),
(32, 'Jorge', 'México', '25', 'man@hotmail.com', '33334', '2013-02-14', '../../assets/resources/juice.jpg'),
(34, 'Courtney Jines Euu', 'Estados Unidos', '31', 'estrella@hotmail.com', '9999', '2024-03-30', '../../assets/resources/unknown_12797704_517429725128795_1076489738_n.jpg'),
(35, 'tomas raquelino preuss', 'chile', '40', 'oyiye_mex@hotmail.com', '6767667', '2019-05-15', '../../assets/resources/103536251_247220356577893_4768001828802442826_n.jpg'),
(36, 'Courtney', 'Estados Unidos', '21', 'estados@hotmail.com', '5555', '2020-10-23', '../../assets/resources/82151802_1166112230399469_6128979314630900189_n.jpg'),
(37, 'monkity', 'Estados Unidos', '17', 'hermosa@hotmail.com', '1010', '2017-04-21', '../../assets/resources/unknown_1530746_1992449164312743_676503353_n.jpg'),
(39, 'nick valensi jr', 'México', '2', 'reptilia@hotmail.com', '55444', '2001-09-11', '../../assets/resources/Room_on_Fire_cover.jpg'),
(40, 'rayo', 'rayos', '34', 'rayo@gmail.com', '71', '2002-01-09', '../../assets/resources/santacruz.jpg'),
(41, 'ian', 'México', '11', 'virginia@hotmail.com', 'hola', '2022-11-08', '../../assets/resources/unknown_121263937_133936091399310_85964416133256039_n.jpg'),
(42, 'americano', 'inglaterra', '8', 'juno@hotmail.com', '6622', '2024-02-05', '../../assets/resources/89710539_2795297763850536_8208938616320783098_n.jpg'),
(43, 'prehistorico', 'chile', '30', 'prehistorico@hotmail.com', '131214', '2024-03-27', '../../assets/resources/450full-courtney-jines.jpg'),
(44, 'jines', 'virginiaoe', '12', 'jines@hotmail.com', '131214', '2024-03-09', '../../assets/resources/unknown_145337143_444268133367905_8927763229288658644_n.jpg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `imagenes`
--
ALTER TABLE `imagenes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
