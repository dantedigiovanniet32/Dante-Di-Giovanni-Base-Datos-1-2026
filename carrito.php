<?php
$consulta = $conexion->query("call sp_listar_productos(0,'')");
$productos = [];
while ($dato = $consulta->fetch_object()) {
    $productos[$dato->id_producto] = $dato;
}
$conexion->next_result();

$items = [];
$total = 0;
foreach (($_SESSION['carrito'] ?? []) as $clave => $cantidad) {
    $id = $clave;
    if (!isset($productos[$id])) {
        continue;
    }
    $producto = $productos[$id];
    $cantidad = $cantidad;
    if ($cantidad > $producto->stock) {
        $cantidad = $producto->stock;
        if ($cantidad > 0) {
            $_SESSION['carrito'][$id] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$id]);
            continue;
        }
    }
    $subtotal = $producto->precio_venta * $cantidad;
    $total += $subtotal;
    $items[] = ["producto" => $producto, "cantidad" => $cantidad, "subtotal" => $subtotal];
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 mb-0">Carrito</h2>
    <?php if ($items) { ?>
        <a href="index.php?vista=carrito&modo=usuario&vaciar=1" class="btn btn-outline-secondary btn-sm">Vaciar carrito</a>
    <?php } ?>
</div>

<?php if ($items) { ?>
    <table class="table table-hover align-middle">
        <thead class="bg-dark text-white">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item) { ?>
                <tr>
                    <td>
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
                    <td>$ <?= $item['producto']->precio_venta ?></td>
                    <td><?= $item['producto']->stock ?></td>
                    <td style="width:180px;">
                        <form method="post" class="d-flex gap-2">
                            <input type="hidden" name="id_producto" value="<?= $item['producto']->id_producto ?>">
                            <input type="number" name="cantidad" min="0" max="<?= $item['producto']->stock ?>" value="<?= $item['cantidad'] ?>" class="form-control form-control-sm">
                            <button type="submit" name="btn_actualizar" value="ok" class="btn btn-outline-primary btn-sm">Actualizar</button>
                        </form>
                    </td>
                    <td>$ <?= $item['subtotal'] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id_producto" value="<?= $item['producto']->id_producto ?>">
                            <button type="submit" name="btn_quitar" value="ok" class="btn btn-outline-danger btn-sm">Quitar</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-end mb-3">
        <div class="card" style="min-width:320px;">
            <div class="card-body">
                <p class="d-flex justify-content-between mb-3"><span>Total</span><strong>$ <?= $total ?></strong></p>
                <?php if (!($_SESSION['cliente_id'] ?? '')) { ?>
                    <div class="alert alert-warning py-2 small">Debes ingresar o crear una cuenta para comprar</div>
                    <a href="index.php?vista=login&modo=usuario&volver=carrito" class="btn btn-primary w-100">Ingresar o crear cuenta</a>
                <?php } else { ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Metodo de pago</label>
                            <select name="metodo_pago" class="form-select" required>
                                <option value="">Seleccionar</option>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                            </select>
                        </div>
                        <button type="submit" name="btn_comprar" value="ok" class="btn btn-success w-100">Comprar</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>
<?php } ?>