-- SQL para crear la base de datos y tablas
CREATE DATABASE IF NOT EXISTS tienda_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_db;

-- tabla usuarios (cedula PK)
CREATE TABLE IF NOT EXISTS usuarios (
  cedula VARCHAR(30) NOT NULL PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  area VARCHAR(100),
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- clientes
CREATE TABLE IF NOT EXISTS clientes (
  cedula VARCHAR(30) NOT NULL PRIMARY KEY,
  nombre_completo VARCHAR(200) NOT NULL,
  talla VARCHAR(20),
  direccion VARCHAR(255),
  celular VARCHAR(50),
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- proveedores
CREATE TABLE IF NOT EXISTS proveedores (
  cedula VARCHAR(30) NOT NULL PRIMARY KEY,
  nombre_proveedor VARCHAR(200) NOT NULL,
  celular VARCHAR(50),
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- productos / stock
CREATE TABLE IF NOT EXISTS productos (
  id_producto INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre_producto VARCHAR(200) NOT NULL,
  tipo ENUM('alquiler','confeccion','venta') DEFAULT 'venta',
  fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ventas
CREATE TABLE IF NOT EXISTS ventas (
  id_venta INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  cedula_cliente VARCHAR(30),
  nombre_cliente VARCHAR(200),
  celular VARCHAR(50),
  compra TEXT,
  valor DECIMAL(12,2),
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cedula_cliente) REFERENCES clientes(cedula) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
