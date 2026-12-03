<?php
session_start();
include "conexion.php";

include "controlador/cliente.php";
include "controlador/carrito.php";
include "controlador/empresa.php";
include "controlador/producto.php";

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$mensaje = $_SESSION['mensaje'] ?? "";
unset($_SESSION['mensaje']);

$modo = $_GET['modo'] ?? "usuario";
$vista = $_GET['vista'] ?? ($modo == "empresa" ? "estadisticas" : "tienda");

if (($vista == "estadisticas" || $vista == "gestion" || $vista == "ventas") && !($_SESSION['empresa_id'] ?? '')) {
    $vista = "empresa_login";
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tienda musical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        .barra-categorias .nav-item:hover > .dropdown-menu { display: block; margin-top: 0; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container-fluid p-3">
    <?php if ($mensaje != "") { echo $mensaje; } ?>
    <?php include "vistas/$vista.php"; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
