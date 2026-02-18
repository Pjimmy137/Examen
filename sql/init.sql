CREATE DATABASE IF NOT EXISTS asignaturas_db;
USE asignaturas_db;

CREATE TABLE asignaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    horas INT NOT NULL,
    curso INT NOT NULL
);

INSERT INTO asignaturas (nombre, horas, curso) VALUES
('Despliegue de Aplicaciones Web', 120, 2),
('Desarrollo Web en Entorno Servidor', 180, 2),
('Programación', 240, 1),
('Bases de Datos', 200, 1);
