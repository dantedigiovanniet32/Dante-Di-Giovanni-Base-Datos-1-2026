<?php
// Archivo: vistas/producto.php
// Función general: muestra el detalle de un producto seleccionado desde la tienda.
// Recibe el id por GET (?id=...) y consulta el producto con sp_obtener_producto.

// Obtiene el ID del producto desde la URL.
$id = $_GET['id'];
// Llama al SP para obtener los datos del producto.
$res = $conexion->query("call sp_obtener_producto($id)");
// Convierte el resultado a objeto; si no hay resultado, queda null.
$producto = $res ? $res->fetch_object() : null;
// Libera el resultado del CALL.
$conexion->next_result();
?>

<?php if (!$producto) { ?>
    <!-- Si no se encontró el producto, muestra aviso -->
    <div class="alert alert-warning">Producto no encontrado</div>
    <a href="index.php?vista=tienda&modo=usuario" class="btn btn-outline-secondary">Volver a la tienda</a>
<?php } else { ?>
    <!-- Botón para volver al catálogo -->
    <div class="mb-3">
        <a href="index.php?vista=tienda&modo=usuario" class="btn btn-outline-secondary btn-sm">Volver a la tienda</a>
    </div>

    <!-- Tarjeta con el detalle del producto -->
    <div class="card">
        <div class="row g-0"> <!-- Fila sin gutters para pegar imagen y contenido -->
            <div class="col-md-5"> <!-- Columna de imagen -->
                <!-- ratio-1x1 hace que la imagen sea cuadrada -->
                <div class="ratio ratio-1x1 bg-white border-end">
                    <img src="<?= $producto->imagen_directorio ?>" class="w-100 h-100 object-fit-cover" alt="<?= $producto->modelo ?>">
                </div>
            </div>
            <div class="col-md-7"> <!-- Columna de información -->
                <div class="card-body">
                    <!-- Categoría y subcategoría -->
                    <p class="text-muted small mb-1"><?= $producto->categoria ?> | <?= $producto->subcategoria ?></p>
                    <!-- Nombre/modelo del producto -->
                    <h2 class="h4 mb-2"><?= $producto->modelo ?></h2>
                    <!-- Código interno -->
                    <p class="text-muted mb-2">Codigo: <?= $producto->codigo ?></p>
                    <!-- Marca y proveedor -->
                    <p class="mb-2">Marca: <?= $producto->marca ?></p>
                    <p class="mb-2">Proveedor: <?= $producto->proveedor ?></p>
                    <!-- Descripción -->
                    <p class="mb-3"><?= $producto->descripcion ?></p>
                    <!-- Precio de venta -->
                    <p class="h4 mb-2">$ <?= $producto->precio_venta ?></p>
                    <!-- Stock disponible -->
                    <p class="mb-3">Stock disponible: <?= $producto->stock ?></p>

                    <?php if ($producto->stock > 0) { ?>
                        <!-- Si hay stock, permite añadir al carrito. volver=producto hace que regrese al detalle -->
                        <a href="index.php?add=<?= $producto->id_producto ?>&modo=usuario&volver=producto" class="btn btn-primary">Añadir al carrito</a>
                    <?php } else { ?>
                        <!-- Si no hay stock, muestra botón deshabilitado -->
                        <button class="btn btn-secondary" disabled>Sin stock</button>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
