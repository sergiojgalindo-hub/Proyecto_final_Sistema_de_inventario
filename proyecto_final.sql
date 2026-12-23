-- ============================================================
-- Proyecto Final - Vivero del Jardín Botánico
-- Base de datos: tienda
-- ============================================================

CREATE DATABASE IF NOT EXISTS tienda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE tienda;

-- ------------------------------------------------------------
-- 1. Tabla: productos (Vivero y Tienda de Regalos)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS productos;

CREATE TABLE productos (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Marca VARCHAR(50) NOT NULL,
    PrecioUnitario DECIMAL(18, 2) NOT NULL,
    Cantidad INT NOT NULL,
    PrecioVenta DECIMAL(18, 2) NOT NULL,
    FechaAlta DATE NOT NULL,
    CantidadGanancia DECIMAL(18, 2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO productos (Nombre, Marca, PrecioUnitario, Cantidad, PrecioVenta, FechaAlta, CantidadGanancia) VALUES
('Monstera Deliciosa', 'Vivero Botánico', 180.00, 15, 320.00, '2026-12-01', 140.00),
('Maceta de Barro Artesanal', 'Cerámica Verde', 95.00, 25, 175.00, '2026-12-05', 80.00),
('Terrario de Suculentas', 'Botánica Studio', 210.00, 10, 390.00, '2026-12-10', 180.00),
('Taza Ilustrada Jardín Botánico', 'Souvenirs JB', 75.00, 30, 150.00, '2026-12-12', 75.00),
('Sustrato Orgánico 5 kg', 'Tierra Viva', 65.00, 40, 120.00, '2026-12-15', 55.00);

-- ------------------------------------------------------------
-- 2. Tabla: clientes
-- ------------------------------------------------------------
DROP TABLE IF EXISTS clientes;

CREATE TABLE clientes (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    NombreCompleto VARCHAR(150) NOT NULL,
    Correo VARCHAR(120) NOT NULL,
    Telefono VARCHAR(25) NOT NULL,
    FechaAlta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO clientes (NombreCompleto, Correo, Telefono, Estado) VALUES
('Percy Jackson', 'percy.jackson@jardin.com', '6671112233', 'Activo'),
('Annabeth Chase', 'annabeth.chase@jardin.com', '6671112244', 'Activo'),
('Grover Underwood', 'grover.underwood@jardin.com', '6671112255', 'Activo'),
('Luke Castellan', 'luke.castellan@jardin.com', '6671112266', 'Inactivo'),
('Thalia Grace', 'thalia.grace@jardin.com', '6671112277', 'Activo'),
('Niccolò "Nico" di Angelo', 'nico.diangelo@jardin.com', '6671112288', 'Activo'),
('Bianca di Angelo', 'bianca.diangelo@jardin.com', '6671112299', 'Inactivo'),
('Clarisse La Rue', 'clarisse.larue@jardin.com', '6671112300', 'Activo'),
('Tyson', 'tyson@jardin.com', '6671112311', 'Activo');

-- ------------------------------------------------------------
-- 3. Tabla: usuarios (estructura actualizada con hash y roles)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    NombreCompleto VARCHAR(150) NOT NULL,
    Correo VARCHAR(120) NOT NULL UNIQUE,
    Password VARCHAR(255) NOT NULL,
    Rol ENUM('Administrador', 'Usuario') NOT NULL DEFAULT 'Usuario',
    FechaAlta DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    Estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Cuentas de prueba:
-- Administrador: admin@jardin.com / Admin123*
-- Usuario:       vendedor@jardin.com / Usuario123*
INSERT INTO usuarios (NombreCompleto, Correo, Password, Rol, Estado) VALUES
('Sergio Galindo Meléndrez', 'admin@jardin.com', '$2y$12$WGAeffPNBnw/TWfQQVjZzOwuXqmBlontn/k.8lcLUi.9ryUBHIeCC', 'Administrador', 'Activo'),
('Jocelyn Higuera Medina', 'vendedor@jardin.com', '$2y$12$fEg70yOyxlawSE2KBN08O.g5ZWfsPivhbbhYarJTNL1LDNrp221Ne', 'Usuario', 'Activo');