-- Active: 1754346774977@@127.0.0.1@3306@restaurante

CREATE DATABASE restaurante;
use restaurante;

create Table usuario(
    id_usuario int (5) AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR (30),
    apellido VARCHAR (30),
    Correo varchar (20),
    Contrasena varchar (255),
    rol VARCHAR(10),
    imagen BLOB NOT NULL

);

create Table plato(
    id_menu int (5) AUTO_INCREMENT PRIMARY KEY,
    nombre_plato VARCHAR (30),
    descripcion VARCHAR (100),
    precio DECIMAL (6,2),
    disponible boolean,
    imagen blob
);
CREATE TABLE Reservas(
    id_reservas INT(5) AUTO_INCREMENT PRIMARY KEY,
    numero_mesa INT(5),
    capacidad INT(15),
    ubicacion VARCHAR(50)
    
);



ALTER TABLE Reservas
ADD COLUMN disponible TINYINT(1) NOT NULL DEFAULT 1;


ALTER TABLE Reservas ADD COLUMN id_usuario INT(5) NOT NULL;



create Table mesas(
    id_mesa int (5) AUTO_INCREMENT PRIMARY KEY,
    Numero_mesa int (5),
    ubicacion VARCHAR (50),
    capacidad int (5),
    estado BOOLEAN
);

CREATE Table Pedidos(
    id_pedido int (5) AUTO_INCREMENT PRIMARY KEY,
    id_menu int (5),
    id_usuario int (5),
    fecha DATE,
    hora TIME
);

CREATE TABLE IF NOT EXISTS Detalle_Pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_menu INT,
    cantidad INT,
    FOREIGN KEY (id_pedido) REFERENCES Pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES plato(id_menu)
);
CREATE TABLE IF NOT EXISTS domicilios (
    id_domicilio INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    direccion_entrega VARCHAR(255) NOT NULL,
    contacto_entrega VARCHAR(100) NOT NULL,
    estado ENUM('pendiente', 'en camino', 'entregado') DEFAULT 'pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES Pedidos(id_pedido) ON DELETE CASCADE
);



INSERT INTO mesas (numero_mesa, ubicacion, capacidad, estado)
VALUES
(6, 'Interior', 4, 1),
(7, 'Terraza', 2, 1),
(8, 'Terraza', 6, 0),
(9, 'VIP', 2, 1),
(10, 'Interior', 8, 1),
(11, 'Patio', 4, 0),
(12, 'Patio', 6, 1),
(13, 'Terraza', 4, 1),
(14, 'VIP', 6, 0),
(15, 'Interior', 2, 1);



create Table Reservas(
    id_reserva int(5) AUTO_INCREMENT PRIMARY KEY,
    fecha DATE,
    hora TIME

);

ALTER TABLE Pedidos ADD COLUMN IF NOT EXISTS estado VARCHAR(20) DEFAULT 'pendiente';
ALTER TABLE Reservas ADD id_mesa int(5);
ALTER TABLE Reservas ADD id_usuario int(5);
ALTER TABLE Reservas ADD estado VARCHAR(30);
alter Table mesas add estado VARCHAR(30);

drop TABLE mesas;
ALTER TABLE Reservas ADD CONSTRAINT Fk_mesas FOREIGN KEY (id_mesa) REFERENCES mesas(id_mesa);
ALTER TABLE Reservas DROP FOREIGN KEY Fk_mesas;
ALTER TABLE Reservas ADD CONSTRAINT Fk_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario);

DROP TABLE IF EXISTS pedidos;





