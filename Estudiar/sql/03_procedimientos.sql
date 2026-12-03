-- Archivo: sql/03_procedimientos.sql
-- Función general: crea todos los procedimientos almacenados (Stored Procedures) que usa la aplicación.
-- Se importa TERCERO, después de 01_tablas.sql y 02_inserts.sql.
-- Los SP encapsulan consultas SQL para llamarlas desde PHP con: CALL sp_nombre(...)

-- Selecciona la base de datos donde se crearán los procedimientos.
use estudiar;

-- Cambia el delimitador temporalmente a $$.
-- Esto es necesario porque dentro de los procedimientos hay ";" y MySQL cortaría el CREATE PROCEDURE.
delimiter $$

-- =========================
-- SP: sp_listar_categorias
-- Devuelve todas las categorías ordenadas por id.
-- Lo usa: vistas/tienda.php, navbar/menús de categorías.
-- =========================
drop procedure if exists sp_listar_categorias$$  -- Borra el SP si ya existe (para poder recrearlo)
create procedure sp_listar_categorias()
begin
    select id_categoria, nombre from categoria order by id_categoria;
end$$

-- =========================
-- SP: sp_listar_subcategorias
-- Devuelve todas las subcategorías con su id_categoria.
-- Lo usa: vistas/tienda.php, vistas/gestion.php.
-- =========================
drop procedure if exists sp_listar_subcategorias$$
create procedure sp_listar_subcategorias()
begin
    select id_subcategoria, nombre, id_categoria from subcategoria order by id_categoria, id_subcategoria;
end$$

-- =========================
-- SP: sp_listar_marcas
-- Devuelve marcas ordenadas por nombre.
-- Lo usa: vistas/gestion.php (select de marca).
-- =========================
drop procedure if exists sp_listar_marcas$$
create procedure sp_listar_marcas()
begin
    select id_marca, nombre from marcas order by nombre;
end$$

-- =========================
-- SP: sp_listar_proveedores
-- Devuelve proveedores ordenados por nombre.
-- Lo usa: vistas/gestion.php.
-- =========================
drop procedure if exists sp_listar_proveedores$$
create procedure sp_listar_proveedores()
begin
    select id_proveedor, nombre from proveedores order by nombre;
end$$

-- =========================
-- SP: sp_listar_productos
-- Lista productos con filtro opcional por subcategoría y búsqueda por texto.
-- p_subcategoria = 0 significa "todas las subcategorías".
-- p_buscar = '' significa "sin búsqueda"; si tiene texto, busca en modelo o código.
-- Lo usa: tienda.php, carrito.php, gestion.php.
-- =========================
drop procedure if exists sp_listar_productos$$
create procedure sp_listar_productos(
    in p_subcategoria int,     -- ID de subcategoría para filtrar, o 0 para todas
    in p_buscar varchar(100)   -- Texto a buscar en modelo/código, o '' para ninguno
)
begin
    select p.id_producto, p.modelo, p.codigo, p.descripcion, p.precio_venta, p.stock,
           p.imagen_directorio, p.id_subcategoria, p.id_marca, p.id_artista, p.id_proveedor,
           ifnull(m.nombre, '') as marca,           -- Si no tiene marca, devuelve cadena vacía
           ifnull(s.nombre, '') as subcategoria,
           ifnull(c.nombre, '') as categoria
    from productos p
    left join marcas m on p.id_marca = m.id_marca                  -- LEFT JOIN: incluye productos aunque no tengan marca
    left join subcategoria s on p.id_subcategoria = s.id_subcategoria
    left join categoria c on s.id_categoria = c.id_categoria
    where (p_subcategoria = 0 or p.id_subcategoria = p_subcategoria) -- Filtro subcategoría
      and (p_buscar = '' or p.modelo like concat('%', p_buscar, '%') or p.codigo like concat('%', p_buscar, '%')) -- Filtro búsqueda
    order by p.id_producto;
end$$

-- =========================
-- SP: sp_obtener_producto
-- Obtiene un producto por su ID, con datos de marca, subcategoría, categoría y proveedor.
-- Lo usa: vistas/producto.php, controlador/carrito.php, controlador/producto.php.
-- =========================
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
    limit 1; -- Solo un resultado
end$$

-- =========================
-- SP: sp_registrar_cliente
-- Inserta un nuevo cliente en la tabla clientes.
-- Lo usa: controlador/cliente.php al registrarse.
-- =========================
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

-- =========================
-- SP: sp_login_cliente
-- Busca un cliente por usuario/correo o nombre y contraseña en texto plano.
-- Devuelve id, nombre y apellido si coincide; si no, devuelve vacío.
-- Lo usa: controlador/cliente.php.
-- =========================
drop procedure if exists sp_login_cliente$$
create procedure sp_login_cliente(in p_usuario varchar(100), in p_contrasenia varchar(255))
begin
    select id_cliente, nombre, apellido
    from clientes
    where (correo = p_usuario or nombre = p_usuario) and contrasenia = p_contrasenia
    limit 1;
end$$

-- =========================
-- SP: sp_login_empresa
-- Valida credenciales de sucursal/empresa.
-- Lo usa: controlador/empresa.php.
-- =========================
drop procedure if exists sp_login_empresa$$
create procedure sp_login_empresa(in p_usuario varchar(50), in p_contrasenia varchar(255))
begin
    select id_sucursal, nombre
    from sucursales
    where usuario = p_usuario and contrasenia = p_contrasenia
    limit 1;
end$$

-- =========================
-- SP: sp_guardar_venta
-- Registra una venta: verifica stock, obtiene/crea forma de pago, inserta venta y descuenta stock.
-- Lo usa: controlador/carrito.php al comprar.
-- =========================
drop procedure if exists sp_guardar_venta$$
create procedure sp_guardar_venta(
    in p_id_cliente int,       -- Cliente que compra
    in p_id_producto int,      -- Producto comprado
    in p_cantidad int,         -- Cantidad
    in p_metodo_pago varchar(50) -- Nombre del método de pago
)
begin
    -- Variables locales para guardar datos consultados.
    declare v_precio decimal(10,2);
    declare v_stock int;
    declare v_id_forma int;

    -- Obtiene precio y stock actual del producto.
    select precio_venta, stock into v_precio, v_stock
    from productos
    where id_producto = p_id_producto
    limit 1;

    -- Busca si ya existe la forma de pago (comparación sin distinguir mayúsculas).
    select id_forma into v_id_forma from formas_pago where lower(forma) = lower(p_metodo_pago) limit 1;
    -- Si no existe, la crea.
    if v_id_forma is null then
        insert into formas_pago (forma, proveedora) values (p_metodo_pago, 'Tienda Musical');
        set v_id_forma = last_insert_id(); -- Obtiene el ID recién insertado.
    end if;

    -- Solo vende si el producto existe, hay stock suficiente y cantidad > 0.
    if v_precio is not null and v_stock >= p_cantidad and p_cantidad > 0 then
        -- Inserta el registro de venta.
        insert into ventas (id_sucursal, id_cliente, id_forma, fecha, tipo, id_empleado, id_producto, cantidad, precio_total)
        values (1, p_id_cliente, v_id_forma, curdate(), 'compra', null, p_id_producto, p_cantidad, v_precio * p_cantidad);

        -- Descuenta el stock del producto.
        update productos set stock = stock - p_cantidad where id_producto = p_id_producto;
    end if;
end$$

-- =========================
-- SP: sp_listar_ventas_cliente
-- Lista las compras de un cliente específico, con datos del producto y forma de pago.
-- Lo usa: vistas/mis_compras.php.
-- =========================
drop procedure if exists sp_listar_ventas_cliente$$
create procedure sp_listar_ventas_cliente(in p_id_cliente int)
begin
    select v.id_venta, v.fecha,
           p.modelo, p.codigo, p.imagen_directorio,
           v.cantidad, v.precio_total as total,
           ifnull(f.forma, '') as metodo_pago
    from ventas v
    inner join productos p on v.id_producto = p.id_producto   -- INNER JOIN: solo ventas con producto existente
    left join formas_pago f on v.id_forma = f.id_forma         -- LEFT JOIN: por si falta forma de pago
    where v.id_cliente = p_id_cliente
    order by v.id_venta desc; -- Más recientes primero
end$$

-- =========================
-- SP: sp_listar_ventas
-- Lista todas las ventas para el panel de empresa.
-- Lo usa: vistas/ventas.php.
-- =========================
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

-- =========================
-- SP: sp_estadisticas
-- Devuelve totales para el panel de estadísticas: ventas, recaudado, productos, clientes.
-- Lo usa: vistas/estadisticas.php.
-- =========================
drop procedure if exists sp_estadisticas$$
create procedure sp_estadisticas()
begin
    select
        (select count(*) from ventas) as total_ventas,                       -- Cantidad de ventas
        (select ifnull(sum(precio_total), 0) from ventas) as total_recaudado, -- Suma de totales
        (select count(*) from productos) as total_productos,                 -- Cantidad de productos
        (select count(*) from clientes) as total_clientes;                   -- Cantidad de clientes
end$$

-- =========================
-- SP: sp_registrar_producto
-- Inserta un producto y devuelve el ID generado en el parámetro OUT p_id.
-- Lo usa: controlador/producto.php al registrar.
-- =========================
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
    out p_id int -- Parámetro de salida: devuelve el id generado
)
begin
    insert into productos (modelo, codigo, descripcion, precio_venta, stock, id_subcategoria, id_marca, id_artista, id_proveedor, imagen_directorio)
    values (p_modelo, p_codigo, p_descripcion, p_precio, p_stock, p_id_subcategoria, p_id_marca, p_id_artista, p_id_proveedor, p_imagen);
    set p_id = last_insert_id(); -- Guarda el último ID auto-generado en p_id
end$$

-- =========================
-- SP: sp_actualizar_producto
-- Actualiza todos los campos de un producto por ID.
-- Lo usa: controlador/producto.php al editar.
-- =========================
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

-- =========================
-- SP: sp_eliminar_producto
-- Elimina un producto por ID.
-- Lo usa: controlador/producto.php al eliminar.
-- =========================
drop procedure if exists sp_eliminar_producto$$
create procedure sp_eliminar_producto(in p_id int)
begin
    delete from productos where id_producto = p_id;
end$$

-- Restaura el delimitador normal ";".
delimiter ;
