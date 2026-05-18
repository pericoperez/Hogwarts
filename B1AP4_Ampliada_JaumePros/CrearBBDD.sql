CREATE DATABASE hogwarts;

USE hogwarts;

CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR (100),
    telefono TEXT (9),
    mensaje TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE pociones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pocion VARCHAR(100),
    ingredientes VARCHAR (100),
    efecto VARCHAR (100),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);