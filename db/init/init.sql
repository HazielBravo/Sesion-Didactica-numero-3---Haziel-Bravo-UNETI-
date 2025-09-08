-- -------------------------------------------------
-- Base de datos: ven_economia
-- -------------------------------------------------

CREATE DATABASE IF NOT EXISTS ven_economia;
USE ven_economia;

-- -------------------------------------------------
-- Tabla: usuarios
-- -------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('admin','usuario') DEFAULT 'usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------
-- Tabla: noticias
-- -------------------------------------------------
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT NOT NULL,
    autor VARCHAR(100),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------
-- Tabla: indicadores
-- -------------------------------------------------
CREATE TABLE IF NOT EXISTS indicadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    fuente VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -------------------------------------------------
-- Opcional: algunos datos de ejemplo
-- -------------------------------------------------
INSERT INTO usuarios (nombre, correo, contrasena, rol) VALUES
('Admin', 'admin@correo.com', 'rootpassword', 'admin');

INSERT INTO noticias (titulo, contenido, autor) VALUES
('Noticia de prueba', 'Contenido de prueba', 'Admin');

INSERT INTO indicadores (nombre, valor, fuente) VALUES
('Indicador de prueba', 123.45, 'Fuente de prueba');
