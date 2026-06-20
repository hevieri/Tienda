CREATE DATABASE IF NOT EXISTS catalogo DEFAULT CHARACTER SET utf8mb4;
USE catalogo;

DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS marcas;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS roles;

CREATE TABLE categorias (
  idCategoria tinyint unsigned primary key auto_increment NOT NULL,
  catNombre varchar(30) unique NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorias (idCategoria, catNombre)
VALUES
    (1, 'Smartphone'),
    (2, 'Cámaras mirorless'),
    (3, 'Lentes'),
    (4, 'Parlantes bluetooth'),
    (5, 'Smart TV'),
    (6, 'Consolas'),
    (7, 'Tablets');

CREATE TABLE marcas (
  idMarca tinyint unsigned primary key auto_increment NOT NULL,
  mkNombre varchar(30) unique NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO marcas (idMarca, mkNombre)
VALUES
    (1, 'Nikon'),
    (2, 'Apple'),
    (3, 'Audiotechnica'),
    (4, 'Marshall'),
    (5, 'Samsung'),
    (6, 'Huawei');

CREATE TABLE productos (
  idProducto mediumint unsigned primary key auto_increment NOT NULL,
  prdNombre varchar(75) unique NOT NULL,
  prdPrecio decimal(9,2) unsigned NOT NULL,
  idMarca tinyint unsigned NOT NULL,
    foreign key ( idMarca ) references marcas ( idMarca ),
  idCategoria tinyint unsigned NOT NULL,
    foreign key ( idCategoria ) references categorias ( idCategoria ),
  prdDescripcion varchar(1000) NOT NULL,
  prdImagen varchar(45) NOT NULL,
  prdActivo boolean NOT NULL default 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO productos (idProducto, prdNombre, prdPrecio, idMarca, idCategoria, prdDescripcion, prdImagen, prdActivo)
VALUES
    (1, 'Nikon Z6', 1650.00, 1, 2, 'Cuerpo de cámara sin espejo formato full frame. Resolución 24.5 MPX. Bluetooth, Wi-Fi, GPS. ISO 100-51200', 'nikon-z6.jpg', 1),
    (2, 'iPhone 12 Pro (256GB) gold', 1200.00, 2, 1, 'Apple iPhone 12 Pro de 256GB color dorado, libre de carrier.', 'iphone-12-pro-gold.png', 1),
    (3, 'Marshall Acton II', 300.00, 4, 4, 'Altavoz inalámbrico Marshall Acton II. Wi-Fi y Bluetooth multihabitación color negro.', 'marshall-acton.jpg', 1),
    (4, 'Homepod Mini', 99.00, 2, 4, 'Altavoz inteligente inalámbrico. Compatible con Siri. Wifi, Bluetooth. Compatible con multihabitación.', 'homepod-mini.jpg', 1),
    (5, 'Samsung Class QLED Q80T Series', 1200.00, 5, 5, 'Smart TV Samsung Class QLED Q80T Series, 65", 4K, UHD', 'Q80T.jpg', 1),
    (6, 'P40 Pro Plus 512GB', 1250.00, 6, 1, 'Smartphone Huawei P40 Pro Plus 5G 512GB', 'P40-pro-plus.jpg', 1);

CREATE TABLE roles
(
    idRol tinyint unsigned auto_increment primary key not null,
    rol varchar(30) unique not null
);

INSERT INTO roles
    VALUES
        ( DEFAULT, 'Administrador' ),
        ( DEFAULT, 'Supervisor' ),
        ( DEFAULT, 'Empleado' ),
        ( DEFAULT, 'Invitado' );

CREATE TABLE usuarios
(
    idUsuario smallint unsigned auto_increment primary key not null,
    usuNombre varchar(45) not null,
    usuApellido varchar(45) not null,
    usuEmail varchar(45) unique not null,
    usuClave varchar(72) not null,
    idRol tinyint unsigned not null default 3,
        foreign key ( idRol ) references roles ( idRol ),
    usuActivo boolean not null default 1
);
