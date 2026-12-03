use cudsp;

delimiter $$

drop procedure if exists sp_guardar_producto$$
create procedure sp_guardar_producto(
    in p_nombre varchar(100),
    in p_precio int,
    in p_cantidad int,
    in p_descripcion varchar(255)
)
begin
    insert into productos(nombre, precio, cantidad, descripcion)
    values (p_nombre, p_precio, p_cantidad, p_descripcion);
end$$

drop procedure if exists sp_actualizar_producto$$
create procedure sp_actualizar_producto(
    in p_id int,
    in p_nombre varchar(100),
    in p_precio int,
    in p_cantidad int,
    in p_descripcion varchar(255)
)
begin
    update productos
    set nombre = p_nombre,
        precio = p_precio,
        cantidad = p_cantidad,
        descripcion = p_descripcion
    where id_producto = p_id;
end$$

drop procedure if exists sp_eliminar_producto$$
create procedure sp_eliminar_producto(in p_id int)
begin
    delete from productos where id_producto = p_id;
end$$

drop procedure if exists sp_listar_productos$$
create procedure sp_listar_productos()
begin
    select id_producto, nombre, precio, cantidad, descripcion from productos order by id_producto;
end$$

delimiter ;
