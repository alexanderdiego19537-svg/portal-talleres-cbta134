-- ======================================================================
-- BASE DE DATOS PARA HEIDISQL - PORTAL DE TALLERES CULTURALES CBTA #134
-- EJE TEMÁTICO: LA VIDA Y LA MUERTE EN LA TRADICIÓN MEXICANA
-- ======================================================================

CREATE DATABASE IF NOT EXISTS `portal_talleres` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `portal_talleres`;

-- 1. Tabla de Talleres Culturales (Cursos)
CREATE TABLE IF NOT EXISTS `cursos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `codigo` varchar(255) NOT NULL UNIQUE,
  `categoria` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `docente` varchar(255) NOT NULL,
  `cupo` int(11) NOT NULL DEFAULT 25,
  `creditos` int(11) NOT NULL DEFAULT 4,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de Estudiantes
CREATE TABLE IF NOT EXISTS `estudiantes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) NOT NULL,
  `apellido` varchar(255) NOT NULL,
  `matricula` varchar(255) NOT NULL UNIQUE,
  `email` varchar(255) NOT NULL,
  `telefono` varchar(255) DEFAULT NULL,
  `curso_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `estudiantes_curso_id_foreign` (`curso_id`),
  CONSTRAINT `fk_estudiantes_taller` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabla de Sesiones de Laravel (Garantiza compatibilidad total)
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Carga de Talleres Culturales de Día de Muertos (Datos de prueba)
INSERT INTO `cursos` (`id`, `nombre`, `codigo`, `categoria`, `descripcion`, `docente`, `cupo`, `creditos`, `created_at`, `updated_at`) VALUES
(1, 'Taller de Cartonería Tradicional y Calacas Bailarinas', 'CART-101', 'Arte y Tradición', 'Aprende las técnicas tradicionales de moldeado con engrudo, papel periódico y pintura acrílica para dar vida a calacas festivas.', 'Mtro. Rogelio Flores', 25, 4, NOW(), NOW()),
(2, 'Creación Poética y Calaveritas Literarias Mexicanas', 'LIT-204', 'Literatura y Memoria', 'Métrica, rima festiva e ironía mexicana para componer versos tradicionales dedicados a personajes de la comunidad.', 'Lic. Araceli Cuahutle', 30, 3, NOW(), NOW()),
(3, 'Elaboración de Dulces de Alfeñique y Pan de Muerto Artesanal', 'GAST-302', 'Gastronomía Ritual', 'Preparación de figuras de azúcar glas, calaveritas de chocolate y amasado tradicional con azahar para la ofrenda.', 'Chef Marilú Tlaxcala', 20, 5, NOW(), NOW()),
(4, 'Cosmovisión del Mictlán y Niveles del Altar Prehispánico', 'HIST-105', 'Historia y Cosmovisión', 'Estudio antropológico del viaje de las almas a través de los nueve planos del Mictlán y significado ritual de cada elemento.', 'Dr. Fernando Xochitiotzin', 35, 4, NOW(), NOW()),
(5, 'Grabado en Linóleo y Estampado al Estilo Posada', 'ARTE-203', 'Arte y Tradición', 'Técnica de grabado e impresión manual inspirada en el legado gráfico de José Guadalupe Posada y la Catrina.', 'Lic. Xóchitl Morales', 20, 4, NOW(), NOW()),
(6, 'Danza Folklórica y Sonidos Rituales del Día de Muertos', 'DANZ-106', 'Danza y Música', 'Montaje coreográfico de danzas tradicionales mexicanas con percusiones y sones jarochos y huastecos.', 'Prof. Raúl Méndez', 25, 3, NOW(), NOW())
ON DUPLICATE KEY UPDATE `nombre`=`nombre`;
