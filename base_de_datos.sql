CREATE DATABASE IF NOT EXISTS web_arte
    CHARACTER SET utf8mb4;

USE web_arte;

CREATE TABLE IF NOT EXISTS obras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    archivo_imagen VARCHAR(255) NOT NULL,
    texto_alternativo VARCHAR(255) NOT NULL,
    pie_de_foto VARCHAR(255) DEFAULT NULL,
    orden INT NOT NULL
);

INSERT INTO obras (archivo_imagen, texto_alternativo, pie_de_foto, orden)
VALUES
    ('EVELIN_FIRST_ILLUSTRATION.jpg', 'Ilustración 1', 'Primer plano del Proyecto001', 1),
    ('ilustracion_4.jpg', 'Ilustración 2', NULL, 2),
    ('ilustracion_3.jpg', 'Ilustración 3', NULL, 3),
    ('ilustracion_2.jpg', 'Ilustración 4', NULL, 4);


CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

INSERT INTO web_arte.administradores (usuario, password_hash)
VALUES ('papelo', '2y$12$xQUCIwa1QPFupbd7/KIvMu7leTo.TZ6riXGiTTyEE/N2HHgQ9S3am');

UPDATE web_arte.administradores
SET password_hash = '$2y$12$K.AXF/Rab8cYkWmJqwsoge55ooRubfnjys9QjYo7VVoWBlxEXeiCK'
WHERE usuario = 'papelo';


ALTER TABLE web_arte.obras
ADD COLUMN distribucion ENUM('destacada', 'media_fila', 'centrada')
NOT NULL DEFAULT 'centrada';


UPDATE web_arte.obras
SET distribucion = 'destacada'
WHERE id = 1;

UPDATE web_arte.obras
SET distribucion = 'media_fila'
WHERE id IN (2, 3);









































