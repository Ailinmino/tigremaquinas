-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 01, 2026 at 01:30 PM
-- Server version: 11.8.9-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u241368569_tigre_admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_usuarios`
--

CREATE TABLE `admin_usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('propietario','aprobador','editor','lector') NOT NULL DEFAULT 'editor',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acceso` datetime DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `archivos_multimedia`
--

CREATE TABLE `archivos_multimedia` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `maquina_id` bigint(20) UNSIGNED DEFAULT NULL,
  `distribuidor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tipo` enum('imagen','video','pdf','logo','otro') NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `orden_visual` int(11) NOT NULL DEFAULT 0,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auditoria`
--

CREATE TABLE `auditoria` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accion` varchar(120) NOT NULL,
  `entidad` varchar(70) NOT NULL,
  `entidad_id` bigint(20) UNSIGNED DEFAULT NULL,
  `detalle` longtext DEFAULT NULL,
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `distribuidores`
--

CREATE TABLE `distribuidores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(190) NOT NULL,
  `pais` varchar(100) NOT NULL,
  `zona` varchar(255) DEFAULT NULL,
  `direccion` varchar(350) DEFAULT NULL,
  `telefono` varchar(70) DEFAULT NULL,
  `whatsapp` varchar(70) DEFAULT NULL,
  `logo` varchar(500) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` enum('borrador','pendiente','aprobado','publicado','inactivo') NOT NULL DEFAULT 'borrador',
  `creado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `aprobado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `aprobado_en` datetime DEFAULT NULL,
  `publicado_en` datetime DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `maquinas`
--

CREATE TABLE `maquinas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(70) NOT NULL,
  `nombre` varchar(190) NOT NULL,
  `categoria` varchar(120) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `especificaciones` longtext DEFAULT NULL,
  `ficha_pdf` varchar(500) DEFAULT NULL,
  `estado` enum('borrador','pendiente','aprobado','publicado','inactivo') NOT NULL DEFAULT 'borrador',
  `creado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `aprobado_por` bigint(20) UNSIGNED DEFAULT NULL,
  `aprobado_en` datetime DEFAULT NULL,
  `publicado_en` datetime DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solicitudes_aprobacion`
--

CREATE TABLE `solicitudes_aprobacion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entidad` enum('maquina','distribuidor') NOT NULL,
  `entidad_id` bigint(20) UNSIGNED NOT NULL,
  `solicitante_id` bigint(20) UNSIGNED DEFAULT NULL,
  `revisor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado` enum('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  `comentario` text DEFAULT NULL,
  `solicitada_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `resuelta_en` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_usuarios`
--
ALTER TABLE `admin_usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_admin_email` (`email`);

--
-- Indexes for table `archivos_multimedia`
--
ALTER TABLE `archivos_multimedia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_archivos_maquina` (`maquina_id`),
  ADD KEY `idx_archivos_distribuidor` (`distribuidor_id`);

--
-- Indexes for table `auditoria`
--
ALTER TABLE `auditoria`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_auditoria_fecha` (`fecha`),
  ADD KEY `idx_auditoria_entidad` (`entidad`,`entidad_id`),
  ADD KEY `fk_auditoria_usuario` (`usuario_id`);

--
-- Indexes for table `distribuidores`
--
ALTER TABLE `distribuidores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_distribuidores_pais` (`pais`),
  ADD KEY `idx_distribuidores_estado` (`estado`),
  ADD KEY `fk_distribuidor_creador` (`creado_por`),
  ADD KEY `fk_distribuidor_aprobador` (`aprobado_por`);

--
-- Indexes for table `maquinas`
--
ALTER TABLE `maquinas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_maquinas_codigo` (`codigo`),
  ADD KEY `idx_maquinas_estado` (`estado`),
  ADD KEY `fk_maquina_creador` (`creado_por`),
  ADD KEY `fk_maquina_aprobador` (`aprobado_por`);

--
-- Indexes for table `solicitudes_aprobacion`
--
ALTER TABLE `solicitudes_aprobacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_solicitudes_entidad` (`entidad`,`entidad_id`),
  ADD KEY `idx_solicitudes_estado` (`estado`),
  ADD KEY `fk_solicitud_solicitante` (`solicitante_id`),
  ADD KEY `fk_solicitud_revisor` (`revisor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_usuarios`
--
ALTER TABLE `admin_usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `archivos_multimedia`
--
ALTER TABLE `archivos_multimedia`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auditoria`
--
ALTER TABLE `auditoria`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `distribuidores`
--
ALTER TABLE `distribuidores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `maquinas`
--
ALTER TABLE `maquinas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `solicitudes_aprobacion`
--
ALTER TABLE `solicitudes_aprobacion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `archivos_multimedia`
--
ALTER TABLE `archivos_multimedia`
  ADD CONSTRAINT `fk_archivo_distribuidor` FOREIGN KEY (`distribuidor_id`) REFERENCES `distribuidores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_archivo_maquina` FOREIGN KEY (`maquina_id`) REFERENCES `maquinas` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `auditoria`
--
ALTER TABLE `auditoria`
  ADD CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `distribuidores`
--
ALTER TABLE `distribuidores`
  ADD CONSTRAINT `fk_distribuidor_aprobador` FOREIGN KEY (`aprobado_por`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_distribuidor_creador` FOREIGN KEY (`creado_por`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `maquinas`
--
ALTER TABLE `maquinas`
  ADD CONSTRAINT `fk_maquina_aprobador` FOREIGN KEY (`aprobado_por`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_maquina_creador` FOREIGN KEY (`creado_por`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `solicitudes_aprobacion`
--
ALTER TABLE `solicitudes_aprobacion`
  ADD CONSTRAINT `fk_solicitud_revisor` FOREIGN KEY (`revisor_id`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_solicitud_solicitante` FOREIGN KEY (`solicitante_id`) REFERENCES `admin_usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
