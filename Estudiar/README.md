# Estudiar - Tienda Musical (Versión comentada para estudio)

Esta carpeta es una copia de `TiendaMusical` hecha específicamente para **estudiar** el proyecto.
La diferencia principal es que el código tiene **comentarios detallados** explicando:

- Qué hace cada archivo PHP en general.
- Qué hace cada bloque/estructura (if, foreach, formularios, consultas, etc.).
- Qué hace cada línea o comando importante (sesión, includes, SQL, SP, POST/GET, Bootstrap, etc.).
- Cómo se relacionan los archivos entre sí (index -> controladores -> vistas).

## Cómo usarlo

1. Copiar la carpeta `Estudiar` en `C:\xampp\htdocs\` (ya está ahí si la estás viendo en htdocs).
2. Abrir XAMPP e iniciar **Apache** y **MySQL**.
3. Importar la base de datos en phpMyAdmin en este orden:
   - `sql/01_tablas.sql` (crea la BD `estudiar` y tablas)
   - `sql/02_inserts.sql` (inserta datos)
   - `sql/03_procedimientos.sql` (crea procedimientos almacenados)
4. Abrir en el navegador: `http://localhost/Estudiar/index.php`

## Credenciales demo

- Usuario: `1234` / Contraseña: `1234`
- Empresa: `1234` / Contraseña: `1234`

## Estructura del proyecto

- `index.php`: punto de entrada principal. Inicia sesión, conecta BD, carga controladores, elige vista.
- `conexion.php`: crea la conexión mysqli `$conexion`.
- `navbar.php`: barra de navegación superior.
- `controlador/`: lógica que procesa acciones (login, carrito, CRUD productos).
  - `cliente.php`: registro/login/salir cliente.
  - `empresa.php`: login/salir empresa.
  - `carrito.php`: agregar/actualizar/quitar/vaciar/comprar.
  - `producto.php`: registrar/actualizar/eliminar productos.
- `vistas/`: archivos que muestran HTML/PHP al usuario.
  - `tienda.php`: catálogo con filtros y búsqueda.
  - `producto.php`: detalle de producto.
  - `carrito.php`: carrito y compra.
  - `login.php`: login/registro cliente.
  - `mis_compras.php`: compras del cliente.
  - `empresa_login.php`: login empresa.
  - `estadisticas.php`: estadísticas empresa.
  - `gestion.php`: CRUD de productos empresa.
  - `ventas.php`: listado de ventas empresa.
  - `presentacion.php`: vista en blanco (presentación).
- `sql/`: scripts de base de datos.
- `archivos/`: imágenes de productos (`id.ext`).

## Flujo básico (para estudiar)

1. El navegador pide `index.php`.
2. `index.php` hace `session_start()` y carga `conexion.php`.
3. `index.php` incluye controladores: si hubo un POST/GET de acción, el controlador lo procesa y hace `header("Location: ...")`.
4. `index.php` calcula `$modo` y `$vista`, incluye `navbar.php` y la vista correspondiente.
5. La vista consulta la BD (muchas veces mediante `CALL sp_...`) y muestra HTML.
6. Los formularios envían datos a `index.php` por POST; los controladores los detectan por `isset($_POST['btn_...'])`.

## Notas

- Esta versión es para estudio: tiene muchos comentarios, por eso los archivos son más largos.
- El código está simplificado a propósito (estilo estudiante), no es un ejemplo de seguridad/producción.
- La BD de esta copia se llama `estudiar` para no chocar con `tiendamusical`.
