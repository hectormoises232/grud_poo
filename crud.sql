CREATE DATABASE generaldb;

USE generaldb;

CREATE TABLE articulo(

idproducto INT PRIMARY KEY,
descripcion VARCHAR(100),
fecha_adquisicion DATE,
cantidad INT,
precio DECIMAL(10,2),
total DECIMAL(10,2)

);