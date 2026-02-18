CREATE TABLE IF NOT EXISTS asignaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    horas INT,
    curso VARCHAR(50)
);

INSERT INTO asignaturas (nombre, horas, curso) VALUES
('Despliegue de Aplicaciones Web', 100, '2º DAW'),
('Desarrollo Web en Entorno Servidor', 180, '2º DAW'),
('Bases de Datos', 200, '1º DAW/DAM');
