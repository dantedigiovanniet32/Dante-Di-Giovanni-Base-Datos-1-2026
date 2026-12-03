<?php
$id = $_GET['id'];
$res = $conexion->query("call sp_obtener_producto($id)");
$producto = $res ? $res->fetch_object() : null;
$conexion->next_result();
?>

<?php if (!$producto) { ?>
    <div class="alert alert-warning">Producto no encontrado</div>
    <a href="index.php?vista=tienda&modo=usuario" class="btn btn-outline-secondary">Volver a la tienda</a>
<?php } else { ?>
    <div class="mb-3">
        <a href="index.php?vista=tienda&modo=usuario" class="btn btn-outline-secondary btn-sm">Volver a la tienda</a>
    </div>
    <div class="card">
        <div class="row g-0">
            <div class="col-md-5">
                <div class="ratio ratio-1x1 bg-white border-end">
                    <img src="<?= $producto->imagen_directorio ?>" class="w-100 h-100 object-fit-cover" alt="<?= $producto->modelo ?>">
                </div>
            </div>
            <div class="col-md-7">
                <div class="card-body">
                    <p class="text-muted small mb-1"><?= $producto->categoria ?> | <?= $producto->subcategoria ?></p>
                    <h2 class="h4 mb-2"><?= $producto->modelo ?></h2>
                    <p class="text-muted mb-2">Codigo: <?= $producto->codigo ?></p>
                    <p class="mb-2">Marca: <?= $producto->marca ?></p>
                    <p class="mb-2">Proveedor: <?= $producto->proveedor ?></p>
                    <p class="mb-3"><?= $producto->descripcion ?></p>
                    <p class="h4 mb-2">$ <?= $producto->precio_venta ?></p>
                    <p class="mb-3">Stock disponible: <?= $producto->stock ?></p>
                    <?php if ($producto->stock > 0) { ?>
                        <a href="index.php?add=<?= $producto->id_producto ?>&modo=usuario&volver=producto" class="btn btn-primary">Añadir al carrito</a>
                    <?php } else { ?>
                        <button class="btn btn-secondary" disabled>Sin stock</button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>