-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.46 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para autopartes_pro
CREATE DATABASE IF NOT EXISTS `autopartes_pro` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `autopartes_pro`;

-- Volcando estructura para tabla autopartes_pro.auditoria
CREATE TABLE IF NOT EXISTS `auditoria` (
  `id_auditoria` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int DEFAULT NULL,
  `accion` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_auditoria`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `auditoria_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.auditoria: ~0 rows (aproximadamente)
INSERT INTO `auditoria` (`id_auditoria`, `id_usuario`, `accion`, `descripcion`, `fecha`) VALUES
	(1, 1, 'VENTA', 'Venta #1. Autoparte: Balatas Brembo. Cantidad: 1. Total: 520', '2026-12-06 16:20:55'),
	(2, 1, 'CANCELACION', 'Se canceló la venta #1 y se devolvieron las existencias.', '2026-12-06 16:25:15'),
	(3, 1, 'COMPRA', 'Compra #1. Autoparte: Alternador Denso. Cantidad: 2. Total: 3600', '2026-12-06 16:31:35'),
	(4, 1, 'VENTA', 'Venta #2. Autoparte: Amortiguador Bosch. Cantidad: 1. Total: 1200', '2026-12-06 16:42:51'),
	(5, 1, 'COMPRA', 'Compra #2. Autoparte ID: 1. Cantidad: 1', '2026-12-06 18:42:17'),
	(6, 1, 'VENTA', 'Venta #3. Autoparte ID: 1. Cantidad: 1', '2026-12-06 18:44:04'),
	(7, 1, 'CANCELACION', 'Se canceló la venta #3 y se devolvieron las existencias.', '2026-12-06 18:45:44');

-- Volcando estructura para tabla autopartes_pro.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.categorias: ~0 rows (aproximadamente)
INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES
	(1, 'Motor', 'Partes y componentes del motor', 1),
	(2, 'Frenos', 'Sistemas de frenado', 1),
	(3, 'Suspension', 'Componentes de suspension', 1),
	(4, 'Electricidad', 'Partes electricas', 1),
	(5, 'Filtros', 'Filtros de aceite, aire y gasolina', 1);

-- Volcando estructura para tabla autopartes_pro.clientes
CREATE TABLE IF NOT EXISTS `clientes` (
  `id_cliente` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_cliente`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.clientes: ~0 rows (aproximadamente)
INSERT INTO `clientes` (`id_cliente`, `nombre`, `telefono`, `correo`, `direccion`, `fecha_registro`, `activo`) VALUES
	(1, 'Juan Perez', '4491112233', 'juan@email.com', 'Aguascalientes', '2026-12-06 07:21:31', 1),
	(2, 'Maria Lopez', '4492223344', 'maria@email.com', 'Aguascalientes', '2026-12-06 07:21:31', 1),
	(3, 'Carlos Hernández', '4499876543', 'carlos@gmail.com', 'Aguascalientes, México', '2026-12-06 15:45:08', 0);

-- Volcando estructura para tabla autopartes_pro.compras
CREATE TABLE IF NOT EXISTS `compras` (
  `id_compra` int NOT NULL AUTO_INCREMENT,
  `id_proveedor` int NOT NULL,
  `id_usuario` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `estado` enum('pendiente','recibida','cancelada') COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  PRIMARY KEY (`id_compra`),
  KEY `id_proveedor` (`id_proveedor`),
  KEY `id_usuario` (`id_usuario`),
  KEY `idx_compras_fecha` (`fecha`),
  CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`),
  CONSTRAINT `compras_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.compras: ~0 rows (aproximadamente)
INSERT INTO `compras` (`id_compra`, `id_proveedor`, `id_usuario`, `fecha`, `total`, `estado`) VALUES
	(1, 2, 1, '2026-12-06 10:31:35', 3600.00, 'recibida'),
	(2, 2, 1, '2026-12-06 12:42:17', 65.00, 'recibida');

-- Volcando estructura para tabla autopartes_pro.detalle_compras
CREATE TABLE IF NOT EXISTS `detalle_compras` (
  `id_detalle` int NOT NULL AUTO_INCREMENT,
  `id_compra` int NOT NULL,
  `id_pieza` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_compra` (`id_compra`),
  KEY `id_pieza` (`id_pieza`),
  CONSTRAINT `detalle_compras_ibfk_1` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`),
  CONSTRAINT `detalle_compras_ibfk_2` FOREIGN KEY (`id_pieza`) REFERENCES `piezas` (`id_pieza`),
  CONSTRAINT `detalle_compras_chk_1` CHECK ((`cantidad` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.detalle_compras: ~0 rows (aproximadamente)
INSERT INTO `detalle_compras` (`id_detalle`, `id_compra`, `id_pieza`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
	(1, 1, 4, 2, 1800.00, 3600.00),
	(2, 2, 1, 1, 65.00, 65.00);

-- Volcando estructura para tabla autopartes_pro.detalle_ventas
CREATE TABLE IF NOT EXISTS `detalle_ventas` (
  `id_detalle` int NOT NULL AUTO_INCREMENT,
  `id_venta` int NOT NULL,
  `id_pieza` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_venta` (`id_venta`),
  KEY `id_pieza` (`id_pieza`),
  CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`),
  CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_pieza`) REFERENCES `piezas` (`id_pieza`),
  CONSTRAINT `detalle_ventas_chk_1` CHECK ((`cantidad` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.detalle_ventas: ~0 rows (aproximadamente)
INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_pieza`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
	(1, 1, 2, 1, 520.00, 520.00),
	(2, 2, 3, 1, 1200.00, 1200.00),
	(3, 3, 1, 1, 95.00, 95.00);

-- Volcando estructura para tabla autopartes_pro.marcas
CREATE TABLE IF NOT EXISTS `marcas` (
  `id_marca` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_marca`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.marcas: ~0 rows (aproximadamente)
INSERT INTO `marcas` (`id_marca`, `nombre`, `activo`) VALUES
	(1, 'Bosch', 1),
	(2, 'Denso', 1),
	(3, 'Brembo', 1),
	(4, 'NGK', 1),
	(5, 'Mann Filter', 1);

-- Volcando estructura para tabla autopartes_pro.piezas
CREATE TABLE IF NOT EXISTS `piezas` (
  `id_pieza` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `id_marca` int NOT NULL,
  `codigo` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `precio_compra` decimal(10,2) NOT NULL DEFAULT '0.00',
  `precio_venta` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock` int NOT NULL DEFAULT '0',
  `stock_minimo` int NOT NULL DEFAULT '5',
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_pieza`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `id_categoria` (`id_categoria`),
  KEY `id_marca` (`id_marca`),
  KEY `idx_piezas_nombre` (`nombre`),
  KEY `idx_piezas_stock` (`stock`),
  CONSTRAINT `piezas_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  CONSTRAINT `piezas_ibfk_2` FOREIGN KEY (`id_marca`) REFERENCES `marcas` (`id_marca`),
  CONSTRAINT `piezas_chk_1` CHECK ((`precio_compra` >= 0)),
  CONSTRAINT `piezas_chk_2` CHECK ((`precio_venta` >= 0)),
  CONSTRAINT `piezas_chk_3` CHECK ((`stock` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.piezas: ~0 rows (aproximadamente)
INSERT INTO `piezas` (`id_pieza`, `id_categoria`, `id_marca`, `codigo`, `nombre`, `descripcion`, `precio_compra`, `precio_venta`, `stock`, `stock_minimo`, `activo`) VALUES
	(1, 1, 1, 'MOT001', 'Bujia Bosch', 'Bujia para motor de gasolina', 65.00, 95.00, 31, 5, 1),
	(2, 2, 3, 'FRE001', 'Balatas Brembo', 'Juego de balatas delanteras', 350.00, 520.00, 15, 4, 1),
	(3, 3, 1, 'SUS001', 'Amortiguador Bosch', 'Amortiguador delantero', 850.00, 1200.00, 7, 3, 1),
	(4, 4, 2, 'ELE001', 'Alternador Denso', 'Alternador automotriz', 1800.00, 2400.00, 7, 2, 1),
	(5, 5, 5, 'FIL001', 'Filtro de aceite Mann', 'Filtro de aceite para motor', 90.00, 140.00, 25, 5, 1),
	(6, 1, 1, 'MOT002', 'Bomba de agua', 'Bomba de agua para automóvil', 450.00, 700.00, 12, 3, 0);

-- Volcando estructura para tabla autopartes_pro.proveedores
CREATE TABLE IF NOT EXISTS `proveedores` (
  `id_proveedor` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correo` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_proveedor`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.proveedores: ~0 rows (aproximadamente)
INSERT INTO `proveedores` (`id_proveedor`, `nombre`, `telefono`, `correo`, `direccion`, `activo`) VALUES
	(1, 'Refacciones del Centro', '4491234567', 'ventas@refaccionescentro.com', 'Aguascalientes', 1),
	(2, 'Distribuidora Automotriz', '4499876543', 'contacto@distribuidora.com', 'Aguascalientes', 1),
	(3, 'ENCHULAMELO', '4497752945', 'ENCHULAMELO@GMAIL.COM', 'AGUASCALIENTES CENTRO', 0);

-- Volcando estructura para tabla autopartes_pro.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.roles: ~0 rows (aproximadamente)
INSERT INTO `roles` (`id_rol`, `nombre`, `descripcion`) VALUES
	(1, 'Administrador', 'Acceso completo al sistema'),
	(2, 'Vendedor', 'Registro y consulta de ventas'),
	(3, 'Almacenista', 'Control de inventario y compras');

-- Volcando estructura para tabla autopartes_pro.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `id_rol` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `usuario` (`usuario`),
  KEY `id_rol` (`id_rol`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.usuarios: ~0 rows (aproximadamente)
INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `usuario`, `password`, `activo`, `fecha_creacion`) VALUES
	(1, 1, 'Administrador General', 'admin', '$2y$10$HL6.7zc4EoaC3FCRGdfJYuXD/G8VfMCj1WBxAFGrYpVP6pC/djs4y', 1, '2026-12-06 07:21:31');

-- Volcando estructura para tabla autopartes_pro.ventas
CREATE TABLE IF NOT EXISTS `ventas` (
  `id_venta` int NOT NULL AUTO_INCREMENT,
  `id_cliente` int DEFAULT NULL,
  `id_usuario` int NOT NULL,
  `fecha` datetime DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `metodo_pago` enum('efectivo','tarjeta','transferencia') COLLATE utf8mb4_unicode_ci DEFAULT 'efectivo',
  `estado` enum('completada','cancelada') COLLATE utf8mb4_unicode_ci DEFAULT 'completada',
  PRIMARY KEY (`id_venta`),
  KEY `id_cliente` (`id_cliente`),
  KEY `id_usuario` (`id_usuario`),
  KEY `idx_ventas_fecha` (`fecha`),
  CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla autopartes_pro.ventas: ~0 rows (aproximadamente)
INSERT INTO `ventas` (`id_venta`, `id_cliente`, `id_usuario`, `fecha`, `total`, `metodo_pago`, `estado`) VALUES
	(1, NULL, 1, '2026-12-06 10:20:55', 520.00, 'efectivo', 'cancelada'),
	(2, 1, 1, '2026-12-06 10:42:51', 1200.00, 'efectivo', 'completada'),
	(3, 1, 1, '2026-12-06 12:44:04', 95.00, 'efectivo', 'cancelada');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
