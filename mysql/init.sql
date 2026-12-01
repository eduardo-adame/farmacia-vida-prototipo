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

-- ============================================================
--  BLOQUE 2 — CATÁLOGOS MAESTROS E INVENTARIO
-- ============================================================

CREATE TABLE categoria (
    id          INT          NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(80)  NOT NULL,
    descripcion VARCHAR(200) NULL,
    CONSTRAINT pk_categoria PRIMARY KEY (id),
    CONSTRAINT uq_categoria_nombre UNIQUE (nombre)
) ENGINE=InnoDB;

CREATE TABLE proveedor (
    id                 INT          NOT NULL AUTO_INCREMENT,
    nombre_empresa     VARCHAR(120) NOT NULL,
    nombre_contacto    VARCHAR(120) NOT NULL,
    telefono           VARCHAR(20)  NOT NULL,
    rfc                VARCHAR(13)  NULL,
    correo_electronico VARCHAR(100) NULL,
    estado             ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    CONSTRAINT pk_proveedor PRIMARY KEY (id),
    CONSTRAINT uq_proveedor_empresa UNIQUE (nombre_empresa)
) ENGINE=InnoDB;

CREATE TABLE producto (
    id               INT             NOT NULL AUTO_INCREMENT,
    proveedor_id     INT             NOT NULL,
    categoria_id     INT             NOT NULL,
    nombre           VARCHAR(150)    NOT NULL,
    sku              VARCHAR(50)     NOT NULL,
    codigo_barras    VARCHAR(50)     NULL,
    precio_compra    DECIMAL(10,2)   NOT NULL,
    precio_venta     DECIMAL(10,2)   NOT NULL,
    stock_total      INT             NOT NULL DEFAULT 0,
    stock_minimo     INT             NOT NULL DEFAULT 0,
    requiere_receta  TINYINT(1)      NOT NULL DEFAULT 0,
    estado           ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    CONSTRAINT pk_producto PRIMARY KEY (id),
    CONSTRAINT uq_producto_nombre UNIQUE (nombre),
    CONSTRAINT uq_producto_sku UNIQUE (sku),
    CONSTRAINT chk_precio_compra CHECK (precio_compra >= 0),
    CONSTRAINT chk_precio_venta CHECK (precio_venta >= 0),
    CONSTRAINT chk_stock_total CHECK (stock_total >= 0),
    CONSTRAINT chk_stock_minimo CHECK (stock_minimo >= 0),
    CONSTRAINT fk_producto_proveedor
        FOREIGN KEY (proveedor_id) REFERENCES proveedor (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_producto_categoria
        FOREIGN KEY (categoria_id) REFERENCES categoria (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE lote (
    id                INT          NOT NULL AUTO_INCREMENT,
    producto_id       INT          NOT NULL,
    numero_lote       VARCHAR(50)  NOT NULL,
    cantidad          INT          NOT NULL DEFAULT 0,
    fecha_vencimiento DATE         NOT NULL,
    fecha_ingreso     DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_lote PRIMARY KEY (id),
    CONSTRAINT chk_lote_cantidad CHECK (cantidad >= 0),
    CONSTRAINT fk_lote_producto
        FOREIGN KEY (producto_id) REFERENCES producto (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE kardex_producto (
    id            INT  NOT NULL AUTO_INCREMENT,
    producto_id   INT  NOT NULL,
    usuario_id    INT  NOT NULL,
    tipo          ENUM('entrada','salida','ajuste','venta','devolucion') NOT NULL,
    cantidad      INT  NOT NULL,
    referencia_id INT  NULL,
    fecha_hora    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_kardex PRIMARY KEY (id),
    CONSTRAINT chk_kardex_cantidad CHECK (cantidad <> 0),
    CONSTRAINT fk_kardex_producto
        FOREIGN KEY (producto_id) REFERENCES producto (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kardex_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuario (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
--  BLOQUE 3 — VENTAS
-- ============================================================

CREATE TABLE venta (
    id          INT           NOT NULL AUTO_INCREMENT,
    vendedor_id INT           NOT NULL,
    folio       VARCHAR(30)   NOT NULL,
    fecha_hora  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total       DECIMAL(10,2) NOT NULL,
    estado      ENUM('completada','cancelada') NOT NULL DEFAULT 'completada',
    CONSTRAINT pk_venta PRIMARY KEY (id),
    CONSTRAINT uq_venta_folio UNIQUE (folio),
    CONSTRAINT chk_venta_total CHECK (total >= 0),
    CONSTRAINT fk_venta_vendedor
        FOREIGN KEY (vendedor_id) REFERENCES usuario (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE receta (
    id           INT          NOT NULL AUTO_INCREMENT,
    venta_id     INT          NULL,
    folio        VARCHAR(30)  NOT NULL,
    indicaciones TEXT         NULL,
    fecha        DATE         NOT NULL,
    estado       ENUM('activa','usada','vencida') NOT NULL DEFAULT 'activa',
    CONSTRAINT pk_receta PRIMARY KEY (id),
    CONSTRAINT uq_receta_folio UNIQUE (folio),
    CONSTRAINT fk_receta_venta
        FOREIGN KEY (venta_id) REFERENCES venta (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE detalle_venta (
    id               INT           NOT NULL AUTO_INCREMENT,
    venta_id         INT           NOT NULL,
    producto_id      INT           NOT NULL,
    receta_id        INT           NULL,
    cantidad         INT           NOT NULL,
    precio_unitario  DECIMAL(10,2) NOT NULL,
    descuento_manual DECIMAL(5,2)  NOT NULL DEFAULT 0.00,
    CONSTRAINT pk_detalle_venta PRIMARY KEY (id),
    CONSTRAINT chk_det_venta_cantidad CHECK (cantidad > 0),
    CONSTRAINT chk_det_venta_precio   CHECK (precio_unitario >= 0),
    CONSTRAINT chk_det_venta_descuento CHECK (descuento_manual BETWEEN 0 AND 100),
    CONSTRAINT fk_det_venta_venta
        FOREIGN KEY (venta_id) REFERENCES venta (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_det_venta_producto
        FOREIGN KEY (producto_id) REFERENCES producto (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_det_venta_receta
        FOREIGN KEY (receta_id) REFERENCES receta (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;
