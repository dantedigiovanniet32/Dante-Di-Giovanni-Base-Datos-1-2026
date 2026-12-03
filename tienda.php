<?php
$sub = $_GET['sub'] ?? 0;
$q = $_GET['q'] ?? "";

$consulta = $conexion->query("call sp_listar_categorias()");
$categorias = [];
while ($dato = $consulta->fetch_object()) {
    $categorias[] = $dato;
}
$conexion->next_result();

$consulta = $conexion->query("call sp_listar_subcategorias()");
$subcategorias = [];
while ($dato = $consulta->fetch_object()) {
    $subcategorias[] = $dato;
}
$conexion->next_result();

$consulta = $conexion->query("call sp_listar_productos($sub,'$q')");
$productos = [];
while ($dato = $consulta->fetch_object()) {
    $productos[] = $dato;
}
$conexion->next_result();

$titulo = "todos los productos";
foreach ($subcategorias as $subcategoria) {
    if ($sub == $subcategoria->id_subcategoria) {
        $titulo = $subcategoria->nombre;
    }
}
if ($q != "" && $sub == 0) {
    $titulo = "Resultados para " . ($_GET['q'] ?? "");
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-3 barra-categorias">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuCategorias" aria-controls="menuCategorias" aria-expanded="false" aria-label="Categorias">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuCategorias">
            <ul class="navbar-nav flex-row flex-wrap gap-3">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="index.php?vista=tienda&modo=usuario">Todos</a>
                </li>
                <?php foreach ($categorias as $categoria) { ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $categoria->nombre ?>
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach ($subcategorias as $subcategoria) { ?>
                                <?php if ($subcategoria->id_categoria == $categoria->id_categoria) { ?>
                                    <li>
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

<form method="get" class="d-flex gap-2 mb-4" role="search">
    <input type="hidden" name="vista" value="tienda">
    <input type="hidden" name="modo" value="usuario">
    <input class="form-control" type="search" name="q" value="<?= $_GET['q'] ?? "" ?>" placeholder="Buscar por modelo o codigo" aria-label="Buscar">
    <button class="btn btn-dark" type="submit">Buscar</button>
</form>




<div class="row g-4">
    <?php foreach ($productos as $producto) { ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100">
                <a href="index.php?vista=producto&id=<?= $producto->id_producto ?>&modo=usuario" class="text-decoration-none text-dark">
                    <div class="ratio ratio-1x1">
                        <img src="<?= $producto->imagen_directorio ?>" class="card-img-top w-100 h-100" style="object-fit:cover;" alt="<?= $producto->modelo ?>">
                    </div>
                </a>
                <div class="card-body d-flex flex-column">
                    <p class="text-muted small mb-1"><?= $producto->marca ?> | <?= $producto->subcategoria ?></p>
                    <a href="index.php?vista=producto&id=<?= $producto->id_producto ?>&modo=usuario" class="text-decoration-none text-dark">
                        <h3 class="h6 card-title"><?= $producto->modelo ?></h3>
                    </a>
                    <p class="text-muted small mb-1"><?= $producto->codigo ?></p>
                    <p class="fw-bold fs-5 mb-1">$ <?= $producto->precio_venta ?></p>
                    <div class="mt-auto">
                        <?php if ($producto->stock > 0) { ?>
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
