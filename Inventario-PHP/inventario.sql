-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2021 at 08:04 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 8.0.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tienda_unid`
--

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(100) NOT NULL,
  `color` varchar(20) NOT NULL,
  `precio` float NOT NULL,
  `cantidad` int(11) NOT NULL,
  `cantidad_min` int(11) NOT NULL,
  `categorias` varchar(50) NOT NULL,
  `imagen` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------
-- ---------------
--

-- Table registro

CREATE TABLE `registro_suma` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `fecha` varchar(11) NOT NULL,
  `idproducto` int(11) NOT NULL,
  `producto` varchar(80) DEFAULT NULL,
  `nuevacantidad` int(11) NOT NULL,
  `proveedor` varchar(15) DEFAULT NULL,
  `destino` varchar(25) NOT NULL,
  `area` varchar(25) NOT NULL,
  `factura` int(11) NOT NULL,
  `precio` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `registro_resta` (
  `id` int(11) AUTO_INCREMENT NOT NULL PRIMARY KEY,
  `fecha` timestamp NULL DEFAULT current_timestamp() COMMENT 'CURRENT_TIMESTAMP',
  `producto` varchar(50) DEFAULT NULL,
  `nuevacantidad` int(11) NOT NULL  
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `stats_destino` (
  `fecha` varchar (11) NOT NULL,
  `destino` varchar (11) NOT NULL,
  `acumulado` varchar (11) NOT NULL
  
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `stats_area` (
  `fecha` varchar (11) NOT NULL,
  `area` varchar (11) NOT NULL,
  `acumulado`varchar (11) NOT NULL
  
) ENGINE=InnoDB DEFAULT CHARSET=utf8;


-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `correo` varchar(50) DEFAULT NULL,
  `password` varchar(16) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL COMMENT '\r\n',
  `registro` timestamp NULL DEFAULT current_timestamp() COMMENT 'CURRENT_TIMESTAMP'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;




--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nombre`, `correo`, `password`, `telefono`, `registro`) VALUES
(1, 'soporte tecnico', 'soporte@braintecspa.cl', '1442', '933871722', '2021-06-13 17:08:46');







