CREATE DATABASE envios_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE envios_db;

CREATE TABLE envios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destinatario VARCHAR(100) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    descripcion TEXT
);
