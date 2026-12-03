<?php
// Archivo: vistas/carrito.php
// Función general: muestra el carrito de compras del usuario.
// Lista los productos agregados en sesión, permite cambiar cantidades, quitar, vaciar y comprar.
// El carrito real se guarda en $_SESSION['carrito'] como [id_producto => cantidad].

// 1) Obtiene todos los productos desde BD para tener datos actualizados (precio, stock, imagen, etc.).
$consulta = $conexion->query("call sp_listar_productos(0,'')");
// Arreglo asociativo: clave = id_producto, valor = objeto producto.
$productos = [];
while ($dato = $consulta->fetch_object()) {
    $productos[$dato->id_producto] = $dato;
}
$conexion->next_result(); // Libera resultado del CALL.

// 2) Arma la lista de items del carrito para mostrar en la tabla.
$items = []; // Items que se mostrarán.
$total = 0;  // Total general del carrito.

// Recorre el carrito guardado en sesión.
foreach (($_SESSION['carrito'] ?? []) as $clave => $cantidad) {
    $id = $clave; // ID del producto.

    // Si el producto ya no existe en BD, lo saltea.
    if (!isset($productos[$id])) {
        continue;
    }

    $producto = $productos[$id]; // Objeto producto de la BD.
    $cantidad = $cantidad;       // Cantidad en carrito.

    // Si la cantidad en carrito supera el stock actual, se ajusta.
    if ($cantidad > $producto->stock) {
        $cantidad = $producto->stock;
        // Si todavía hay stock, actualiza la sesión; si no, lo quita.
        if ($cantidad > 0) {
            $_SESSION['carrito'][$id] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$id]);
            continue; // No agrega este item a la lista visible.
        }
    }

    // Calcula subtotal de este producto: precio * cantidad.
    $subtotal = $producto->precio_venta * $cantidad;
    // Acumula el total general.
    $total += $subtotal;
    // Agrega el item al arreglo para renderizar la tabla.
    $items[] = ["producto" => $producto, "cantidad" => $cantidad, "subtotal" => $subtotal];
}
?>

<!-- Encabezado del carrito con botón para vaciar -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 mb-0">Carrito</h2>
    <?php if ($items) { ?> <!-- Solo muestra "Vaciar carrito" si hay items -->
        <a href="index.php?vista=carrito&modo=usuario&vaciar=1" class="btn btn-outline-secondary btn-sm">Vaciar carrito</a>
    <?php } ?>
</div>

<?php if ($items) { ?> <!-- Si hay productos en el carrito, muestra la tabla -->
    <table class="table table-hover align-middle">
        <thead class="bg-dark text-white">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th></th> <!-- Columna para botón quitar -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item) { ?> <!-- Recorre cada item del carrito -->
                <tr>
                    <td>
                        <!-- Imagen y datos básicos del producto -->
                        <div class="d-flex align-items-center gap-2">
                            <div class="ratio ratio-1x1" style="width:56px;">
                                <img src="<?= $item['producto']->imagen_directorio ?>" class="w-100 h-100 object-fit-cover rounded border" alt="<?= $item['producto']->modelo ?>">
                            </div>
                            <div>
                                <div><?= $item['producto']->modelo ?></div>
                                <small class="text-muted"><?= $item['producto']->codigo ?></small>
                            </div>
                        </div>
                    </td>
                    <td>$ <?= $item['producto']->precio_venta ?></td> <!-- Precio unitario -->
                    <td><?= $item['producto']->stock ?></td> <!-- Stock disponible -->
                    <td style="width:180px;">
                        <!-- Formulario para actualizar cantidad de este producto -->
                        <form method="post" class="d-flex gap-2">
                            <!-- ID del producto (oculto) -->
                            <input type="hidden" name="id_producto" value="<?= $item['producto']->id_producto ?>">
                            <!-- Cantidad nueva; min 0, max = stock -->
                            <input type="number" name="cantidad" min="0" max="<?= $item['producto']->stock ?>" value="<?= $item['cantidad'] ?>" class="form-control form-control-sm">
                            <!-- btn_actualizar lo procesa controlador/carrito.php -->
                            <button type="submit" name="btn_actualizar" value="ok" class="btn btn-outline-primary btn-sm">Actualizar</button>
                        </form>
                    </td>
                    <td>$ <?= $item['subtotal'] ?></td> <!-- Subtotal del item -->
                    <td>
                        <!-- Formulario para quitar el producto del carrito -->
                        <form method="post">
                            <input type="hidden" name="id_producto" value="<?= $item['producto']->id_producto ?>">
                            <button type="submit" name="btn_quitar" value="ok" class="btn btn-outline-danger btn-sm">Quitar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Panel de total y compra -->
    <div class="d-flex justify-content-end mb-3">
        <div class="card" style="min-width:320px;">
            <div class="card-body">
                <!-- Muestra el total general -->
                <p class="d-flex justify-content-between mb-3"><span>Total</span><strong>$ <?= $total ?></strong></p>

                <?php if (!($_SESSION['cliente_id'] ?? '')) { ?>
                    <!-- Si no hay cliente logueado, no deja comprar: pide iniciar sesión -->
                    <div class="alert alert-warning py-2 small">Debes ingresar o crear una cuenta para comprar</div>
                    <a href="index.php?vista=login&modo=usuario&volver=carrito" class="btn btn-primary w-100">Ingresar o crear cuenta</a>
                <?php } else { ?>
                    <!-- Si hay cliente logueado, muestra formulario de compra -->
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Metodo de pago</label>
                            <!-- Selección de método de pago; required obliga a elegir uno -->
                            <select name="metodo_pago" class="form-select" required>
                                <option value="">Seleccionar</option>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                            </select>
                        </div>
                        <!-- btn_comprar lo procesa controlador/carrito.php -->
                        <button type="submit" name="btn_comprar" value="ok" class="btn btn-success w-100">Comprar</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?> <!-- Si no hay items, la vista queda vacía (sin mensaje, por simplificación pedida) -->
