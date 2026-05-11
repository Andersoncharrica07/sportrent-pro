-- Creación de la base de datos SportRent Pro
CREATE DATABASE IF NOT EXISTS `sportrent_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sportrent_db`;

-- Tabla de usuarios (Roles: admin, user)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar usuarios de prueba
INSERT IGNORE INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`) VALUES
(1, 'Admin Usuario', 'admin@sportrent.com', '12345', 'admin'),
(2, 'Juan Perez', 'juan@ejemplo.com', '12345', 'user');

-- Tabla de artículos (Inventario general con stock - Tarjetas)
CREATE TABLE IF NOT EXISTS `articulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `talla` varchar(20) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `imagen_url` varchar(255) DEFAULT 'default.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar artículos de prueba
INSERT IGNORE INTO `articulos` (`id`, `nombre`, `categoria`, `descripcion`, `precio`, `stock`, `talla`, `color`) VALUES
(1, 'Casco de Ciclismo Giro Fixture', 'Accesorios', 'Casco de ciclismo ligero con ventilación mejorada.', 45.99, 15, 'M/L', 'Negro/Rojo'),
(2, 'Guantes de Ciclismo Pro', 'Ropa', 'Guantes acolchados con gel para mayor comodidad.', 24.99, 30, 'L', 'Negro'),
(3, 'Botella de Agua Deportiva 750ml', 'Accesorios', 'Botella libre de BPA con tapa a prueba de fugas.', 12.99, 50, 'Única', 'Transparente');

-- Tabla de equipos (Inventario detallado con seriales)
CREATE TABLE IF NOT EXISTS `equipos` (
  `id_equipo` varchar(20) NOT NULL,
  `nombre_equipo` varchar(150) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `numero_serie` varchar(50) NOT NULL,
  `estado` enum('Disponible','Alquilado','Mantenimiento') NOT NULL DEFAULT 'Disponible',
  `ubicacion` varchar(100) NOT NULL,
  PRIMARY KEY (`id_equipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar equipos de prueba
INSERT IGNORE INTO `equipos` (`id_equipo`, `nombre_equipo`, `tipo`, `numero_serie`, `estado`, `ubicacion`) VALUES
('EQ001', 'Bicicleta de Montaña Trek X Caliber', 'Bicicleta', 'TRK-2024-001', 'Disponible', 'Almacén A - Estante 1'),
('EQ002', 'Tabla de Surf Quiksilver 7''2"', 'Surf', 'QSV-2024-045', 'Alquilado', 'Almacén B - Zona Surf'),
('EQ003', 'Esquís Rossignol Hero Elite', 'Esquí', 'RSL-2024-089', 'Disponible', 'Almacén C - Invierno'),
('EQ004', 'Kayak Pelican Argo 100X', 'Kayak', 'PLN-2024-023', 'Mantenimiento', 'Taller de Reparación');

-- Tabla de clientes
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar clientes de prueba
INSERT IGNORE INTO `clientes` (`id`, `nombre`, `telefono`, `email`) VALUES
(1, 'Juan Pérez', '555-0101', 'juan.perez@email.com'),
(2, 'Ana Martínez', '555-0102', 'ana.m@email.com');

-- Tabla de alquileres (Tickets)
CREATE TABLE IF NOT EXISTS `alquileres` (
  `id_alquiler` varchar(20) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `prioridad` enum('Alta','Media','Baja') NOT NULL DEFAULT 'Media',
  `estado` enum('En Curso','Completado','Pendiente','Cancelado') NOT NULL DEFAULT 'Pendiente',
  `fecha_creacion` date NOT NULL,
  PRIMARY KEY (`id_alquiler`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `alquileres_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar alquileres de prueba
INSERT IGNORE INTO `alquileres` (`id_alquiler`, `titulo`, `cliente_id`, `prioridad`, `estado`, `fecha_creacion`) VALUES
('ALQ001', 'Alquiler Fin de Semana - Mountain Bike', 1, 'Alta', 'En Curso', '2026-03-07'),
('ALQ002', 'Alquiler Tabla de Surf - Playa', 2, 'Media', 'Completado', '2026-03-04');
