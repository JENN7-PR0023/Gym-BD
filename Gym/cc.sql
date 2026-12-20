CREATE DATABASE IF NOT EXISTS gym;
USE gym;

CREATE TABLE IF NOT EXISTS usuarios (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Email VARCHAR(100) NOT NULL UNIQUE,
    Contraseña VARCHAR(255) NOT NULL,
    Plan ENUM('Plan Básico', 'Plan Semanal', 'Plan Mensual') NOT NULL,
    Fecha_Registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sesiones (
    Id INT AUTO_INCREMENT PRIMARY KEY,
    Fecha DATE NOT NULL,
    Hora TIME NOT NULL,
    Instructor_nombre ENUM('Carlos', 'Gera', 'Ricardo', 'Mayra') NOT NULL,
    Usuario_id INT NOT NULL,
    FOREIGN KEY (Usuario_id) REFERENCES usuarios(Id)
);
