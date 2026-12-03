<?php
// Archivo: index.php
// Función general: es el archivo principal del proyecto.
// Se encarga de:
// 1) iniciar sesión,
// 2) conectar a la base de datos,
// 3) cargar los controladores que procesan formularios/acciones,
// 4) definir qué vista mostrar,
// 5) incluir el navbar y la vista seleccionada dentro de la plantilla HTML.

// Inicia o reanuda la sesión PHP.
// Las sesiones permiten guardar datos entre páginas/recargas, como usuario logueado, carrito y mensajes.
session_start();

// Incluye el archivo de conexión a la base de datos.
// Después de esta línea existe la variable $conexion para hacer consultas MySQL.
include "conexion.php";

// Incluye el controlador de clientes: registro, login y salir de cliente.
include "controlador/cliente.php";
// Incluye el controlador del carrito: agregar, actualizar, quitar, vaciar y comprar.
include "controlador/carrito.php";
// Incluye el controlador de empresa: login y salir de empresa.
include "controlador/empresa.php";
// Incluye el controlador de productos: registrar, actualizar y eliminar productos (gestión empresa).
include "controlador/producto.php";

// Si no existe el carrito en sesión, lo crea como arreglo vacío.
// El carrito se guarda como: [id_producto => cantidad].
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Toma el mensaje guardado en sesión (si hay).
// Se usa ?? "" para que, si no existe, no tire warning y quede vacío.
$mensaje = $_SESSION['mensaje'] ?? "";
// Elimina el mensaje de sesión para que se muestre solo una vez (mensaje flash).
unset($_SESSION['mensaje']);

// Determina el modo actual: "empresa" o "usuario".
// Si viene modo=empresa en la URL, usa empresa; si no, usa usuario.
$modo = $_GET['modo'] ?? "usuario";
$modo = ($modo == "empresa") ? "empresa" : "usuario";

// Determina qué vista cargar.
// Si viene ?vista=... en la URL, usa esa.
// Si no viene, usa "estadisticas" en modo empresa o "tienda" en modo usuario.
$vista = $_GET['vista'] ?? ($modo == "empresa" ? "estadisticas" : "tienda");

// Lista de vistas privadas que solo puede ver la empresa logueada.
$privadas = ["estadisticas", "gestion", "ventas"];
// Si la vista pedida es privada y no hay empresa logueada en sesión,
// redirige lógicamente a la vista de login de empresa.
if (($vista == "estadisticas" || $vista == "gestion" || $vista == "ventas") && !($_SESSION['empresa_id'] ?? 0)) {
    $vista = "empresa_login";
}
?>
<!DOCTYPE html> <!-- Indica que el documento es HTML5 -->
<html lang="es"> <!-- Idioma principal del documento: español -->
<head>
    <meta charset="utf-8"> <!-- Codificación de caracteres UTF-8 -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Hace la página responsive en móviles -->
    <title>Tienda estudiar</title> <!-- Título que aparece en la pestaña del navegador -->
    <!-- Carga Bootstrap 5.2.3 desde CDN para estilos y componentes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Carga Font Awesome desde CDN para íconos (si se usan) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        /* Estilo pequeño: al pasar el mouse por una categoría, muestra el dropdown */
        .barra-categorias .nav-item:hover > .dropdown-menu { display: block; margin-top: 0; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?> <!-- Inserta la barra de navegación superior -->

<div class="container-fluid p-3"> <!-- Contenedor principal con padding -->
    <?php if ($mensaje != "") { echo $mensaje; } ?> <!-- Si hay mensaje flash, lo muestra -->
    <?php include "vistas/$vista.php"; ?> <!-- Carga la vista solicitada desde la carpeta vistas -->
</div>

<!-- Carga el JavaScript de Bootstrap (necesario para modales, dropdowns, navbar colapsable, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>