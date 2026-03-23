-- Migración: Fase 1 y 2 - Horarios y Justificaciones

-- 1. Tabla de Horarios (Turnos de trabajo)
CREATE TABLE IF NOT EXISTS `horarios` (
    `id` bigint(20) NOT NULL AUTO_INCREMENT,
    `empresa_id` bigint(20) NOT NULL,
    `nombre` varchar(255) NOT NULL,
    `hora_entrada` time NOT NULL,
    `hora_salida` time NOT NULL,
    `tolerancia_minutos` int(11) DEFAULT 0,
    `activo` tinyint(1) DEFAULT 1,
    `created` datetime DEFAULT CURRENT_TIMESTAMP,
    `modified` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_empresa_horario` (`empresa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de asignación de horarios por usuario y día
CREATE TABLE IF NOT EXISTS `usuario_horarios` (
    `id` bigint(20) NOT NULL AUTO_INCREMENT,
    `usuario_id` bigint(20) UNSIGNED NOT NULL,
    `horario_id` bigint(20) NOT NULL,
    `dia_semana` tinyint(1) NOT NULL COMMENT '1:Lunes, 7:Domingo',
    `activo` tinyint(1) DEFAULT 1,
    `created` datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_usuario_horario` (`usuario_id`),
    KEY `idx_horario_ref` (`horario_id`),
    CONSTRAINT `fk_user_horario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Modificaciones a la tabla de asistencias para control de puntualidad
ALTER TABLE `asistencias` 
ADD COLUMN `tardanza_minutos` int(11) DEFAULT 0 AFTER `hora`,
ADD COLUMN `metodo` varchar(16) DEFAULT 'FOTO' AFTER `foto_url`,
ADD COLUMN `observaciones` text DEFAULT NULL AFTER `dni_verificado`;

-- 4. Tabla de Justificaciones (Fase 2)
CREATE TABLE IF NOT EXISTS `justificaciones` (
    `id` bigint(20) NOT NULL AUTO_INCREMENT,
    `usuario_id` bigint(20) UNSIGNED NOT NULL,
    `fecha` date NOT NULL,
    `tipo` varchar(50) NOT NULL COMMENT 'PERMISO, DESCANSO_MEDICO, VACACIONES',
    `motivo` text NOT NULL,
    `adjunto_url` varchar(255) DEFAULT NULL,
    `estado` varchar(16) DEFAULT 'PENDIENTE' COMMENT 'PENDIENTE, APROBADO, RECHAZADO',
    `aprobado_por` bigint(20) UNSIGNED DEFAULT NULL,
    `created` datetime DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_usuario_just` (`usuario_id`),
    CONSTRAINT `fk_user_just` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
