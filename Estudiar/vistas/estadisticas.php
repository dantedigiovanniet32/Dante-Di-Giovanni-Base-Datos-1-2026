<?php
// Archivo: vistas/estadisticas.php
// Función general: muestra estadísticas para la empresa (ventas, recaudado, productos, clientes).
// Obtiene los datos llamando al SP sp_estadisticas().

// Llama al procedimiento almacenado que devuelve totales.
$consulta = $conexion->query("call sp_estadisticas()");
// Convierte la fila resultado en objeto; si no hay consulta, usa null.
$datos = $consulta ? $consulta->fetch_object() : null;
// Libera el resultado del CALL.
if ($consulta) {
    $conexion->next_result();
}
?>

<h2 class="h4 mb-3">Estadisticas</h2> <!-- Título -->

<div class="row g-3"> <!-- Fila Bootstrap con espacio entre columnas -->
    <div class="col-6 col-lg-3"> <!-- Tarjeta responsive -->
        <div class="card text-center">
            <div class="card-body">
                <p class="text-muted small mb-1">Ventas</p> <!-- Etiqueta -->
                <h3 class="h4 mb-0"><?= $datos ? $datos->total_ventas : 0 ?></h3> <!-- Valor -->
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <p class="text-muted small mb-1">Recaudado</p>
                <!-- Muestra total recaudado; si no hay datos muestra 0 -->
                <h3 class="h4 mb-0">$ <?= $datos ? $datos->total_recaudado : "0" ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <p class="text-muted small mb-1">Productos</p>
                <h3 class="h4 mb-0"><?= $datos ? $datos->total_productos : 0 ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <p class="text-muted small mb-1">Clientes</p>
                <h3 class="h4 mb-0"><?= $datos ? $datos->total_clientes : 0 ?></h3>
            </div>
        </div>
    </div>
</div>