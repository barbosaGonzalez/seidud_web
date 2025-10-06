-- phpMyAdmin SQL Dump
-- version 4.0.4.1
-- http://www.phpmyadmin.net
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-07-2014 a las 02:34:54
-- Versión del servidor: 5.5.32
-- Versión de PHP: 5.4.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de datos: `ssa`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `previa`
--

CREATE TABLE IF NOT EXISTS `previa` (
  `Id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `Localidad` tinytext NOT NULL,
  `Municipio` char(16) NOT NULL,
  `Estado` char(6) NOT NULL,
  `Jurisdiccion` int(1) NOT NULL,
  `Fecha` char(10) NOT NULL,
  `Morbilidad` tinyint(1) NOT NULL,
  `Croquis` tinyint(1) NOT NULL,
  `Densidad` tinyint(1) NOT NULL,
  `Infraestructura` tinyint(1) NOT NULL,
  `Tipo_fenomeno` tinytext NOT NULL,
  `Caracteristicas_fenomeno` varchar(300) NOT NULL,
  `mortalidad1` tinyint(1) NOT NULL,
  `mortalidad1_cuantos` char(9) NOT NULL,
  `mortalidad1_comentarios` tinytext NOT NULL,
  `morbilidadEnSalud` tinyint(1) NOT NULL,
  `morbilidad_cuantos` char(9) NOT NULL,
  `morbilidad_comentarios` tinytext NOT NULL,
  `Tipo_infraestructura` char(13) NOT NULL,
  `Sin_Daños` tinyint(4) NOT NULL,
  `Funciona` tinyint(4) NOT NULL,
  `Destruida` tinyint(4) NOT NULL,
  `A_medica_daños` tinyint(1) NOT NULL,
  `A_medica_lesiones` int(10) NOT NULL,
  `A_medica_defunciones` int(10) NOT NULL,
  `A_enfermeria_daños` tinyint(1) NOT NULL,
  `A_enfermeria_lesiones` int(10) NOT NULL,
  `A_enfermeria_defunciones` int(10) NOT NULL,
  `A_personal_daños` tinyint(1) NOT NULL,
  `A_personal_lesiones` int(10) NOT NULL,
  `A_personal_defunciones` int(10) NOT NULL,
  `agua` varchar(12) NOT NULL,
  `alcantarilla` varchar(12) NOT NULL,
  `energia` varchar(12) NOT NULL,
  `comunicacion` varchar(12) NOT NULL,
  `Higiene_vivienda` tinyint(1) NOT NULL,
  `viviendas_afectadas` char(7) NOT NULL,
  `recomendaciones` varchar(100) NOT NULL,
  `evaluador` tinytext NOT NULL,
  `autoridad` tinytext NOT NULL,
  `ueyd` varchar(10) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
