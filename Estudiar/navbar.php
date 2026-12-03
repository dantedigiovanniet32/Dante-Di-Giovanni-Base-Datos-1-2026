<?php
// Archivo: navbar.php
// Función general: muestra la barra de navegación superior.
// Cambia los enlaces y botones según:
// - $modo: "usuario" o "empresa"
// - $vista: vista actual (para marcar el enlace activo)
// - sesión: si hay cliente o empresa logueada
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3"> <!-- Navbar Bootstrap oscura y grande -->
    <div class="container-fluid"> <!-- Contenedor fluido para ocupar todo el ancho -->
        <!-- Logo/nombre: lleva a la presentación. Mantiene el modo actual en la URL -->
        <a class="navbar-brand fs-4" href="index.php?vista=presentacion&modo=<?= $modo ?>">Tienda Musical</a>

        <!-- Botón hamburguesa para mostrar/ocultar menú en pantallas chicas -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navTienda" aria-controls="navTienda" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span> <!-- Ícono del botón hamburguesa -->
        </button>

        <!-- Contenedor colapsable del menú -->
        <div class="collapse navbar-collapse" id="navTienda">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fs-6"> <!-- Lista de enlaces a la izquierda -->
                <?php if ($modo == "usuario") { ?> <!-- Si estamos en modo usuario -->
                    <li class="nav-item">
                        <!-- Enlace a Tienda; class "active" si la vista actual es tienda -->
                        <a class="nav-link fs-6 <?= $vista == "tienda" ? "active" : "" ?>" href="index.php?vista=tienda&modo=usuario">Tienda</a>
                    </li>
                    <li class="nav-item">
                        <!-- Enlace al carrito -->
                        <a class="nav-link fs-6 <?= $vista == "carrito" ? "active" : "" ?>" href="index.php?vista=carrito&modo=usuario">Carrito</a>
                    </li>
                    <li class="nav-item">
                        <!-- Enlace a las compras del cliente -->
                        <a class="nav-link fs-6 <?= $vista == "mis_compras" ? "active" : "" ?>" href="index.php?vista=mis_compras&modo=usuario">Mis Compras</a>
                    </li>
                <?php } else { ?> <!-- Si estamos en modo empresa -->
                    <li class="nav-item">
                        <!-- Enlace a estadísticas de empresa -->
                        <a class="nav-link fs-6 <?= $vista == "estadisticas" ? "active" : "" ?>" href="index.php?vista=estadisticas&modo=empresa">Estadisticas</a>
                    </li>
                    <li class="nav-item">
                        <!-- Enlace a gestión de productos -->
                        <a class="nav-link fs-6 <?= $vista == "gestion" ? "active" : "" ?>" href="index.php?vista=gestion&modo=empresa">Gestión de Productos</a>
                    </li>
                    <li class="nav-item">
                        <!-- Enlace a ventas -->
                        <a class="nav-link fs-6 <?= $vista == "ventas" ? "active" : "" ?>" href="index.php?vista=ventas&modo=empresa">Ventas</a>
                    </li>
                <?php } ?>
            </ul>

            <div class="d-flex align-items-center gap-2 fs-6"> <!-- Zona derecha: usuario/sesión/modo -->
                <?php if ($modo == "usuario") { ?> <!-- Botones del modo usuario -->
                    <?php if ($_SESSION['cliente_id'] ?? '') { ?> <!-- Si hay cliente logueado -->
                        <!-- Muestra el nombre del cliente -->
                        <span class="navbar-text text-white">Hola, <?= $_SESSION['cliente_nombre'] ?? '' ?></span>
                        <!-- Botón para cerrar sesión de cliente (lo maneja controlador/cliente.php) -->
                        <a class="btn btn-outline-light" href="index.php?salir_cliente=1">Salir</a>
                    <?php } else { ?> <!-- Si no hay cliente logueado -->
                        <!-- Link a la vista de login/registro -->
                        <a class="btn btn-outline-light" href="index.php?vista=login&modo=usuario">Ingresar</a>
                    <?php } ?>

                    <?php $destinoEmpresa = ($_SESSION['empresa_id'] ?? '') ? "estadisticas" : "empresa_login"; ?>
                    <!-- Botón para cambiar a modo empresa. Si ya hay sesión empresa va a estadísticas, si no al login empresa -->
                    <a class="btn btn-light" href="index.php?vista=<?= $destinoEmpresa ?>&modo=empresa">Modo empresa</a>

                <?php } else { ?> <!-- Botones del modo empresa -->
                    <?php if ($_SESSION['empresa_id'] ?? '') { ?> <!-- Si hay empresa logueada -->
                        <!-- Muestra el nombre de la sucursal/empresa -->
                        <span class="navbar-text text-white"><?= $_SESSION['empresa_nombre'] ?? '' ?></span>
                        <!-- Cierra sesión de empresa -->
                        <a class="btn btn-outline-light" href="index.php?salir_empresa=1&modo=empresa">Salir empresa</a>
                    <?php } ?>
                    <!-- Vuelve al modo usuario -->
                    <a class="btn btn-light" href="index.php?vista=tienda&modo=usuario">Modo usuario</a>
                <?php } ?>
            </div>
        </div>
    </div>
</nav>