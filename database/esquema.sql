SET NAMES utf8mb4;

CREATE TABLE usuarios (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre        VARCHAR(100) NOT NULL,
    email         VARCHAR(190) NOT NULL UNIQUE,
    contrasena    VARCHAR(255) NOT NULL,
    rol           ENUM('socio', 'admin') NOT NULL DEFAULT 'socio',
    codigo_acceso CHAR(32) NOT NULL UNIQUE,
    peso          DECIMAL(4, 1) NULL,
    altura        DECIMAL(3, 2) NULL,
    foto          VARCHAR(60) NULL
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE salas (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE reservas (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    id_sala    INT UNSIGNED NOT NULL,
    momento    DATETIME NOT NULL,
    UNIQUE KEY reserva_unica (id_usuario, id_sala, momento),
    FOREIGN KEY (id_usuario) REFERENCES usuarios (id) ON DELETE CASCADE,
    FOREIGN KEY (id_sala) REFERENCES salas (id) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE productos (
    id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    clave  VARCHAR(30) NOT NULL UNIQUE,
    precio DECIMAL(8, 2) NOT NULL
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE pedidos (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    total      DECIMAL(10, 2) NOT NULL,
    creado     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios (id) ON DELETE CASCADE
) DEFAULT CHARSET = utf8mb4;

CREATE TABLE lineas_pedido (
    id_pedido   INT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    cantidad    TINYINT UNSIGNED NOT NULL,
    precio      DECIMAL(8, 2) NOT NULL,
    PRIMARY KEY (id_pedido, id_producto),
    FOREIGN KEY (id_pedido) REFERENCES pedidos (id) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos (id)
) DEFAULT CHARSET = utf8mb4;

INSERT INTO salas (nombre) VALUES
    ('Boxeo'), ('CrossFit'), ('Pilates'), ('Spinning'), ('Yoga');

INSERT INTO productos (clave, precio) VALUES
    ('creatina', 19.99), ('proteina', 29.99), ('preentreno', 24.99),
    ('bcaas', 15.99), ('vitaminas', 12.99), ('barritas', 9.99);
