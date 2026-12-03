<?php
$consulta = $conexion->query("call sp_estadisticas()");
$datos = $consulta ? $consulta->fetch_object() : null;
if ($consulta) {
    $conexion->next_result();
}
?>

<h2 class="h4 mb-3">Estadisticas</h2>

<div class="row g-3">
    <div class="col-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <p class="text-muted small mb-1">Ventas</p>
                <h3 class="h4 mb-0"><?= $datos ? $datos->total_ventas : 0 ?></h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-center">
            <div class="card-body">
                <p class="text-muted small mb-1">Recaudado</p>
                <h3 class="h4 mb-0">$ <?= $datos ? $datos->total_recaudado : "0,00" ?></h3>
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
