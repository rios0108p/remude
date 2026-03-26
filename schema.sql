-- Database Schema for Sistema de Registro de Entrenadores Municipal
CREATE DATABASE IF NOT EXISTS municipal_sports_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE municipal_sports_db;

-- Users table for Authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'entrenador') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Catalog: Disciplinas
CREATE TABLE IF NOT EXISTS disciplinas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

-- Catalog: Categorias
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    disciplina_id INT,
    FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id) ON DELETE SET NULL
);

-- Catalog: Periodos Deportivos
CREATE TABLE IF NOT EXISTS periodos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE, -- e.g. "Temporada 2025-2026"
    activo TINYINT(1) DEFAULT 1
);

-- Entrenadores Profile
CREATE TABLE IF NOT EXISTS entrenadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    curp VARCHAR(18) NOT NULL UNIQUE,
    rfc VARCHAR(13),
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    genero ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    sexo VARCHAR(20), -- Adicional
    fecha_nacimiento DATE NOT NULL,
    lugar_nacimiento VARCHAR(100),
    estado_civil VARCHAR(50),
    telefono VARCHAR(20),
    celular VARCHAR(20),
    email VARCHAR(100), -- duplicado del usuario para conveniencia
    municipio_origen VARCHAR(100),
    municipio_residencia VARCHAR(100),
    localidad_residencia VARCHAR(100),
    codigo_postal VARCHAR(10),
    colonia VARCHAR(100),
    calle VARCHAR(100),
    numero VARCHAR(20),
    manzana VARCHAR(20),
    lote VARCHAR(20),
    cruzamientos VARCHAR(150),
    periodo_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (periodo_id) REFERENCES periodos(id) ON DELETE SET NULL
);

-- Deportistas (Athletes)
CREATE TABLE IF NOT EXISTS deportistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entrenador_id INT NOT NULL,
    curp VARCHAR(18) NOT NULL UNIQUE,
    rfc VARCHAR(13),
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    genero ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    sexo VARCHAR(20),
    fecha_nacimiento DATE NOT NULL,
    lugar_nacimiento VARCHAR(100),
    municipio_origen VARCHAR(100),
    municipio_residencia VARCHAR(100),
    localidad_residencia VARCHAR(100),
    codigo_postal VARCHAR(10),
    colonia VARCHAR(100),
    calle VARCHAR(100),
    numero VARCHAR(20),
    manzana VARCHAR(20),
    lote VARCHAR(20),
    cruzamientos VARCHAR(150),
    telefono VARCHAR(20),
    celular VARCHAR(20),
    email VARCHAR(100),
    disciplina_id INT,
    categoria_id INT,
    periodo_id INT,
    rol VARCHAR(50) DEFAULT 'Jugador', -- Jugador / Auxiliar
    organismo VARCHAR(100) DEFAULT 'Municipio de Bacalar',
    grupo_vulnerable VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entrenador_id) REFERENCES entrenadores(id) ON DELETE CASCADE,
    FOREIGN KEY (disciplina_id) REFERENCES disciplinas(id) ON DELETE SET NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (periodo_id) REFERENCES periodos(id) ON DELETE SET NULL
);

-- Documents Management
CREATE TABLE IF NOT EXISTS documentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entidad_tipo ENUM('entrenador', 'deportista') NOT NULL,
    entidad_id INT NOT NULL,
    tipo_documento VARCHAR(50) NOT NULL, -- 'acta', 'curp', 'ine', 'medico', etc.
    nombre_archivo VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(255) NOT NULL,
    subido_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users (password: admin123)
INSERT INTO users (email, password, role) VALUES 
('admin@bacalar.gob.mx', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- Seed Disciplines
INSERT INTO disciplinas (nombre) VALUES 
('Futbol'), ('Basquetbol'), ('Voleibol'), ('Beisbol'), ('Atletismo'), ('Boxeo')
ON DUPLICATE KEY UPDATE id=id;
