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
