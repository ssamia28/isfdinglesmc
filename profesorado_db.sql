/* 1. CREAR LA BASE DE DATOS */
CREATE DATABASE IF NOT EXISTS `profesorado_db` 
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `profesorado_db`;

/* 2. TABLA DE ROLES */
CREATE TABLE `roles` (
  `id_rol` INT NOT NULL AUTO_INCREMENT,
  `nombre_rol` VARCHAR(50) NOT NULL UNIQUE,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB;

/* 3. INSERTAR ROLES */
INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Profesor'),
(3, 'Estudiante');

/* 4. TABLA DE USUARIOS (CON APELLIDO) */
CREATE TABLE `usuarios` (
  `id_usuario` INT NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `apellido` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `id_rol_fk` INT NOT NULL DEFAULT 3,
  PRIMARY KEY (`id_usuario`),
  CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol_fk`) REFERENCES `roles` (`id_rol`)
) ENGINE=InnoDB;

/* 5. INSERTAR USUARIO ADMINISTRADOR */
/* Usuario: admin@instituto.com */
/* Pass:    admin123             */
INSERT INTO `usuarios` (`nombre`, `apellido`, `email`, `password_hash`, `id_rol_fk`) VALUES
('Coordinador', 'Admin', 'admin@instituto.com', '$2y$10$T8.G11g21F8g.s77.C5m9eHX/66.y1N7xI2.Nf5efgcA/T2Pz.5jK', 1);

/* 6. INSERTAR USUARIO PROFESOR (EJEMPLO) */
/* Usuario: profe@instituto.com */
/* Pass:    profe123            */
INSERT INTO `usuarios` (`nombre`, `apellido`, `email`, `password_hash`, `id_rol_fk`) VALUES
('Juan', 'Perez', 'profe@instituto.com', '$2y$10$gY.P.eY/bJt.N2s.R9e/1uG/0.w3q.S4t.R6j.E7v.K8f.D9t.O0a', 2);