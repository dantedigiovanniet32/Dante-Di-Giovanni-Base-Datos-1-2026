<?php
if (!($_SESSION['cliente_id'] ?? '')) {
    echo "<div class='alert alert-warning'>Debes ingresar para ver tus compras</div>";
    echo "<a href='index.php?vista=login&modo=usuario&volver=mis_compras' class='btn btn-primary'>Ingresar</a>";
} else {
    $consulta = $conexion->query("call sp_listar_ventas_cliente(" . ($_SESSION['cliente_id'] ?? '') . ")");
    $ventas = [];
    while ($dato = $consulta->fetch_object()) {
        $ventas[] = $dato;
    }
    $conexion->next_result();
    ?>
    <h2 class="h4 mb-3">Mis compras</h2>
    <?php if ($ventas) { ?>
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
                <?php foreach ($ventas as $venta) { ?>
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
