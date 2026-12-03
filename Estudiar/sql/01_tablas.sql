-- Archivo: sql/01_tablas.sql
-- Función general: crea la base de datos del proyecto y todas sus tablas.
-- Se debe importar PRIMERO, antes de 02_inserts.sql y 03_procedimientos.sql.
-- Este script borra la BD si ya existe (DROP DATABASE) para empezar limpio.

-- Configura la codificación de caracteres para esta sesión a UTF-8 completo.
-- utf8mb4 permite tildes, ñ, emojis y otros caracteres especiales.
SET NAMES utf8mb4;

-- Elimina la base de datos "estudiar" si ya existe.
-- CUIDADO: esto borra todos los datos que tuviera.
DROP DATABASE IF EXISTS estudiar;

-- Crea la base de datos "estudiar".
CREATE DATABASE estudiar;

-- Selecciona la base de datos "estudiar" para que las siguientes tablas se creen dentro de ella.
USE estudiar;

-- =========================
-- TABLA: provincias
-- Guarda provincias/estados con su porcentaje de IVA.
-- =========================
CREATE TABLE provincias (
    id_provincia INT AUTO_INCREMENT PRIMARY KEY, -- ID único, se incrementa solo (1,2,3...)
    nombre VARCHAR(100),                          -- Nombre de la provincia
    iva DECIMAL(5,2)                              -- Porcentaje de IVA (ej: 21.00). DECIMAL(5,2)=5 dígitos total, 2 decimales
);

-- =========================
-- TABLA: localidades_barrios
-- Localidades/barrios dentro de una provincia.
-- =========================
CREATE TABLE localidades_barrios (
    id_localidad INT AUTO_INCREMENT PRIMARY KEY,  -- ID único de localidad
    nombre VARCHAR(100),                          -- Nombre de la localidad/barrio
    poblacion INT,                                -- Cantidad de habitantes
    codigo_postal VARCHAR(20),                    -- Código postal
    id_provincia INT,                             -- FK: a qué provincia pertenece
    FOREIGN KEY (id_provincia) REFERENCES provincias(id_provincia) -- Relación con provincias
);

-- =========================
-- TABLA: calle
-- Direcciones/calles dentro de una localidad.
-- =========================
CREATE TABLE calle (
    id_calle INT AUTO_INCREMENT PRIMARY KEY,     -- ID único de calle
    nombre VARCHAR(100),                          -- Nombre de la calle
    altura INT,                                   -- Número/altura
    descripcion VARCHAR(255),                     -- Descripción adicional
    id_localidad INT,                             -- FK: localidad a la que pertenece
    FOREIGN KEY (id_localidad) REFERENCES localidades_barrios(id_localidad)
);

-- =========================
-- TABLA: sucursales
-- Sucursales/empresas que pueden iniciar sesión en el panel empresa.
-- =========================
CREATE TABLE sucursales (
    id_sucursal INT AUTO_INCREMENT PRIMARY KEY,   -- ID único de sucursal
    nombre VARCHAR(100),                          -- Nombre de la sucursal
    id_calle INT,                                 -- FK: dirección
    usuario VARCHAR(50),                          -- Usuario para login de empresa
    contrasenia VARCHAR(255),                     -- Contraseña (texto plano en esta versión simple)
    cude VARCHAR(50),                             -- Código identificador
    correo VARCHAR(100),                          -- Correo de contacto
    telefono VARCHAR(50),                         -- Teléfono
    FOREIGN KEY (id_calle) REFERENCES calle(id_calle)
);

-- =========================
-- TABLA: proveedores
-- Proveedores de productos.
-- =========================
CREATE TABLE proveedores (
    id_proveedor INT AUTO_INCREMENT PRIMARY KEY,  -- ID único de proveedor
    nombre VARCHAR(100),                          -- Nombre del proveedor
    id_calle INT,                                 -- FK: dirección (puede ser NULL)
    correo VARCHAR(100),                          -- Correo
    FOREIGN KEY (id_calle) REFERENCES calle(id_calle)
);

-- =========================
-- TABLA: clientes
-- Clientes que se registran y compran en la tienda.
-- =========================
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,    -- ID único de cliente
    nombre VARCHAR(100),                          -- Nombre
    apellido VARCHAR(100),                        -- Apellido
    dni VARCHAR(20),                              -- DNI/documento
    id_calle INT,                                 -- FK: dirección (puede ser NULL)
    correo VARCHAR(100),                          -- Correo/usuario usado para login
    contrasenia VARCHAR(255),                     -- Contraseña
    FOREIGN KEY (id_calle) REFERENCES calle(id_calle)
);

-- =========================
-- TABLA: categoria
-- Categorías principales de productos (Guitarras, Pianos, etc.).
-- =========================
CREATE TABLE categoria (
    id_categoria INT PRIMARY KEY,                 -- ID de categoría (se define manualmente, no AUTO_INCREMENT)
    nombre VARCHAR(100),                          -- Nombre de la categoría
    cant_subcategorias INT                        -- Cantidad de subcategorías (dato informativo)
);

-- =========================
-- TABLA: subcategoria
-- Subcategorías dentro de una categoría (ej: Eléctricas dentro de Guitarras).
-- =========================
CREATE TABLE subcategoria (
    id_subcategoria INT AUTO_INCREMENT PRIMARY KEY, -- ID único
    nombre VARCHAR(100),                            -- Nombre de subcategoría
    id_categoria INT,                               -- FK: categoría padre
    FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
);

-- =========================
-- TABLA: marcas
-- Marcas de productos (Yamaha, Fender, etc.).
-- =========================
CREATE TABLE marcas (
    id_marca INT AUTO_INCREMENT PRIMARY KEY,      -- ID único
    nombre VARCHAR(100)                           -- Nombre de la marca
);

-- =========================
-- TABLA: artista
-- Artistas asociados a productos (opcional).
-- =========================
CREATE TABLE artista (
    id_artista INT AUTO_INCREMENT PRIMARY KEY,    -- ID único
    nombre VARCHAR(100),                          -- Nombre del artista
    genero_principal VARCHAR(50),                 -- Género musical
    ruam VARCHAR(50)                              -- Código/identificador adicional
);

-- =========================
-- TABLA: productos
-- Tabla principal del catálogo. Guarda productos con stock e imagen.
-- =========================
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,   -- ID único de producto
    modelo VARCHAR(100),                          -- Nombre/modelo del producto
    codigo VARCHAR(50),                           -- Código interno/SKU
    descripcion VARCHAR(255),                     -- Descripción
    precio_venta DECIMAL(10,2),                   -- Precio de venta (10 dígitos, 2 decimales)
    stock INT NOT NULL DEFAULT 0,                 -- Stock disponible; NOT NULL, por defecto 0
    id_subcategoria INT,                          -- FK: subcategoría
    id_marca INT,                                 -- FK: marca (puede ser NULL)
    id_artista INT,                               -- FK: artista (puede ser NULL)
    id_proveedor INT,                             -- FK: proveedor (puede ser NULL)
    imagen_directorio VARCHAR(255),               -- Ruta de imagen, ej: archivos/1.jpg
    FOREIGN KEY (id_subcategoria) REFERENCES subcategoria(id_subcategoria),
    FOREIGN KEY (id_marca) REFERENCES marcas(id_marca),
    FOREIGN KEY (id_artista) REFERENCES artista(id_artista),
    FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor)
);

-- =========================
-- TABLA: inventario
-- Stock por sucursal/producto (modelo adicional al stock en productos).
-- =========================
CREATE TABLE inventario (
    id_inventario INT AUTO_INCREMENT PRIMARY KEY, -- ID único
    id_producto INT,                              -- FK: producto
    cantidad INT,                                 -- Cantidad en esta sucursal
    id_sucursal INT,                              -- FK: sucursal
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE, -- Si se borra producto, borra inventario
    FOREIGN KEY (id_sucursal) REFERENCES sucursales(id_sucursal)
);

-- =========================
-- TABLA: historial_precios
-- Registra cambios de precio de productos.
-- =========================
CREATE TABLE historial_precios (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,  -- ID único
    id_producto INT,                              -- FK: producto
    precio_anterior DECIMAL(10,2),                -- Precio antes del cambio
    fecha_cambio DATE,                            -- Fecha del cambio
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE
);

-- =========================
-- TABLA: formas_pago
-- Métodos/formas de pago (Efectivo, Tarjeta, etc.).
-- =========================
CREATE TABLE formas_pago (
    id_forma INT AUTO_INCREMENT PRIMARY KEY,      -- ID único
    forma VARCHAR(50),                            -- Nombre de la forma de pago
    proveedora VARCHAR(100)                       -- Proveedora/procesador
);

-- =========================
-- TABLA: puestos
-- Puestos de trabajo de empleados.
-- =========================
CREATE TABLE puestos (
    id_puesto INT AUTO_INCREMENT PRIMARY KEY,     -- ID único
    nombre VARCHAR(100),                          -- Nombre del puesto
    sueldo DECIMAL(10,2)                          -- Sueldo
);

-- =========================
-- TABLA: empleados
-- Empleados de sucursales.
-- =========================
CREATE TABLE empleados (
    id_empleado INT AUTO_INCREMENT PRIMARY KEY,   -- ID único
    nombre VARCHAR(100),                          -- Nombre
    apellido VARCHAR(100),                        -- Apellido
    id_sucursal INT,                              -- FK: sucursal donde trabaja
    id_puesto INT,                                -- FK: puesto
    FOREIGN KEY (id_sucursal) REFERENCES sucursales(id_sucursal),
    FOREIGN KEY (id_puesto) REFERENCES puestos(id_puesto)
);

-- =========================
-- TABLA: ventas
-- Registra cada venta realizada. Se relaciona con cliente, producto, forma de pago, etc.
-- =========================
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,      -- ID único de venta
    id_sucursal INT,                              -- FK: sucursal (se usa 1 por defecto)
    id_cliente INT,                               -- FK: cliente que compró
    id_forma INT,                                 -- FK: forma de pago
    fecha DATE,                                   -- Fecha de la venta
    tipo VARCHAR(20),                             -- Tipo de operación (ej: 'compra')
    id_empleado INT,                              -- FK: empleado (puede ser NULL)
    id_producto INT,                              -- FK: producto vendido
    cantidad INT,                                 -- Cantidad vendida
    precio_total DECIMAL(10,2),                   -- Total = precio * cantidad
    FOREIGN KEY (id_sucursal) REFERENCES sucursales(id_sucursal),
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_forma) REFERENCES formas_pago(id_forma),
    FOREIGN KEY (id_empleado) REFERENCES empleados(id_empleado),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE
);
