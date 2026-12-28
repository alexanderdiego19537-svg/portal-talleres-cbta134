-- ======================================================================
-- SCRIPT SQL PARA HEIDISQL / MYSQL - PORTAL DE ESTUDIANTES CBTA #134
-- ======================================================================

-- 1. Tabla de Cursos
CREATE TABLE IF NOT EXISTS `cursos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `categoria` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `docente` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cupo` int(11) NOT NULL DEFAULT 30,
  `creditos` int(11) NOT NULL DEFAULT 4,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de Estudiantes
CREATE TABLE IF NOT EXISTS `estudiantes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `matricula` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `curso_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `estudiantes_curso_id_foreign` (`curso_id`),
  CONSTRAINT `estudiantes_curso_id_foreign` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Cursos Iniciales de Prueba (Seeders)
INSERT INTO `cursos` (`id`, `nombre`, `codigo`, `categoria`, `descripcion`, `docente`, `cupo`, `creditos`, `created_at`, `updated_at`) VALUES
(1, 'Desarrollo Web Fullstack con Laravel y PHP', 'PROG-201', 'Programación', 'Aprende arquitectura MVC, Eloquent ORM, Blade, autenticación y despliegue de aplicaciones web de alto rendimiento.', 'Mtro. Alfonso Hernández', 30, 5, NOW(), NOW()),
(2, 'Diseño Gráfico Digital y Simbología de Catrinas', 'ART-104', 'Diseño y Arte', 'Explora técnicas visuales, paletas cromáticas tradicionales de cempasúchil y modelado digital de elementos culturales mexicanos.', 'Lic. Xóchitl Morales', 25, 4, NOW(), NOW()),
(3, 'Administración y Modelado de Bases de Datos con HeidiSQL', 'DB-302', 'Tecnología', 'Diseño de esquemas relacionales, normalización, optimización de consultas SQL, claves foráneas e integridad referencial.', 'Ing. Roberto Tlaxcala', 35, 5, NOW(), NOW()),
(4, 'Historia y Tradiciones del Día de Muertos en Tlaxcala', 'CUL-101', 'Cultura y Tradición', 'Estudio profundo de las raíces prehispánicas y novohispanas, significado de los niveles de la ofrenda y patrimonio inmaterial.', 'Dra. Citlali Cuahutle', 40, 3, NOW(), NOW()),
(5, 'Arquitectura de Software y Patrones de Diseño', 'SOFT-401', 'Programación', 'Patrones creacionales, estructurales y de comportamiento en PHP moderno. Principios SOLID y buenas prácticas.', 'Mtro. Carlos Benítez', 28, 5, NOW(), NOW()),
(6, 'Producción Multimedia y Animación Web Interactiva', 'MULT-205', 'Diseño y Arte', 'Técnicas de animación CSS keyframes, microinteracciones y partículas flotantes para portales web institucionales.', 'Ing. Daniela Juárez', 25, 4, NOW(), NOW())
ON DUPLICATE KEY UPDATE `nombre`=`nombre`;
