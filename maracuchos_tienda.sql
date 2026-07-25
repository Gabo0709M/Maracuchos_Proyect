-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-06-2026 a las 04:17:05
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `maracuchos_tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `conversion`
--

CREATE TABLE `conversion` (
  `conver_de` varchar(50) NOT NULL,
  `conver_a` varchar(50) NOT NULL,
  `valor` decimal(50,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `conversion`
--

INSERT INTO `conversion` (`conver_de`, `conver_a`, `valor`) VALUES
('COP', 'BsS', 5.00000000),
('USD', 'BsS', 554.42580000),
('USD', 'COP', 3500.00000000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_escolar`
--

CREATE TABLE `productos_escolar` (
  `id_escolar` int(50) NOT NULL,
  `producto` varchar(100) NOT NULL,
  `espcf_prodct` varchar(50) NOT NULL,
  `precio` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `tamaño` varchar(50) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `visible` enum('Visible','Oculto') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `productos_escolar`
--

INSERT INTO `productos_escolar` (`id_escolar`, `producto`, `espcf_prodct`, `precio`, `marca`, `color`, `tamaño`, `imagen`, `visible`) VALUES
(1, 'morral', 'Morral Primavera', '15000', 'Primavera', '', '', 'images\\productos\\morral-primavera.jpeg', 'Visible'),
(2, 'morral', 'Morral Scribe', '12000', 'Scribe', '', '', 'images\\productos\\morral-scribe.jpeg', 'Visible'),
(3, 'morral', 'Morral Totto', '20000', 'Totto', '', '', 'images\\productos\\morral-totto.jpeg', 'Visible'),
(4, 'cuaderno', 'Cuaderno Norma', '3000', 'Norma', '', '', 'images\\productos\\cuaderno-norma.jpeg', 'Visible'),
(5, 'cuaderno', 'Cuaderno Primavera', '12000', 'Primavera', '', '', 'images\\productos\\cuaderno-primavera.jpeg', 'Visible'),
(6, 'cuaderno', 'Cuaderno Scribe', '5000', 'Scribe', '', '', 'images\\productos\\cuaderno-scribe.jpeg', 'Visible'),
(7, 'lapiz', 'Lápiz Kores', '2000', 'Kores', '', '', 'images\\productos\\lapiz-kores.jpeg', 'Visible'),
(8, 'lapiz', 'Lápiz Paper Mate', '2500', 'Paper Mate', '', '', 'images\\productos\\lapiz-papermate.jpeg', 'Visible'),
(9, 'lapiz', 'Lápiz Primavera', '3000', 'Primavera', '', '', 'images\\productos\\lapiz-primavera.jpeg', 'Visible'),
(10, 'sacapunta', 'Sacapunta Norma', '4000', 'Norma', '', '', 'images\\productos\\sacapunta-norma.jpeg', 'Visible'),
(11, 'sacapunta', 'Sacapunta Primavera', '3200', 'Primavera', '', '', 'images\\productos\\sacapunta-primavera.jpeg', 'Visible'),
(12, 'sacapunta', 'Sacapunta MOR', '2500', 'MOR', '', '', 'images\\productos\\sacapunta-mor.jpg', 'Visible'),
(13, 'borrador', 'Borrador Mayka', '3000', 'Mayka', '', '', 'images\\productos\\borrador-mayka.jpeg', 'Visible'),
(14, 'borrador', 'Borrador Primavera', '3500', 'Primavera', '', '', 'images\\productos\\borrador-primavera.jpeg', 'Visible'),
(15, 'borrador', 'Borrador Scribe', '4500', 'Scribe', '', '', 'images\\productos\\borrador-scribe.jpeg', 'Visible'),
(16, 'colores', 'Colores Norma', '10000', 'Norma', '', '', 'images\\productos\\colores-norma.jpeg', 'Visible'),
(17, 'colores', 'Colores Paper Mate', '14000', 'Paper Mate', '', '', 'images\\productos\\colores-papermate.jpeg', 'Visible'),
(18, 'colores', 'Colores Primavera', '20000', 'Primavera', '', '', 'images\\productos\\colores-primavera.jpeg', 'Visible'),
(19, 'diccionario', 'Diccionario Larousse', '20000', 'Larousse', '', '', 'images\\productos\\diccionario-larousse.jpeg', 'Visible'),
(20, 'diccionario', 'Diccionario Primavera', '25000', 'Primavera', '', '', 'images\\productos\\diccionario-primavera.jpeg', 'Visible'),
(21, 'diccionario', 'Diccionario Santillana', '18000', 'Santillana', '', '', 'images\\productos\\diccionario-santillana.jpeg', 'Visible'),
(22, 'morral', 'Morral Victorinox', '15000', 'Victorinox', '', '', 'images\\productos\\morral-victorinox.jpeg', 'Visible'),
(23, 'morral', 'Morral Jansport', '12000', 'Jansport', '', '', 'images\\productos\\morral-jansport.jpeg', 'Visible'),
(24, 'morral', 'Morral Herschel', '20000', 'Herschel', '', '', 'images\\productos\\morral-herschel.jpeg', 'Visible'),
(25, 'cuaderno', 'Cuaderno Estrella', '3000', 'Estrella', '', '', 'images\\productos\\cuaderno-estrella.jpeg', 'Visible'),
(26, 'cuaderno', 'Cuaderno Caribe', '12000', 'Caribe', '', '', 'images\\productos\\cuaderno-caribe.jpeg', 'Visible'),
(27, 'cuaderno', 'Cuaderno Oxford', '5000', 'Oxford', '', '', 'images\\productos\\cuaderno-oxford.jpeg', 'Visible'),
(28, 'lapiz', 'Lápiz Faber-Castell', '2000', 'Faber-Castell', '', '', 'images\\productos\\lapiz-fabercastell.jpeg', 'Visible'),
(29, 'lapiz', 'Lápiz Prismacolor', '2500', 'Prismacolor', '', '', 'images\\productos\\lapiz-prismacolor.jpeg', 'Visible'),
(30, 'lapiz', 'Lápiz Stabilo', '3000', 'Stabilo', '', '', 'images\\productos\\lapiz-stabilo.jpeg', 'Visible'),
(31, 'sacapunta', 'Sacapunta Faber-Castell', '4000', 'Faber-Castell', '', '', 'images\\productos\\sacapunta-fabercastell.jpeg', 'Visible'),
(32, 'sacapunta', 'Sacapunta Maped', '3200', 'Maped', '', '', 'images\\productos\\sacapunta-maped.jpeg', 'Visible'),
(33, 'sacapunta', 'Sacapunta Prismacolor', '2500', 'Prismacolor', '', '', 'images\\productos\\sacapunta-prismacolor.jpeg', 'Visible'),
(34, 'borrador', 'Borrador Faber-Castell', '3000', 'Faber-Castell', '', '', 'images\\productos\\borrador-fabercastell.jpeg', 'Visible'),
(35, 'borrador', 'Borrador Pentel', '3500', 'Pentel', '', '', 'images\\productos\\borrador-pentel.jpeg', 'Visible'),
(36, 'borrador', 'Borrador Staedtler', '4500', 'Staedtler', '', '', 'images\\productos\\borrador-staedtler.jpeg', 'Visible'),
(37, 'colores', 'Colores Kores', '10000', 'Kores', '', '', 'images\\productos\\colores-kores.jpeg', 'Visible'),
(38, 'colores', 'Colores Faber-Castell', '14000', 'Faber-Castell', '', '', 'images\\productos\\colores-fabercastell.jpeg', 'Visible'),
(39, 'colores', 'Colores Prismacolor', '20000', 'Prismacolor', '', '', 'images\\productos\\colores-prismacolor.jpeg', 'Visible'),
(40, 'diccionario', 'Diccionario Norma', '20000', 'Norma', '', '', 'images\\productos\\diccionario-norma.jpeg', 'Visible'),
(41, 'diccionario', 'Diccionario Oceano', '25000', 'Oceano', '', '', 'images\\productos\\diccionario-oceano.jpeg', 'Visible'),
(42, 'diccionario', 'Diccionario de la RAE', '18000', 'RAE', '', '', 'images\\productos\\diccionario-rae.jpeg', 'Visible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_general`
--

CREATE TABLE `productos_general` (
  `id_general` int(50) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `producto` varchar(50) NOT NULL,
  `min-precio` varchar(100) NOT NULL,
  `max-precio` varchar(100) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `vinculo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `productos_general`
--

INSERT INTO `productos_general` (`id_general`, `categoria`, `producto`, `min-precio`, `max-precio`, `imagen`, `vinculo`) VALUES
(1, 'tecnologia', 'Monitores', '80.000', '140.000', 'images\\productos\\monitor-dell.jpeg', 'monitor'),
(2, 'tecnologia', 'Calculadoras', '15.000', '30.000', 'images\\productos\\calculadora-generica.jpeg', 'calculadora'),
(3, 'tecnologia', 'Walkie-Talkies', '50.000', '78.000', 'images\\productos\\walkie-motorola.jpeg', 'walkie'),
(4, 'tecnologia', 'Teléfonos Fijos', '127.000', '160.000', 'images\\productos\\telf-fijo-sendtel.jpeg', 'telf-fijo'),
(5, 'tecnologia', 'Teléfonos Móviles', '200.000', '500.000', 'images\\productos\\telf-movil-redmi.jpeg', 'telf-movil'),
(6, 'tecnologia', 'Laptops', '400.000', '850.000', 'images\\productos\\laptop-hp.jpeg', 'laptop'),
(7, 'tecnologia', 'Tablets', '300.000', '550.000', 'images\\productos\\tablet-motorola.jpeg', 'tablet'),
(8, 'oficina', 'Muebles', '670.000', '1.280.000', 'images\\productos\\mueble-lennox.jpeg', 'mueble'),
(9, 'oficina', 'Escritorios', '160.000', '420.000', 'images\\productos\\escritorio-basic.jpeg', 'escritorio'),
(10, 'oficina', 'Pizarras', '70.000', '100.000', 'images\\productos\\pizarron-offiline.jpeg', 'pizarron'),
(11, 'escolares', 'Morrales', '25.000', '48.000', 'images\\productos\\morral-totto.jpeg', 'morral'),
(12, 'escolares', 'Cuadernos', '12.000', '18.000', 'images\\productos\\cuaderno-norma.jpeg', 'cuaderno'),
(13, 'escolares', 'Lápices', '2.500', '4.500', 'images\\productos\\lapiz-primavera.jpeg', 'lapiz'),
(14, 'escolares', 'Sacapuntas', '3.600', '5.600', 'images\\productos\\sacapunta-mor.jpg', 'sacapunta'),
(15, 'papeleria', 'Resmas de Papel', '15.000', '19.000', 'images\\productos\\papel-reprograf.jpeg', 'papel'),
(16, 'papeleria', 'Carpetas', '5.000', '8.000', 'images\\productos\\carpeta-megaoffice.jpeg', 'carpeta'),
(17, 'papeleria', 'Bloc De Notas', '4.200', '5.300', 'images\\productos\\bloc-starplast.jpeg', 'bloc-nota'),
(18, 'juguetes', 'Peluches', '40.000', '50.000', 'images\\productos\\peluche-squishmallows.jpeg', 'peluche'),
(19, 'juguetes', 'Juegos De Mesa', '27.000', '34.000', 'images\\productos\\juego-mesa-ajedrez-jiahang.jpeg', 'juego-mesa'),
(20, 'juguetes', 'Figuras De Acción', '14.000', '28.000', 'images\\productos\\figura-accion-carro-mattel.jpeg', 'figura-accion'),
(21, 'escolares', 'Borradores', '3000', '4000', 'images\\productos\\borrador-mayka.jpeg', 'borrador'),
(22, 'escolares', 'Colores', '10000', '15000', 'images\\productos\\colores-norma.jpeg', 'colores'),
(23, 'escolares', 'Diccionarios', '20000', '30000', 'images\\productos\\diccionario-larousse.jpeg', 'diccionario'),
(24, 'oficina', 'Lámparas', '40000', '60000', 'images\\productos\\lampara-generica.jpeg', 'lampara'),
(25, 'oficina', 'Archiveros', '45000', '65000', 'images\\productos\\archivador-force.jpeg', 'archivero'),
(28, 'oficina', 'Sillas', '30000', '40000', 'images\\productos\\silla-hon.jpeg', 'silla'),
(29, 'oficina', 'Portafolios', '56000', '78000', 'images\\productos\\portafolio-foska.jpg', 'portafolio'),
(30, 'papeleria', 'Cinta Adhesiva', '6000', '10000', 'images\\productos\\cinta-printa.jpeg', 'cinta'),
(31, 'papeleria', 'Corrector', '20000', '25000', 'images\\productos\\corrector-tippex-lapiz.jpeg', 'corrector'),
(32, 'papeleria', 'Engrapadoras', '15000', '18000', 'images\\productos\\grapadora-rapesco.jpeg', 'engrapadora');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_juguetes`
--

CREATE TABLE `productos_juguetes` (
  `id_juguetes` int(50) NOT NULL,
  `producto` varchar(100) NOT NULL,
  `espcf_prodct` varchar(50) NOT NULL,
  `precio` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `tamaño` varchar(50) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `visible` enum('Visible','Oculto') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `productos_juguetes`
--

INSERT INTO `productos_juguetes` (`id_juguetes`, `producto`, `espcf_prodct`, `precio`, `marca`, `color`, `tamaño`, `imagen`, `visible`) VALUES
(1, 'figura-accion', 'Figura de Acción Carro Jada', '12000', 'Jada', '', '', 'images\\productos\\figura-accion-carro-jada.jpeg', 'Visible'),
(2, 'figura-accion', 'Figura de Acción Hot Wheels Mattel', '30000', 'Mattel', '', '', 'images\\productos\\figura-accion-carro-mattel.jpeg', 'Visible'),
(3, 'figura-accion', 'Figura de Acción Transformer Hasbro', '15000', 'Hasbro', '', '', 'images\\productos\\figura-accion-transformer-hasbro.jpeg', 'Visible'),
(4, 'juego-mesa', 'Juego de Mesa Ajedrez Jiahang', '24000', 'Jiahang', '', '', 'images\\productos\\juego-mesa-ajedrez-jiahang.jpeg', 'Visible'),
(5, 'juego-mesa', 'Juego de Mesa Poker Corona', '20000', 'Corona', '', '', 'images\\productos\\juego-mesa-poker-corona.jpeg', 'Visible'),
(6, 'juego-mesa', 'Juego de Mesa UNO Mattel', '7000', 'Mattel', '', '', 'images\\productos\\juego-mesa-uno-mattel.jpeg', 'Visible'),
(7, 'peluche', 'Peluche Happy Everyday', '20000', 'Happy Everyday', '', '', 'images\\productos\\peluche-happyeveryday.jpeg', 'Visible'),
(8, 'peluche', 'Peluche Squishmallows', '15000', 'Squishmallows', '', '', 'images\\productos\\peluche-squishmallows.jpeg', 'Visible'),
(9, 'peluche', 'Peluche Winnie Color', '30000', 'Winnie Color', '', '', 'images\\productos\\peluche-winniecolor.jpeg', 'Visible'),
(10, 'figura-accion', 'Figura de Acción He-Man Mattel', '12000', 'Mattel', '', '', 'images\\productos\\figura-accion-ivan-mattel.jpg', 'Visible'),
(11, 'figura-accion', 'Figura de Acción Iron Man Hasbro', '30000', 'Hasbro', '', '', 'images\\productos\\figura-accion-trucoteca-hasbro.jpg', 'Visible'),
(12, 'figura-accion', 'Figura de Acción Funko POP!', '15000', 'Funko', '', '', 'images\\productos\\figura-accion-funko.jpg', 'Visible'),
(13, 'juego-mesa', 'Juego de Mesa Cartas Españolas Fournier', '24000', 'Fournier', '', '', 'images\\productos\\juego-mesa-spain-fournier.jpg', 'Visible'),
(14, 'juego-mesa', 'Juego de Mesa Monopoly Hasbro', '20000', 'Hasbro', '', '', 'images\\productos\\juego-mesa-monopoly-hasbro.jpg', 'Visible'),
(15, 'juego-mesa', 'Juego de Mesa Pictionary Mattel', '7000', 'Mattel', '', '', 'images\\productos\\juego-mesa-pictionary-mattel.jpg', 'Visible'),
(16, 'peluche', 'Peluche Ty', '20000', 'Ty', '', '', 'images\\productos\\peluche-ty.jpg', 'Visible'),
(17, 'peluche', 'Peluche Jellycat', '15000', 'Jellycat', '', '', 'images\\productos\\peluche-jellycat.jpg', 'Visible'),
(18, 'peluche', 'Peluche Aurora', '30000', 'Aurora', '', '', 'images\\productos\\peluche-aurora.jpg', 'Visible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_oficina`
--

CREATE TABLE `productos_oficina` (
  `id_oficina` int(50) NOT NULL,
  `producto` varchar(100) NOT NULL,
  `espcf_prodct` varchar(50) NOT NULL,
  `precio` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `tamaño` varchar(50) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `visible` enum('Visible','Oculto') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `productos_oficina`
--

INSERT INTO `productos_oficina` (`id_oficina`, `producto`, `espcf_prodct`, `precio`, `marca`, `color`, `tamaño`, `imagen`, `visible`) VALUES
(1, 'pizarron', 'Pizarrón Offiline', '40000', 'Offiline', '', '', 'images\\productos\\pizarron-offiline.jpeg', 'Visible'),
(2, 'pizarron', 'Pizarrón Pulsar', '45000', 'Pulsar', '', '', 'images\\productos\\pizarron-pulsar.jpeg', 'Visible'),
(3, 'pizarron', 'Pizarrón Vizpro', '32000', 'Vizpro', '', '', 'images\\productos\\pizarron-vizpro.jpeg', 'Visible'),
(4, 'escritorio', 'Escritorio Basic', '80000', 'Basic', '', '', 'images\\productos\\escritorio-basic.jpeg', 'Visible'),
(5, 'escritorio', 'Escritorio Sit', '75500', 'Sit', '', '', 'images\\productos\\escritorio-sit.jpeg', 'Visible'),
(6, 'escritorio', 'Escritorio Vasagle', '86000', 'Vasagle', '', '', 'images\\productos\\escritorio-vasagle.jpeg', 'Visible'),
(7, 'mueble', 'Mueble Lennox', '150000', 'Lennox', '', '', 'images\\productos\\mueble-lennox.jpeg', 'Visible'),
(8, 'mueble', 'Mueble MDD', '20000', 'MDD', '', '', 'images\\productos\\mueble-mdd.jpeg', 'Visible'),
(9, 'mueble', 'Mueble Melamine', '40000', 'Melamine', '', '', 'images\\productos\\mueble-melamine.jpeg', 'Visible'),
(10, 'lampara', 'Lámpara Baycheer', '10000', 'Baycheer', '', '', 'images\\productos\\lampara-baycheer.jpeg', 'Visible'),
(11, 'lampara', 'Lámpara Mubarek', '15000', 'Mubarek', '', '', 'images\\productos\\lampara-mubarek.jpeg', 'Visible'),
(12, 'lampara', 'Lámpara Genérica', '20000', 'Genérica', '', '', 'images\\productos\\lampara-generica.jpeg', 'Visible'),
(13, 'archivero', 'Archivero Force', '6000', 'Force', '', '', 'images\\productos\\archivador-force.jpeg', 'Visible'),
(14, 'archivero', 'Archivero TGRTY', '7000', 'TGRTY', '', '', 'images\\productos\\archivador-tgrty.jpeg', 'Visible'),
(15, 'archivero', 'Archivero Force', '8000', 'Force', '', '', 'images\\productos\\archivador-force-2.jpeg', 'Visible'),
(16, 'silla', 'Silla Hon', '10000', 'Hon', '', '', 'images\\productos\\silla-hon.jpeg', 'Visible'),
(17, 'silla', 'Silla JOB', '12000', 'JOB', '', '', 'images\\productos\\silla-job.jpeg', 'Visible'),
(18, 'silla', 'Silla Trendy', '15000', 'Trendy', '', '', 'images\\productos\\silla-trendy.jpeg', 'Visible'),
(19, 'portafolio', 'Portafolio Foska', '20000', 'Foska', '', '', 'images\\productos\\portafolio-foska.jpg', 'Visible'),
(20, 'portafolio', 'Portafolio OEM', '25000', 'OEM', '', '', 'images\\productos\\portafolio-oem.jpg', 'Visible'),
(21, 'portafolio', 'Portafolio Office Box', '15000', 'Office Box', '', '', 'images\\productos\\portafolio-officebox.jpg', 'Visible'),
(22, 'pizarron', 'Pizarrón BIC', '40000', 'BIC', '', '', 'images\\productos\\pizarron-bic.jpg', 'Visible'),
(23, 'pizarron', 'Pizarrón Maped', '45000', 'Maped', '', '', 'images\\productos\\pizarron-maped.jpg', 'Visible'),
(24, 'pizarron', 'Pizarrón Lumina', '32000', 'Lumina', '', '', 'images\\productos\\pizarron-lumina.jpg', 'Visible'),
(25, 'escritorio', 'Escritorio Ergonofis', '80000', 'Ergonofis', '', '', 'images\\productos\\escritorio-ergonofis.jpg', 'Visible'),
(26, 'escritorio', 'Escritorio Flexispot', '75500', 'Flexispot', '', '', 'images\\productos\\escritorio-flexispot.jpeg', 'Visible'),
(27, 'escritorio', 'Escritorio Top Living', '86000', 'Top Living', '', '', 'images\\productos\\escritorio-topliving.jpeg', 'Visible'),
(28, 'mueble', 'Mueble Herman Miller', '150000', 'Herman Miller', '', '', 'images\\productos\\mueble-hermanmiller.jpg', 'Visible'),
(29, 'mueble', 'Mueble Kinnarps', '20000', 'Kinnarps', '', '', 'images\\productos\\mueble-kinnarps.jpg', 'Visible'),
(30, 'mueble', 'Mueble Ofifran', '40000', 'Ofifran', '', '', 'images\\productos\\mueble-ofifran.jpg', 'Visible'),
(31, 'lampara', 'Lámpara Artemide', '10000', 'Artemide', '', '', 'images\\productos\\lampara-artemide.jpeg', 'Visible'),
(32, 'lampara', 'Lámpara FLOS', '15000', 'FLOS', '', '', 'images\\productos\\lampara-flos.jpeg', 'Visible'),
(33, 'lampara', 'Lámpara Tecnolite', '20000', 'Tecnolite', '', '', 'images\\productos\\lampara-tecnolite.jpeg', 'Visible'),
(34, 'archivero', 'Archivero Ofilook', '6000', 'Ofilook', '', '', 'images\\productos\\archivador-ofilook.jpg', 'Visible'),
(35, 'archivero', 'Archivero HON', '7000', 'HON', '', '', 'images\\productos\\archivador-hon.jpg', 'Visible'),
(36, 'archivero', 'Archivero GEVANCO', '8000', 'GEVANCO', '', '', 'images\\productos\\archivador-gevanco.jpg', 'Visible'),
(37, 'silla', 'Silla Steelcase', '10000', 'Steelcase', '', '', 'images\\productos\\silla-steelcase.jpg', 'Visible'),
(38, 'silla', 'Silla Herman Miller', '12000', 'Herman Miller', '', '', 'images\\productos\\silla-hermanmiller.jpeg', 'Visible'),
(39, 'silla', 'Silla Exofcer', '15000', 'Exofcer', '', '', 'images\\productos\\silla-exofcer.jpg', 'Visible'),
(40, 'portafolio', 'Portafolio Gucci', '20000', 'Gucci', '', '', 'images\\productos\\portafolio-gucci.jpg', 'Visible'),
(41, 'portafolio', 'Portafolio Samsonite', '25000', 'Samsonite', '', '', 'images\\productos\\portafolio-samsonite.jpg', 'Visible'),
(42, 'portafolio', 'Portafolio Oaxum', '15000', 'Oaxum', '', '', 'images\\productos\\portafolio-oaxum.jpg', 'Visible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_papeleria`
--

CREATE TABLE `productos_papeleria` (
  `id_papeleria` int(50) NOT NULL,
  `producto` varchar(100) NOT NULL,
  `espcf_prodct` varchar(50) NOT NULL,
  `precio` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `tamaño` varchar(50) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `visible` enum('Visible','Oculto') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `productos_papeleria`
--

INSERT INTO `productos_papeleria` (`id_papeleria`, `producto`, `espcf_prodct`, `precio`, `marca`, `color`, `tamaño`, `imagen`, `visible`) VALUES
(1, 'papel', 'Resma de papel HP', '30000', 'HP', '', '', 'images\\productos\\papel-hp.jpeg', 'Visible'),
(2, 'papel', 'Resma de papel Ledesma', '34000', 'Ledesma', '', '', 'images\\productos\\papel-ledesma.jpeg', 'Visible'),
(3, 'papel', 'Resma de papel Reprograf', '40000', 'Reprograf', '', '', 'images\\productos\\papel-reprograf.jpeg', 'Visible'),
(4, 'carpeta', 'Carpeta FW', '6000', 'FW', '', '', 'images\\productos\\carpeta-fw.jpeg', 'Visible'),
(5, 'carpeta', 'Carpeta Megaoffice', '7000', 'Megaoffice', '', '', 'images\\productos\\carpeta-megaoffice.jpeg', 'Visible'),
(6, 'carpeta', 'Carpeta PrintaCopy', '8000', 'PrintaCopy', '', '', 'images\\productos\\carpeta-printacopy.jpeg', 'Visible'),
(7, 'bloc-nota', 'Bloc de notas Articolor', '15000', 'Articolor', '', '', 'images\\productos\\bloc-articolor.jpeg', 'Visible'),
(8, 'bloc-nota', 'Bloc de notas Caribe', '10000', 'Caribe', '', '', 'images\\productos\\bloc-caribe.jpeg', 'Visible'),
(9, 'bloc-nota', 'Bloc de notas Starplast', '7000', 'Starplast', '', '', 'images\\productos\\bloc-starplast.jpeg', 'Visible'),
(10, 'cinta', 'Cinta adhesiva Nixa', '7000', 'Nixa', '', '', 'images\\productos\\cinta-nixa.jpeg', 'Visible'),
(11, 'cinta', 'Cinta adhesiva Printa', '6000', 'Printa', '', '', 'images\\productos\\cinta-printa.jpeg', 'Visible'),
(12, 'cinta', 'Cinta adhesiva Uline', '10000', 'Uline', '', '', 'images\\productos\\cinta-uline.jpeg', 'Visible'),
(13, 'corrector', 'Corrector Tipp-Ex Cinta', '4000', 'Tipp-Ex', '', '', 'images\\productos\\corrector-tippex-cinta.jpeg', 'Visible'),
(14, 'corrector', 'Corrector Tipp-Ex Lápiz', '5000', 'Tipp-Ex', '', '', 'images\\productos\\corrector-tippex-lapiz.jpeg', 'Visible'),
(15, 'corrector', 'Corrector Tipp-Ex Pincel', '7000', 'Tipp-Ex', '', '', 'images\\productos\\corrector-tippex-pincel.jpeg', 'Visible'),
(16, 'engrapadora', 'Engrapadora Petrus', '10000', 'Petrus', '', '', 'images\\productos\\grapadora-petrus.jpeg', 'Visible'),
(17, 'engrapadora', 'Engrapadora Rapesco', '8000', 'Rapesco', '', '', 'images\\productos\\grapadora-rapesco.jpeg', 'Visible'),
(18, 'engrapadora', 'Engrapadora Rapid', '7500', 'Rapid', '', '', 'images\\productos\\grapadora-rapid.jpeg', 'Visible'),
(22, 'papel', 'Resma de papel Report', '30000', 'Report', '', '', 'images\\productos\\papel-report.jpg', 'Visible'),
(23, 'papel', 'Resma de papel Alpes', '34000', 'Alpes', '', '', 'images\\productos\\papel-alpes.jpg', 'Visible'),
(24, 'papel', 'Resma de papel Autor', '40000', 'Autor', '', '', 'images\\productos\\papel-autor.jpg', 'Visible'),
(25, 'carpeta', 'Carpeta Grafoplás', '6000', 'Grafoplás', '', '', 'images\\productos\\carpeta-grafoplas.jpg', 'Visible'),
(26, 'carpeta', 'Carpeta Rapesco', '7000', 'Rapesco', '', '', 'images\\productos\\carpeta-rapesco.jpg', 'Visible'),
(27, 'carpeta', 'Carpeta Oxford', '8000', 'Oxford', '', '', 'images\\productos\\carpeta-oxford.jpg', 'Visible'),
(28, 'bloc-nota', 'Bloc de notas Moleskine', '15000', 'Moleskine', '', '', 'images\\productos\\bloc-moleskine.jpg', 'Visible'),
(29, 'bloc-nota', 'Bloc de notas Oxford', '10000', 'Oxford', '', '', 'images\\productos\\bloc-oxford.jpg', 'Visible'),
(30, 'bloc-nota', 'Bloc de notas Liderpapel', '7000', 'Liderpapel', '', '', 'images\\productos\\bloc-liderpapel.jpg', 'Visible'),
(31, 'cinta', 'Cinta adhesiva Tesa', '7000', 'Tesa', '', '', 'images\\productos\\cinta-tesa.jpg', 'Visible'),
(32, 'cinta', 'Cinta adhesiva Rapifix', '6000', 'Rapifix', '', '', 'images\\productos\\cinta-rapifix.jpg', 'Visible'),
(33, 'cinta', 'Cinta adhesiva Monta', '10000', 'Monta', '', '', 'images\\productos\\cinta-monta.jpg', 'Visible'),
(34, 'corrector', 'Corrector Paper Mate Lápiz', '4000', 'Paper Mate', '', '', 'images\\productos\\corrector-papermate.jpg', 'Visible'),
(35, 'corrector', 'Corrector Pentel Cinta', '5000', 'Pentel', '', '', 'images\\productos\\corrector-pentel.jpg', 'Visible'),
(36, 'corrector', 'Corrector BIC Pincel', '7000', 'BIC', '', '', 'images\\productos\\corrector-bic.jpg', 'Visible'),
(37, 'engrapadora', 'Engrapadora Maped', '10000', 'Maped', '', '', 'images\\productos\\grapadora-maped.jpg', 'Visible'),
(38, 'engrapadora', 'Engrapadora Kobol', '8000', 'Kobol', '', '', 'images\\productos\\grapadora-kobol.jpg', 'Visible'),
(39, 'engrapadora', 'Engrapadora Bostitch', '7500', 'Bostitch', '', '', 'images\\productos\\grapadora-bostitch.jpg', 'Visible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_tecnologia`
--

CREATE TABLE `productos_tecnologia` (
  `id_tecnologia` int(50) NOT NULL,
  `producto` varchar(100) NOT NULL,
  `espcf_prodct` varchar(50) NOT NULL,
  `precio` varchar(50) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `color` varchar(50) NOT NULL,
  `tamaño` varchar(50) NOT NULL,
  `imagen` varchar(500) NOT NULL,
  `visible` enum('Visible','Oculto') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `productos_tecnologia`
--

INSERT INTO `productos_tecnologia` (`id_tecnologia`, `producto`, `espcf_prodct`, `precio`, `marca`, `color`, `tamaño`, `imagen`, `visible`) VALUES
(1, 'monitor', 'Monitor Dell', '90000', 'Dell', '', '', 'images\\productos\\monitor-dell.jpeg', 'Visible'),
(2, 'monitor', 'Monitor Samsung', '100000', 'Samsung', '', '', 'images\\productos\\monitor-samsung.jpeg', 'Visible'),
(3, 'monitor', 'Monitor LG', '140000', 'LG', '', '', 'images\\productos\\monitor-lg.jpeg', 'Visible'),
(4, 'calculadora', 'Calculadora Casio', '50000', 'Casio', '', '', 'images\\productos\\calculadora-casio.jpeg', 'Visible'),
(5, 'calculadora', 'Calculadora HP', '60000', 'HP', '', '', 'images\\productos\\calculadora-hp.jpeg', 'Visible'),
(6, 'calculadora', 'Calculadora Genérica', '55000', 'Genérica', '', '', 'images\\productos\\calculadora-generica.jpeg', 'Visible'),
(7, 'walkie', 'Walkie-Talkie Motorola', '70000', 'Motorola', '', '', 'images\\productos\\walkie-motorola.jpeg', 'Visible'),
(8, 'walkie', 'Walkie-Talkie Baofeng', '80000', 'Baofeng', '', '', 'images\\productos\\walkie-baofeng.jpeg', 'Visible'),
(9, 'walkie', 'Walkie-Talkie Hyundai', '90000', 'Hyundai', '', '', 'images\\productos\\walkie-hyundai.jpg', 'Visible'),
(10, 'telf-fijo', 'Teléfono Fijo Doro Magna', '120000', 'Doro Magna', '', '', 'images\\productos\\telf-fijo-doro.jpeg', 'Visible'),
(11, 'telf-fijo', 'Teléfono Fijo Panasonic', '150000', 'Panasonic', '', '', 'images\\productos\\telf-fijo-panasonic.jpeg', 'Visible'),
(12, 'telf-fijo', 'Teléfono Fijo Sendtel', '130000', 'Sendtel', '', '', 'images\\productos\\telf-fijo-sendtel.jpeg', 'Visible'),
(13, 'telf-movil', 'Teléfono Móvil Motorola', '250000', 'Motorola', '', '', 'images\\productos\\telf-movil-motorola.jpeg', 'Visible'),
(14, 'telf-movil', 'Teléfono Móvil Redmi', '270000', 'Redmi', '', '', 'images\\productos\\telf-movil-redmi.jpeg', 'Visible'),
(15, 'telf-movil', 'Teléfono Móvil Samsung', '290000', 'Samsung', '', '', 'images\\productos\\telf-movil-samsung.jpeg', 'Visible'),
(16, 'laptop', 'Laptop Apple', '600000', 'Apple', '', '', 'images\\productos\\laptop-apple.jpeg', 'Visible'),
(17, 'laptop', 'Laptop HP', '700000', 'HP', '', '', 'images\\productos\\laptop-hp.jpeg', 'Visible'),
(18, 'laptop', 'Laptop Samsung', '800000', 'Samsung', '', '', 'images\\productos\\laptop-samsung.jpeg', 'Visible'),
(19, 'tablet', 'Tablet Motorola', '300000', 'Motorola', '', '', 'images\\productos\\tablet-motorola.jpeg', 'Visible'),
(20, 'tablet', 'Tablet Redmi', '350000', 'Redmi', '', '', 'images\\productos\\tablet-redmi.jpeg', 'Visible'),
(21, 'tablet', 'Tablet Samsung', '400000', 'Samsung', '', '', 'images\\productos\\tablet-samsung.jpeg', 'Visible'),
(22, 'monitor', 'Monitor Acer', '200000', 'Acer', '', '', 'images\\productos\\monitor-acer.jpeg', 'Visible'),
(23, 'monitor', 'Monitor HP', '290000', 'HP', '', '', 'images\\productos\\monitor-hp.jpeg', 'Visible'),
(24, 'monitor', 'Monitor Aroa', '250000', 'Aroa', '', '', 'images\\productos\\monitor-aroa.jpeg', 'Visible'),
(25, 'calculadora', 'Calculadora Texas Instruments', '45000', 'Texas Instruments', '', '', 'images\\productos\\calculadora-texasinstruments.jpeg', 'Visible'),
(26, 'calculadora', 'Calculadora Sharp', '55000', 'Sharp', '', '', 'images\\productos\\calculadora-sharp.jpeg', 'Visible'),
(27, 'calculadora', 'Calculadora Numworks', '60000', 'Numworks', '', '', 'images\\productos\\calculadora-numworks.jpeg', 'Visible'),
(28, 'walkie', 'Walkie-Talkie Kenwood', '90000', 'Kenwood', '', '', 'images\\productos\\walkie-kenwood.jpeg', 'Visible'),
(29, 'walkie', 'Walkie-Talkie Midland', '85000', 'Midland', '', '', 'images\\productos\\walkie-midland.jpeg', 'Visible'),
(30, 'walkie', 'Walkie-Talkie Hytera', '94000', 'Hytera', '', '', 'images\\productos\\walkie-hytera.jpeg', 'Visible'),
(31, 'telf-fijo', 'Teléfono Fijo VTech', '80000', 'VTech', '', '', 'images\\productos\\telf-fijo-vtech.jpg', 'Visible'),
(32, 'telf-fijo', 'Teléfono Fijo Vealink', '70000', 'Vealink', '', '', 'images\\productos\\telf-fijo-vealink.jpeg', 'Visible'),
(33, 'telf-fijo', 'Teléfono Fijo Fanvil', '85000', 'Fanvil', '', '', 'images\\productos\\telf-fijo-fanvil.jpeg', 'Visible'),
(34, 'telf-movil', 'Teléfono Móvil Apple', '300000', 'Apple', '', '', 'images\\productos\\telf-movil-apple.jpeg', 'Visible'),
(35, 'telf-movil', 'Teléfono Móvil Huawei', '150000', 'Huawei', '', '', 'images\\productos\\telf-movil-huawei.jpeg', 'Visible'),
(36, 'telf-movil', 'Teléfono Móvil ZTE', '120000', 'ZTE', '', '', 'images\\productos\\telf-movil-zte.jpeg', 'Visible'),
(37, 'laptop', 'Laptop Lenovo', '400000', 'Lenovo', '', '', 'images\\productos\\laptop-lenovo.jpeg', 'Visible'),
(38, 'laptop', 'Laptop Asus', '650000', 'Asus', '', '', 'images\\productos\\laptop-asus.jpeg', 'Visible'),
(39, 'laptop', 'Laptop Dell', '540000', 'Dell', '', '', 'images\\productos\\laptop-dell.jpeg', 'Visible'),
(40, 'tablet', 'Tablet Apple', '350000', 'Apple', '', '', 'images\\productos\\tablet-apple.jpeg', 'Visible'),
(41, 'tablet', 'Tablet Huawei', '210000', 'Huawei', '', '', 'images\\productos\\tablet-huawei.jpeg', 'Visible'),
(42, 'tablet', 'Tablet ZTE', '190000', 'ZTE', '', '', 'images\\productos\\tablet-zte.jpeg', 'Visible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `correo` varchar(500) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `correo`, `nombre_usuario`, `clave`, `rol`) VALUES
(1, '', 'admin', '12345', 'admin'),
(2, 'mamapinga@hotmail.com', 'putaputaperra', '6969culo', 'cliente');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `conversion`
--
ALTER TABLE `conversion`
  ADD PRIMARY KEY (`conver_de`,`conver_a`);

--
-- Indices de la tabla `productos_escolar`
--
ALTER TABLE `productos_escolar`
  ADD PRIMARY KEY (`id_escolar`);

--
-- Indices de la tabla `productos_general`
--
ALTER TABLE `productos_general`
  ADD PRIMARY KEY (`id_general`);

--
-- Indices de la tabla `productos_juguetes`
--
ALTER TABLE `productos_juguetes`
  ADD PRIMARY KEY (`id_juguetes`);

--
-- Indices de la tabla `productos_oficina`
--
ALTER TABLE `productos_oficina`
  ADD PRIMARY KEY (`id_oficina`);

--
-- Indices de la tabla `productos_papeleria`
--
ALTER TABLE `productos_papeleria`
  ADD PRIMARY KEY (`id_papeleria`);

--
-- Indices de la tabla `productos_tecnologia`
--
ALTER TABLE `productos_tecnologia`
  ADD PRIMARY KEY (`id_tecnologia`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `productos_escolar`
--
ALTER TABLE `productos_escolar`
  MODIFY `id_escolar` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `productos_general`
--
ALTER TABLE `productos_general`
  MODIFY `id_general` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `productos_juguetes`
--
ALTER TABLE `productos_juguetes`
  MODIFY `id_juguetes` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `productos_oficina`
--
ALTER TABLE `productos_oficina`
  MODIFY `id_oficina` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `productos_papeleria`
--
ALTER TABLE `productos_papeleria`
  MODIFY `id_papeleria` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de la tabla `productos_tecnologia`
--
ALTER TABLE `productos_tecnologia`
  MODIFY `id_tecnologia` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
