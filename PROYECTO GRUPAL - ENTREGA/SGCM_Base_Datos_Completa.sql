
-- ============================================================
-- SISTEMA DE GESTION DE CITAS MEDICAS (SGCM)
-- Base de datos: sgcm
-- Motor: MySQL 8.4
--Este archivo crea la estructura de la base de datos, pero no crea usuarios de MySQL 
--ni configura las conexiones PHP. Cada integrante deberá configurar su conexión 
--según su entorno.
-- ============================================================

-- CREACION DE LA BASE DE DATOS
DROP DATABASE IF EXISTS sgcm;

CREATE DATABASE sgcm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE sgcm;

-- ============================================================
-- 1. TABLA ROLES (M1)
-- ============================================================

CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ============================================================
-- 2. TABLA USUARIOS (M1)
-- ============================================================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena_hash VARCHAR(255) NOT NULL,
    activo BOOLEAN NOT NULL DEFAULT TRUE,

    CONSTRAINT fk_usuarios_roles
        FOREIGN KEY (id_rol)
        REFERENCES roles(id_rol)
) ENGINE=InnoDB;

-- ============================================================
-- 3. TABLA PACIENTES (M2)
-- ============================================================

CREATE TABLE pacientes (
    id_paciente INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    cedula VARCHAR(10) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    fecha_nacimiento DATE,

    CONSTRAINT fk_pacientes_usuarios
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
) ENGINE=InnoDB;

-- ============================================================
-- 4. TABLA CONSULTORIOS (M3)
-- ============================================================

CREATE TABLE consultorios (
    id_consultorio INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    ubicacion VARCHAR(150) NOT NULL
) ENGINE=InnoDB;

-- ============================================================
-- 5. TABLA MEDICOS (M3)
-- ============================================================

CREATE TABLE medicos (
    id_medico INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE,
    id_consultorio INT,
    cedula VARCHAR(10) NOT NULL UNIQUE,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),

    CONSTRAINT fk_medicos_usuarios
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario),

    CONSTRAINT fk_medicos_consultorios
        FOREIGN KEY (id_consultorio)
        REFERENCES consultorios(id_consultorio)
) ENGINE=InnoDB;

-- ============================================================
-- 6. TABLA ESPECIALIDADES (M3)
-- ============================================================

CREATE TABLE especialidades (
    id_especialidad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT
) ENGINE=InnoDB;

-- ============================================================
-- 7. TABLA MEDICO_ESPECIALIDAD (M3)
-- ============================================================

CREATE TABLE medico_especialidad (
    id_medico INT NOT NULL,
    id_especialidad INT NOT NULL,

    PRIMARY KEY (id_medico, id_especialidad),

    CONSTRAINT fk_me_medicos
        FOREIGN KEY (id_medico)
        REFERENCES medicos(id_medico),

    CONSTRAINT fk_me_especialidades
        FOREIGN KEY (id_especialidad)
        REFERENCES especialidades(id_especialidad)
) ENGINE=InnoDB;

-- ============================================================
-- 8. TABLA HORARIOS (M4)
-- ============================================================

CREATE TABLE horarios (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    id_medico INT NOT NULL,
    dia_semana TINYINT NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    duracion_min INT NOT NULL,

    CONSTRAINT fk_horarios_medicos
        FOREIGN KEY (id_medico)
        REFERENCES medicos(id_medico),

    CONSTRAINT chk_dia_semana
        CHECK (dia_semana BETWEEN 1 AND 7),

    CONSTRAINT chk_horas
        CHECK (hora_fin > hora_inicio),

    CONSTRAINT chk_duracion
        CHECK (duracion_min > 0)
) ENGINE=InnoDB;

-- ============================================================
-- 9. TABLA CITAS (M5)
-- ============================================================

CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_paciente INT NOT NULL,
    id_medico INT NOT NULL,
    id_especialidad INT NOT NULL,
    fecha DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'PROGRAMADA',
    motivo TEXT,

    CONSTRAINT fk_citas_pacientes
        FOREIGN KEY (id_paciente)
        REFERENCES pacientes(id_paciente),

    CONSTRAINT fk_citas_medicos
        FOREIGN KEY (id_medico)
        REFERENCES medicos(id_medico),

    CONSTRAINT fk_citas_especialidades
        FOREIGN KEY (id_especialidad)
        REFERENCES especialidades(id_especialidad),

    CONSTRAINT chk_estado_cita
        CHECK (estado IN (
            'PROGRAMADA',
            'REPROGRAMADA',
            'CANCELADA',
            'ATENDIDA'
        )),

    CONSTRAINT chk_horario_cita
        CHECK (hora_fin > hora_inicio),

    INDEX idx_medico_fecha_hora
        (id_medico, fecha, hora_inicio)
) ENGINE=InnoDB;

-- ============================================================
-- 10. TABLA NOTIFICACIONES (M7)
-- ============================================================

CREATE TABLE notificaciones (
    id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
    id_cita INT NOT NULL,
    tipo VARCHAR(20) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'PENDIENTE',
    fecha_envio DATETIME,

    CONSTRAINT fk_notificaciones_citas
        FOREIGN KEY (id_cita)
        REFERENCES citas(id_cita),

    CONSTRAINT chk_tipo_notificacion
        CHECK (tipo IN ('CONFIRMACION', 'RECORDATORIO')),

    CONSTRAINT chk_estado_notificacion
        CHECK (estado IN (
            'PENDIENTE',
            'ENVIADA',
            'FALLIDA'
        ))
) ENGINE=InnoDB;

-- ============================================================
-- DATOS INICIALES DE ROLES
-- ============================================================

INSERT INTO roles (nombre) VALUES
('PACIENTE'),
('MEDICO'),
('ADMINISTRADOR');

-- ============================================================
-- COMPROBACION DE LA BASE DE DATOS
-- ============================================================

SHOW TABLES;

SELECT * FROM roles;

-- ============================================================
-- FIN DEL SCRIPT SGCM
-- ============================================================
