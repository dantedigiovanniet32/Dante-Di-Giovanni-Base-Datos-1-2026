drop database if exists cudsp;
create database cudsp character set utf8mb4 collate utf8mb4_spanish_ci;
use cudsp;

create table productos(
    id_producto int auto_increment primary key,
    nombre varchar(100) not null,
    precio int not null,
    cantidad int not null,
    descripcion varchar(255)
);
