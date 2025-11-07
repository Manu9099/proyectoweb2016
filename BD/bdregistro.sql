-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-06-2017 a las 05:59:24
-- Versión del servidor: 5.7.14
-- Versión de PHP: 5.6.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bdregistro`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bd_registro`
--

CREATE TABLE `bd_registro` (
  `id_usuario` int(6) NOT NULL,
  `usuario` varchar(8) NOT NULL,
  `clave` text NOT NULL,
  `apellidos` varchar(40) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `nombres` varchar(40) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `cel` varchar(10) NOT NULL,
  `email` varchar(35) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `bd_registro`
--

INSERT INTO `bd_registro` (`id_usuario`, `usuario`, `clave`, `apellidos`, `nombres`, `cel`, `email`) VALUES
(15, 'al2', '$2y$10$VOUy85qJs2JS9RO4U6pHhuxIFli3STP7oAdMvgjgd9Y2K9qhGQCnu', 'RÃ¡ez Blas', 'Aldo IvÃ¡n', '924723293', 'al2_ze@outlook.es');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `cod_pro` int(6) NOT NULL,
  `model_pro` varchar(30) NOT NULL,
  `cate_pro` varchar(30) NOT NULL,
  `marca` varchar(12) NOT NULL,
  `des_pro` text NOT NULL,
  `stockact_pro` int(11) NOT NULL,
  `precio_pro` decimal(10,0) NOT NULL,
  `anio_pro` varchar(5) NOT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `foto_pro1` varchar(200) DEFAULT NULL,
  `usuario` varchar(12) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`cod_pro`, `model_pro`, `cate_pro`, `marca`, `des_pro`, `stockact_pro`, `precio_pro`, `anio_pro`, `fecha_subida`, `foto_pro1`, `usuario`) VALUES
(123456, 'asus gamer', 'Laptop', 'Asus', 'Potenta laptop', 3, '750', '2017', '2017-06-26 02:48:40', '../fotos/	auri-des.gif', 'al2'),
(231231, 'SRS-A3', 'Altavoz', 'Sony', 'altavoces para PC', 6, '99', '2018', '2017-06-26 04:55:24', '../fotos/	original.jpg', 'al2'),
(543543, 'Traveler 9005BT', 'Laptop', 'Genius', '- Ratón Bluetooth, azul', 6, '15', '2017', '2017-06-26 05:03:48', '../fotos/	descarga.jpg', 'al2'),
(456456, 'Elite x3 ', 'Smartphone', 'HP', 'Smartphone Libre Windows (5.96",Qualcomm Snapdragon 820, 4 GB RAM, 64 GB Almacenamiento, 16 MP Camara Trasera, 4150 mAh de bateria, Doble SIM, Windows 10 Mobile); Grafito y Cromo', 45, '340', '2016', '2017-06-26 05:09:06', '../fotos/	descarga (1).jpg', 'al2'),
(576576, 'RK100', 'Teclado', 'Rii', 'Teclado para Juegos, Mecánica Feel Gaming Keyboard, USB LED Retroiluminada con Conexión de Cable del Juego Teclado Negro (layout Español)', 4, '30', '2016', '2017-06-26 05:12:08', '../fotos/	teclado.jpg', 'al2'),
(245245, 'JIB', 'Auricular', 'Skullcandy', 'Auricular de botón, color Rasta', 66, '40', '2012', '2017-06-26 05:29:54', '../fotos/	619rw8HDJDL._SL1500_.jpg', 'al2');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bd_registro`
--
ALTER TABLE `bd_registro`
  ADD PRIMARY KEY (`id_usuario`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`cod_pro`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bd_registro`
--
ALTER TABLE `bd_registro`
  MODIFY `id_usuario` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `cod_pro` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=576577;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
