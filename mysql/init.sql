CREATE DATABASE IF NOT EXISTS farmacia_vida
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE farmacia_vida;
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  BLOQUE 1 — SEGURIDAD Y ACCESO
-- ============================================================

CREATE TABLE usuario (
    id              INT             NOT NULL AUTO_INCREMENT,
    nombre_completo VARCHAR(150)    NOT NULL,
    username        VARCHAR(60)     NOT NULL,
    password_hash   VARCHAR(255)    NOT NULL,
    rol             ENUM('dueno','vendedor','medico') NOT NULL,
    estado          ENUM('activo','inactivo')         NOT NULL DEFAULT 'activo',
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_usuario PRIMARY KEY (id),
    CONSTRAINT uq_usuario_username UNIQUE (username)
) ENGINE=InnoDB;
