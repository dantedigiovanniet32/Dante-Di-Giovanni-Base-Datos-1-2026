<?php
// Archivo: vistas/mis_compras.php
// Función general: muestra las compras del cliente logueado.
// Si no hay cliente en sesión, pide iniciar sesión.

// Verifica si NO hay cliente logueado.
if (!($_SESSION['cliente_id'] ?? '')) {
    // Muestra aviso y botón para ir al login.
    echo "<div class='alert alert-warning'>Debes ingresar para ver tus compras</div>";
    echo "<a href='index.php?vista=login&modo=usuario&volver=mis_compras' class='btn btn-primary'>Ingresar</a>";
} else {
    // Si hay cliente logueado, consulta sus ventas/compras.
    $consulta = $conexion->query("call sp_listar_ventas_cliente(" . ($_SESSION['cliente_id'] ?? '') . ")");
    $ventas = []; // Arreglo para guardar compras.
    // Recorre el resultado y guarda cada fila.
    while ($dato = $consulta->fetch_object()) {
        $ventas[] = $dato;
    }
    $conexion->next_result(); // Libera resultado del CALL.
    ?>
    <h2 class="h4 mb-3">Mis compras</h2> <!-- Título -->
    <?php if ($ventas) { ?> <!-- Si hay compras, muestra tabla -->
        <table class="table table-hover">
            <thead class="bg-dark text-white">
                <tr>
                    <th>Id</th>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Codigo</th>
                    <th>Cantidad</th>
                    <th>Total</th>
                    <th>Metodo de pago</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $venta) { ?> <!-- Recorre compras -->
                    <tr>
                        <td><?= $venta->id_venta ?></td>
                        <td><?= $venta->fecha ?></td>
                        <td><?= $venta->modelo ?></td>
                        <td><?= $venta->codigo ?></td>
                        <td><?= $venta->cantidad ?></td>
                        <td>$ <?= $venta->total ?></td>
                        <td><?= $venta->metodo_pago ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
<?php } ?>