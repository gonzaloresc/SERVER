-- Animal Crossing: base de datos para los ejercicios de sesiones, cookies y PDO.
-- MySQL / MariaDB. Importar este archivo antes de empezar.
-- Nombres del catálogo en inglés; categorías traducidas cuando procede.
-- Fuente del catálogo: https://nookipedia.com/wiki/List_of_villagers
-- Los registros de gestión son ejemplos ficticios para la actividad.
-- Reimportar conserva los cambios de las tablas existentes.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS isla_animal_crossing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE isla_animal_crossing;

CREATE TABLE IF NOT EXISTS vecino (
    id INT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    especie VARCHAR(30) NOT NULL,
    personalidad VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS habitante (
    id INT PRIMARY KEY AUTO_INCREMENT,
    vecino_id INT NOT NULL UNIQUE,
    apodo VARCHAR(60) NOT NULL,
    parcela INT NOT NULL UNIQUE,
    CHECK (parcela BETWEEN 1 AND 10),
    FOREIGN KEY (vecino_id) REFERENCES vecino(id)
) ENGINE=InnoDB;

START TRANSACTION;
INSERT INTO vecino (id, nombre, especie, personalidad) VALUES
(1, 'Ace', 'Pájaro', 'Deportista'),
(2, 'Admiral', 'Pájaro', 'Gruñón'),
(3, 'Agent S', 'Ardilla', 'Alegre'),
(4, 'Agnes', 'Cerdo', 'Hermana mayor'),
(5, 'Al', 'Gorila', 'Perezoso'),
(6, 'Alfonso', 'Cocodrilo', 'Perezoso'),
(7, 'Alice', 'Koala', 'Normal'),
(8, 'Alli', 'Cocodrilo', 'Presumida'),
(9, 'Amelia', 'Águila', 'Presumida'),
(10, 'Anabelle', 'Oso hormiguero', 'Alegre'),
(11, 'Anchovy', 'Pájaro', 'Perezoso'),
(12, 'Angus', 'Toro', 'Gruñón'),
(13, 'Anicotti', 'Ratón', 'Alegre'),
(14, 'Ankha', 'Gato', 'Presumida'),
(15, 'Annalisa', 'Oso hormiguero', 'Normal'),
(16, 'Antonio', 'Oso hormiguero', 'Deportista'),
(17, 'Apollo', 'Águila', 'Gruñón'),
(18, 'Apple', 'Hámster', 'Alegre'),
(19, 'Audie', 'Lobo', 'Alegre'),
(20, 'Aurora', 'Pingüino', 'Normal'),
(21, 'Axel', 'Elefante', 'Deportista'),
(22, 'Bam', 'Ciervo', 'Deportista'),
(23, 'Bea', 'Perro', 'Normal'),
(24, 'Beardo', 'Oso', 'Petulante')
ON DUPLICATE KEY UPDATE id = vecino.id;

INSERT INTO habitante (id, vecino_id, apodo, parcela) VALUES
(1, 1, 'Mi primer vecino', 1),
(2, 2, 'Junto al río', 2)
ON DUPLICATE KEY UPDATE id = habitante.id;
COMMIT;
