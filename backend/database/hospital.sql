CREATE DATABASE IF NOT EXISTS hospital_db;
USE hospital_db;

CREATE TABLE Pacientes (
    paciente_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    telefono VARCHAR(15) NOT NULL
);

CREATE TABLE Doctores (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    especialidad VARCHAR(50) NOT NULL,
    telefono VARCHAR(15) NOT NULL
);

-- Tabla para las citas medicas (une pacientes con doctores)
CREATE TABLE Citas (
    cita_id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    doctor_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    motivo VARCHAR(200),
    FOREIGN KEY (paciente_id) REFERENCES Pacientes(paciente_id),
    FOREIGN KEY (doctor_id) REFERENCES Doctores(doctor_id)
);

INSERT INTO Pacientes (nombre, apellido, fecha_nacimiento, telefono) VALUES
('Laura', 'Gomez', '1990-04-12', '3001234567'),
('Carlos', 'Ramirez', '1985-09-30', '3109876543');

INSERT INTO Doctores (nombre, apellido, especialidad, telefono) VALUES
('Jorge', 'Perez', 'Cardiologia', '3011112233'),
('Maria', 'Lopez', 'Pediatria', '3022223344');

INSERT INTO Citas (paciente_id, doctor_id, fecha, hora, motivo) VALUES
(1, 1, '2026-12-22', '08:00', 'Control de presion'),
(2, 2, '2026-12-23', '10:00', 'Chequeo general');
