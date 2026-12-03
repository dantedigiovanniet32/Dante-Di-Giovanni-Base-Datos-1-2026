<?php
// Archivo: vistas/tienda.php
// Función general: muestra el catálogo de productos para el usuario.
// Permite filtrar por subcategoría, buscar por texto, y navegar al detalle o agregar al carrito.

// Lee parámetros GET: subcategoría seleccionada y texto de búsqueda.
$sub = $_GET['sub'] ?? 0;  // 0 = sin filtro de subcategoría
$q = $_GET['q'] ?? "";      // texto de búsqueda

// 1) Carga categorías para el menú desplegable.
$consulta = $conexion->query("call sp_listar_categorias()");
$categorias = [];
while ($dato = $consulta->fetch_object()) {
    $categorias[] = $dato;
}
$conexion->next_result(); // Siempre liberar después de CALL.

// 2) Carga subcategorías para los dropdowns del menú.
$consulta = $conexion->query("call sp_listar_subcategorias()");
$subcategorias = [];
while ($dato = $consulta->fetch_object()) {
    $subcategorias[] = $dato;
}
$conexion->next_result();

// 3) Carga productos filtrados por subcategoría y búsqueda.
$consulta = $conexion->query("call sp_listar_productos($sub,'$q')");
$productos = [];
while ($dato = $consulta->fetch_object()) {
    $productos[] = $dato;
}
$conexion->next_result();

// 4) Calcula el título según filtro actual (se calcula pero no se muestra en esta versión simplificada).
$titulo = "todos los productos";
foreach ($subcategorias as $subcategoria) {
    // Si la subcategoría actual coincide con el filtro, usa su nombre.
    if ($sub == $subcategoria->id_subcategoria) {
        $titulo = $subcategoria->nombre;
    }
}
// Si hay búsqueda y no hay subcategoría seleccionada, muestra texto de resultados.
if ($q != "" && $sub == 0) {
    $titulo = "Resultados para " . ($_GET['q'] ?? "");
}
?>

<!-- Barra de categorías/subcategorías -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-3 barra-categorias">
    <div class="container-fluid">
        <!-- Botón para colapsar menú en móvil -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuCategorias" aria-controls="menuCategorias" aria-expanded="false" aria-label="Categorias">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuCategorias">
            <ul class="navbar-nav flex-row flex-wrap gap-3">
                <li class="nav-item">
                    <!-- Enlace para ver todos los productos -->
                    <a class="nav-link fw-bold" href="index.php?vista=tienda&modo=usuario">Todos</a>
                </li>
                <?php foreach ($categorias as $categoria) { ?>
                    <!-- Cada categoría es un dropdown con sus subcategorías -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $categoria->nombre ?>
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach ($subcategorias as $subcategoria) { ?>
                                <!-- Muestra solo subcategorías que pertenecen a esta categoría -->
                                <?php if ($subcategoria->id_categoria == $categoria->id_categoria) { ?>
                                    <li>
                                        <!-- Enlace filtra por id_subcategoria -->
                                        <a class="dropdown-item" href="index.php?vista=tienda&modo=usuario&sub=<?= $subcategoria->id_subcategoria ?>">
                                            <?= $subcategoria->nombre ?>
                                        </a>
                                    </li>
                                <?php } ?>
                            <?php } ?>
                        </ul>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Formulario de búsqueda: usa GET para que los filtros queden en la URL -->
<form method="get" class="d-flex gap-2 mb-4" role="search">
    <!-- Campos ocultos para mantener vista y modo al buscar -->
    <input type="hidden" name="vista" value="tienda">
    <input type="hidden" name="modo" value="usuario">
    <!-- Input de búsqueda; mantiene el valor buscado -->
    <input class="form-control" type="search" name="q" value="<?= $_GET['q'] ?? "" ?>" placeholder="Buscar por modelo o codigo" aria-label="Buscar">
    <button class="btn btn-dark" type="submit">Buscar</button>
</form>

<!-- Grilla de productos -->
<div class="row g-4">
    <?php foreach ($productos as $producto) { ?>
        <!-- Columna responsive: 1 en xs, 2 en sm, 3 en md, 4 en lg -->
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100"> <!-- h-100 hace que todas las cards tengan misma altura -->
                <!-- Imagen clickeable que lleva al detalle del producto -->
                <a href="index.php?vista=producto&id=<?= $producto->id_producto ?>&modo=usuario" class="text-decoration-none text-dark">
                    <div class="ratio ratio-1x1"> <!-- Cuadrado 1:1 -->
                        <img src="<?= $producto->imagen_directorio ?>" class="card-img-top w-100 h-100" style="object-fit:cover;" alt="<?= $producto->modelo ?>">
                    </div>
                </a>
                <div class="card-body d-flex flex-column"> <!-- flex-column para empujar botón al fondo -->
                    <!-- Marca y subcategoría -->
                    <p class="text-muted small mb-1"><?= $producto->marca ?> | <?= $producto->subcategoria ?></p>
                    <!-- Nombre del producto, también enlaza al detalle -->
                    <a href="index.php?vista=producto&id=<?= $producto->id_producto ?>&modo=usuario" class="text-decoration-none text-dark">
                        <h3 class="h6 card-title"><?= $producto->modelo ?></h3>
                    </a>
                    <!-- Código -->
                    <p class="text-muted small mb-1"><?= $producto->codigo ?></p>
                    <!-- Precio -->
                    <p class="fw-bold fs-5 mb-1">$ <?= $producto->precio_venta ?></p>
                    <!-- Zona inferior de la card: botón agregar o sin stock -->
                    <div class="mt-auto"> <!-- mt-auto empuja este bloque al final -->
                        <?php if ($producto->stock > 0) { ?>
                            <!-- Enlace que dispara acción add en controlador/carrito.php -->
                            <a href="index.php?add=<?= $producto->id_producto ?>&modo=usuario" class="btn btn-primary btn-sm w-100">Añadir al carrito</a>
                        <?php } else { ?>
                            <button class="btn btn-secondary btn-sm w-100" disabled>Sin stock</button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
