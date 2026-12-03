<?php
$consulta = $conexion->query("call sp_listar_ventas()");
$ventas = [];
while ($dato = $consulta->fetch_object()) {
    $ventas[] = $dato;
}
$conexion->next_result();
?>

<h2 class="h4 mb-3">Ventas</h2>

<?php if ($ventas) { ?>
    <table class="table table-hover">
        <thead class="bg-dark text-white">
            <tr>
                <th>Id</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Forma de pago</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas as $venta) { ?>
                <tr>
                    <td><?= $venta->id_venta ?></td>
                    <td><?= $venta->fecha ?></td>
                    <td><?= $venta->cliente . " " . $venta->apellido ?></td>
                    <td><?= $venta->modelo ?></td>
                    <td><?= $venta->cantidad ?></td>
                    <td>$ <?= $venta->total ?></td>
                    <td><?= $venta->forma_pago ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?>
