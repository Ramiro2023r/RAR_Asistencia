CREATE TABLE IF NOT EXISTS `empresas` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad_trabajadores` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT 'ACTIVO',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Usuarios (Si no existe)
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) DEFAULT '0',
  `usuario` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `clave` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `dni` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `permisos` text COLLATE utf8mb4_unicode_ci,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `rol` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'TRABAJADOR',
  `celular` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `whatsapp` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `correo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `created` datetime DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_empresa_id` (`empresa_id`),
  KEY `idx_dni` (`dni`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Ubicaciones Permitidas (Geofencing)
CREATE TABLE IF NOT EXISTS `ubicaciones` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `empresa_id` bigint(20) NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitud` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitud` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `radio_metros` int(11) NOT NULL DEFAULT '100',
  `activo` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `empresa_id` (`empresa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de Asistencias
CREATE TABLE IF NOT EXISTS `asistencias` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `usuario_id` bigint(20) UNSIGNED NOT NULL,
  `empresa_id` bigint(20) NOT NULL,
  `tipo` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ENTRADA, SALIDA',
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `latitud` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longitud` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dni_verificado` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `empresa_id` (`empresa_id`),
  KEY `fecha` (`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- En caso la tabla usuarios ya existiera, nos aseguramos de que tenga las columnas necesarias
ALTER TABLE `usuarios` ADD COLUMN IF NOT EXISTS `empresa_id` bigint(20) DEFAULT '0' AFTER `id`;
ALTER TABLE `usuarios` ADD COLUMN IF NOT EXISTS `dni` varchar(16) DEFAULT '' AFTER `nombre`;
ALTER TABLE `usuarios` MODIFY COLUMN `rol` varchar(20) DEFAULT 'TRABAJADOR';
ALTER TABLE `usuarios` ADD INDEX IF NOT EXISTS `idx_empresa_id` (`empresa_id`);
ALTER TABLE `usuarios` ADD INDEX IF NOT EXISTS `idx_dni` (`dni`);

-- Tabla de Configuraciones
CREATE TABLE IF NOT EXISTS `configuraciones` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `varname` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `varvalue` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_varname` (`varname`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
