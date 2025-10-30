-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS asdillantas;
USE asdillantas;

-- Crear la tabla usuarios
CREATE TABLE usuarios (
    cedula VARCHAR(10) PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    direccion VARCHAR(100),
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(100)
);

-- Crear la tabla carros
CREATE TABLE carros (
    placa VARCHAR(10) PRIMARY KEY,
    marca VARCHAR(50) NOT NULL,
    serie VARCHAR(50),
    cilindraje VARCHAR(20),
    modelo YEAR,
    kilometraje INT NOT NULL,
    cedula_usuario VARCHAR(10),
    FOREIGN KEY (cedula_usuario) REFERENCES usuarios(cedula)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);