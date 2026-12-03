use tiendamusical;

delimiter $$

drop procedure if exists sp_listar_categorias$$
create procedure sp_listar_categorias()
begin
    select id_categoria, nombre from categoria order by id_categoria;
end$$

drop procedure if exists sp_listar_subcategorias$$
create procedure sp_listar_subcategorias()
begin
    select id_subcategoria, nombre, id_categoria from subcategoria order by id_categoria, id_subcategoria;
end$$

drop procedure if exists sp_listar_marcas$$
create procedure sp_listar_marcas()
begin
    select id_marca, nombre from marcas order by nombre;
end$$

drop procedure if exists sp_listar_proveedores$$
create procedure sp_listar_proveedores()
begin
    select id_proveedor, nombre from proveedores order by nombre;
end$$

drop procedure if exists sp_listar_productos$$
create procedure sp_listar_productos(
    in p_subcategoria int,
    in p_buscar varchar(100)
)
begin
    select p.id_producto, p.modelo, p.codigo, p.descripcion, p.precio_venta, p.stock,
           p.imagen_directorio, p.id_subcategoria, p.id_marca, p.id_artista, p.id_proveedor,
           ifnull(m.nombre, '') as marca,
           ifnull(s.nombre, '') as subcategoria,
           ifnull(c.nombre, '') as categoria
    from productos p
    left join marcas m on p.id_marca = m.id_marca
    left join subcategoria s on p.id_subcategoria = s.id_subcategoria
    left join categoria c on s.id_categoria = c.id_categoria
    where (p_subcategoria = 0 or p.id_subcategoria = p_subcategoria)
      and (p_buscar = '' or p.modelo like concat('%', p_buscar, '%') or p.codigo like concat('%', p_buscar, '%'))
    order by p.id_producto;
end$$

drop procedure if exists sp_obtener_producto$$
create procedure sp_obtener_producto(in p_id int)
begin
    select p.id_producto, p.modelo, p.codigo, p.descripcion, p.precio_venta, p.stock,
           p.imagen_directorio, p.id_subcategoria, p.id_marca, p.id_artista, p.id_proveedor,
           ifnull(m.nombre, '') as marca,
           ifnull(s.nombre, '') as subcategoria,
           ifnull(c.nombre, '') as categoria,
           ifnull(pr.nombre, '') as proveedor
    from productos p
    left join marcas m on p.id_marca = m.id_marca
    left join subcategoria s on p.id_subcategoria = s.id_subcategoria
    left join categoria c on s.id_categoria = c.id_categoria
    left join proveedores pr on p.id_proveedor = pr.id_proveedor
    where p.id_producto = p_id
    limit 1;
end$$

drop procedure if exists sp_registrar_cliente$$
create procedure sp_registrar_cliente(
    in p_nombre varchar(100),
    in p_apellido varchar(100),
    in p_dni varchar(20),
    in p_correo varchar(100),
    in p_contrasenia varchar(255)
)
begin
    insert into clientes (nombre, apellido, dni, correo, contrasenia)
    values (p_nombre, p_apellido, p_dni, p_correo, p_contrasenia);
end$$

drop procedure if exists sp_login_cliente$$
create procedure sp_login_cliente(in p_usuario varchar(100), in p_contrasenia varchar(255))
begin
    select id_cliente, nombre, apellido
    from clientes
    where (correo = p_usuario or nombre = p_usuario) and contrasenia = p_contrasenia
    limit 1;
end$$

drop procedure if exists sp_login_empresa$$
create procedure sp_login_empresa(in p_usuario varchar(50), in p_contrasenia varchar(255))
begin
    select id_sucursal, nombre
    from sucursales
    where usuario = p_usuario and contrasenia = p_contrasenia
    limit 1;
end$$

drop procedure if exists sp_guardar_venta$$
create procedure sp_guardar_venta(
    in p_id_cliente int,
    in p_id_producto int,
    in p_cantidad int,
    in p_metodo_pago varchar(50)
)
begin
    declare v_precio decimal(10,2);
    declare v_stock int;
    declare v_id_forma int;

    select precio_venta, stock into v_precio, v_stock
    from productos
    where id_producto = p_id_producto
    limit 1;

    select id_forma into v_id_forma from formas_pago where lower(forma) = lower(p_metodo_pago) limit 1;
    if v_id_forma is null then
        insert into formas_pago (forma, proveedora) values (p_metodo_pago, 'Tienda Musical');
        set v_id_forma = last_insert_id();
    end if;

    if v_precio is not null and v_stock >= p_cantidad and p_cantidad > 0 then
        insert into ventas (id_sucursal, id_cliente, id_forma, fecha, tipo, id_empleado, id_producto, cantidad, precio_total)
        values (1, p_id_cliente, v_id_forma, curdate(), 'compra', null, p_id_producto, p_cantidad, v_precio * p_cantidad);

        update productos set stock = stock - p_cantidad where id_producto = p_id_producto;
    end if;
end$$

drop procedure if exists sp_listar_ventas_cliente$$
create procedure sp_listar_ventas_cliente(in p_id_cliente int)
begin
    select v.id_venta, v.fecha,
           p.modelo, p.codigo, p.imagen_directorio,
           v.cantidad, v.precio_total as total,
           ifnull(f.forma, '') as metodo_pago
    from ventas v
    inner join productos p on v.id_producto = p.id_producto
    left join formas_pago f on v.id_forma = f.id_forma
    where v.id_cliente = p_id_cliente
    order by v.id_venta desc;
end$$

drop procedure if exists sp_listar_ventas$$
create procedure sp_listar_ventas()
begin
    select v.id_venta, v.fecha,
           c.nombre as cliente, c.apellido,
           p.modelo,
           v.cantidad, v.precio_total as total,
           ifnull(f.forma, '') as forma_pago
    from ventas v
    inner join clientes c on v.id_cliente = c.id_cliente
    inner join productos p on v.id_producto = p.id_producto
    left join formas_pago f on v.id_forma = f.id_forma
    order by v.id_venta desc;
end$$

drop procedure if exists sp_estadisticas$$
create procedure sp_estadisticas()
begin
    select
        (select count(*) from ventas) as total_ventas,
        (select ifnull(sum(precio_total), 0) from ventas) as total_recaudado,
        (select count(*) from productos) as total_productos,
        (select count(*) from clientes) as total_clientes;
end$$

drop procedure if exists sp_registrar_producto$$
create procedure sp_registrar_producto(
    in p_modelo varchar(100),
    in p_codigo varchar(50),
    in p_descripcion varchar(255),
    in p_precio decimal(10,2),
    in p_stock int,
    in p_id_subcategoria int,
    in p_id_marca int,
    in p_id_artista int,
    in p_id_proveedor int,
    in p_imagen varchar(255),
    out p_id int
)
begin
    insert into productos (modelo, codigo, descripcion, precio_venta, stock, id_subcategoria, id_marca, id_artista, id_proveedor, imagen_directorio)
    values (p_modelo, p_codigo, p_descripcion, p_precio, p_stock, p_id_subcategoria, p_id_marca, p_id_artista, p_id_proveedor, p_imagen);
    set p_id = last_insert_id();
end$$

drop procedure if exists sp_actualizar_producto$$
create procedure sp_actualizar_producto(
    in p_id int,
    in p_modelo varchar(100),
    in p_codigo varchar(50),
    in p_descripcion varchar(255),
    in p_precio decimal(10,2),
    in p_stock int,
    in p_id_subcategoria int,
    in p_id_marca int,
    in p_id_artista int,
    in p_id_proveedor int,
    in p_imagen varchar(255)
)
begin
    update productos
    set modelo = p_modelo,
        codigo = p_codigo,
        descripcion = p_descripcion,
        precio_venta = p_precio,
        stock = p_stock,
        id_subcategoria = p_id_subcategoria,
        id_marca = p_id_marca,
        id_artista = p_id_artista,
        id_proveedor = p_id_proveedor,
        imagen_directorio = p_imagen
    where id_producto = p_id;
end$$

drop procedure if exists sp_eliminar_producto$$
create procedure sp_eliminar_producto(in p_id int)
begin
    delete from productos where id_producto = p_id;
end$$

delimiter ;
