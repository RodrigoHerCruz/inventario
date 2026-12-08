
USE inventariopruebas;

-- Crear la estructura de la tabla producto-rodrigo
CREATE TABLE IF NOT EXISTS `producto-rodrigo` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nombre` VARCHAR(60) COLLATE utf8mb4_unicode_ci NOT NULL,
    `cantidad` INT NOT NULL,
    `precio` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `fecharegistro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB
  AUTO_INCREMENT=1
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
