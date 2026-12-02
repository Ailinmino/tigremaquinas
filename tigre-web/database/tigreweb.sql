-- TIGRE WEB
-- DER V1.0
-- Revision SQL 1.2
-- Fecha de validacion: 02/12/2026
-- Motor: MariaDB 10.11
-- Estructura: 12 tablas, 53 atributos y 13 claves foraneas.
-- Ejecutar una sola vez sobre una base nueva.
-- Validaciones funcionales a cargo de la capa Negocio.
-- Sin datos iniciales ni credenciales.

CREATE DATABASE `tigre_web_local`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `tigre_web_local`;


-- USUARIO

CREATE TABLE `Usuario` (
  `IDusuario` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `NombreUsuario` VARCHAR(50) NOT NULL,
  `EmailUsuario` VARCHAR(100) NOT NULL UNIQUE,
  `PasswordHash` VARCHAR(255) NOT NULL,
  `Rol` TINYINT UNSIGNED NOT NULL,
  `Estado` BOOLEAN NOT NULL DEFAULT 1,
  `UltimoAcceso` DATETIME NULL
) ENGINE=InnoDB;


-- CATEGORIA

CREATE TABLE `Categoria` (
  `IDcategoria` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Categoria` VARCHAR(50) NOT NULL UNIQUE,
  `Estado` BOOLEAN NOT NULL DEFAULT 1
) ENGINE=InnoDB;


-- MAQUINA

CREATE TABLE `Maquina` (
  `IDmaquina` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Modelo` VARCHAR(30) NOT NULL UNIQUE,
  `IDcategoria` INT UNSIGNED NOT NULL,
  `Descripcion` TEXT NOT NULL,
  `Estado` TINYINT UNSIGNED NOT NULL DEFAULT 2,

  FOREIGN KEY (`IDcategoria`) REFERENCES `Categoria` (`IDcategoria`)
) ENGINE=InnoDB;


-- ACCESORIO

CREATE TABLE `Accesorio` (
  `IDaccesorio` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Accesorio` VARCHAR(100) NOT NULL,
  `Descripcion` TEXT NOT NULL,
  `Estado` TINYINT UNSIGNED NOT NULL DEFAULT 2
) ENGINE=InnoDB;


-- REPUESTO

CREATE TABLE `Repuesto` (
  `IDrepuesto` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Repuesto` VARCHAR(100) NOT NULL,
  `Descripcion` TEXT NOT NULL,
  `Estado` TINYINT UNSIGNED NOT NULL DEFAULT 2
) ENGINE=InnoDB;


-- MULTIMEDIA

CREATE TABLE `Multimedia` (
  `IDmultimedia` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `URL` VARCHAR(500) NOT NULL,
  `Tipo` TINYINT UNSIGNED NOT NULL,
  `Descripcion` VARCHAR(255) NULL,
  `Estado` BOOLEAN NOT NULL DEFAULT 1
) ENGINE=InnoDB;


-- AUDITORIA
-- Accion: 1 Alta, 2 Modificacion, 3 Baja.
-- Estado: 0 Pendiente, 1 Aprobado, 2 Rechazado.

CREATE TABLE `Auditoria` (
  `IDauditoria` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `IDusuario` INT UNSIGNED NOT NULL,
  `Entidad` VARCHAR(50) NOT NULL,
  `IDentidad` INT UNSIGNED NOT NULL,
  `Accion` TINYINT UNSIGNED NOT NULL,
  `Estado` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `Comentario` TEXT NULL,
  `Fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `IDadmin` INT UNSIGNED NULL,
  `Resolucion` DATETIME NULL,
  `DatosAnteriores` JSON NULL,
  `DatosNuevos` JSON NULL,

  FOREIGN KEY (`IDusuario`) REFERENCES `Usuario` (`IDusuario`),
  FOREIGN KEY (`IDadmin`) REFERENCES `Usuario` (`IDusuario`)
) ENGINE=InnoDB;


-- MAQUINA - ACCESORIO

CREATE TABLE `MaquinaAccesorio` (
  `IDmaquina` INT UNSIGNED NOT NULL,
  `IDaccesorio` INT UNSIGNED NOT NULL,

  PRIMARY KEY (`IDmaquina`, `IDaccesorio`),

  FOREIGN KEY (`IDmaquina`) REFERENCES `Maquina` (`IDmaquina`),
  FOREIGN KEY (`IDaccesorio`) REFERENCES `Accesorio` (`IDaccesorio`)
) ENGINE=InnoDB;


-- MAQUINA - REPUESTO

CREATE TABLE `MaquinaRepuesto` (
  `IDmaquina` INT UNSIGNED NOT NULL,
  `IDrepuesto` INT UNSIGNED NOT NULL,

  PRIMARY KEY (`IDmaquina`, `IDrepuesto`),

  FOREIGN KEY (`IDmaquina`) REFERENCES `Maquina` (`IDmaquina`),
  FOREIGN KEY (`IDrepuesto`) REFERENCES `Repuesto` (`IDrepuesto`)
) ENGINE=InnoDB;


-- MAQUINA - MULTIMEDIA

CREATE TABLE `MaquinaMultimedia` (
  `IDmaquina` INT UNSIGNED NOT NULL,
  `IDmultimedia` INT UNSIGNED NOT NULL,
  `Orden` INT UNSIGNED NOT NULL DEFAULT 1,

  PRIMARY KEY (`IDmaquina`, `IDmultimedia`),

  FOREIGN KEY (`IDmaquina`) REFERENCES `Maquina` (`IDmaquina`),
  FOREIGN KEY (`IDmultimedia`) REFERENCES `Multimedia` (`IDmultimedia`)
) ENGINE=InnoDB;


-- ACCESORIO - MULTIMEDIA

CREATE TABLE `AccesorioMultimedia` (
  `IDaccesorio` INT UNSIGNED NOT NULL,
  `IDmultimedia` INT UNSIGNED NOT NULL,
  `Orden` INT UNSIGNED NOT NULL DEFAULT 1,

  PRIMARY KEY (`IDaccesorio`, `IDmultimedia`),

  FOREIGN KEY (`IDaccesorio`) REFERENCES `Accesorio` (`IDaccesorio`),
  FOREIGN KEY (`IDmultimedia`) REFERENCES `Multimedia` (`IDmultimedia`)
) ENGINE=InnoDB;


-- REPUESTO - MULTIMEDIA

CREATE TABLE `RepuestoMultimedia` (
  `IDrepuesto` INT UNSIGNED NOT NULL,
  `IDmultimedia` INT UNSIGNED NOT NULL,
  `Orden` INT UNSIGNED NOT NULL DEFAULT 1,

  PRIMARY KEY (`IDrepuesto`, `IDmultimedia`),

  FOREIGN KEY (`IDrepuesto`) REFERENCES `Repuesto` (`IDrepuesto`),
  FOREIGN KEY (`IDmultimedia`) REFERENCES `Multimedia` (`IDmultimedia`)
) ENGINE=InnoDB;