<?php
// Archivo: vistas/ventas.php
// Función general: muestra el listado de ventas para la empresa.
// Obtiene los datos con el SP sp_listar_ventas().

// Ejecuta el procedimiento almacenado que lista ventas.
$consulta = $conexion->query("call sp_listar_ventas()");
// Arreglo donde se guardarán las ventas.
$ventas = [];
// Recorre cada fila del resultado y la agrega al arreglo como objeto.
while ($dato = $consulta->fetch_object()) {
    $ventas[] = $dato;
}
// Libera el resultado del CALL para poder hacer otras consultas después.
$conexion->next_result();
?>

<h2 class="h4 mb-3">Ventas</h2> <!-- Título de la vista -->

<?php if ($ventas) { ?> <!-- Si hay ventas, muestra la tabla -->
    <table class="table table-hover"> <!-- Tabla Bootstrap con efecto hover -->
        <thead class="bg-dark text-white"> <!-- Encabezado oscuro -->
            <tr>
                <th>Id</th> <!-- ID de la venta -->
                <th>Fecha</th> <!-- Fecha de la venta -->
                <th>Cliente</th> <!-- Nombre del cliente -->
                <th>Producto</th> <!-- Producto vendido -->
                <th>Cantidad</th> <!-- Cantidad vendida -->
                <th>Total</th> <!-- Total de la venta -->
                <th>Forma de pago</th> <!-- Método/forma de pago -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas as $venta) { ?> <!-- Recorre cada venta -->
                <tr>
                    <td><?= $venta->id_venta ?></td> <!-- Muestra id_venta -->
                    <td><?= $venta->fecha ?></td> <!-- Muestra fecha -->
                    <td><?= $venta->cliente . " " . $venta->apellido ?></td> <!-- Cliente nombre+apellido -->
                    <td><?= $venta->modelo ?></td> <!-- Modelo del producto -->
                    <td><?= $venta->cantidad ?></td> <!-- Cantidad -->
                    <td>$ <?= $venta->total ?></td> <!-- Total con signo $ -->
                    <td><?= $venta->forma_pago ?></td> <!-- Forma de pago -->
                </tr>
            <?php } ?>
        </tbody>
    </table>
<?php } ?> <!-- Si no hay ventas, no muestra nada (por simplificación) -->