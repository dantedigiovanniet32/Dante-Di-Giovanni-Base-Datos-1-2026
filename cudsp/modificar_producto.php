<?php
include "modelo/conexion.php";
include "controlador/modificar_producto.php";

$id = (int)($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>modificar producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid row">

    <div class="col-4 p-3 m-auto">
        <h3 class="text-center">modificar producto</h3>

        <?php if(isset($mensaje)){ echo $mensaje; } ?>

        <?php
        $sql = $conexion->query("select * from productos where id_producto=$id");
        while($datos = $sql->fetch_object()){
        ?>

        <form method="post">
            <input type="hidden" name="id" value="<?= $datos->id_producto ?>">

            <div class="mb-3">
                <label class="form-label">nombre</label>
                <input type="text" class="form-control" name="nombre" value="<?= $datos->nombre ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">precio</label>
                <input type="text" class="form-control" name="precio" value="<?= $datos->precio ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">cantidad</label>
                <input type="text" class="form-control" name="cantidad" value="<?= $datos->cantidad ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">descripcion</label>
                <input type="text" class="form-control" name="descripcion" value="<?= $datos->descripcion ?>">
            </div>

            <button type="submit" class="btn btn-primary" name="btn_modificar" value="ok">modificar</button>
            <a href="index.php" class="btn btn-secondary">volver</a>
        </form>

        <?php } ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

