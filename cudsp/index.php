<?php
include "modelo/conexion.php";
include "controlador/eliminar_producto.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>crud con store procedures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid row">

    <div class="col-4 p-3">
        <h3 class="text-center">registro de productos</h3>

        <?php include "controlador/registro_producto.php"; ?>
        <?php if(isset($mensaje)){ echo $mensaje; } ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">nombre</label>
                <input type="text" class="form-control" name="nombre">
            </div>
            <div class="mb-3">
                <label class="form-label">precio</label>
                <input type="text" class="form-control" name="precio">
            </div>
            <div class="mb-3">
                <label class="form-label">cantidad</label>
                <input type="text" class="form-control" name="cantidad">
            </div>
            <div class="mb-3">
                <label class="form-label">descripcion</label>
                <input type="text" class="form-control" name="descripcion">
            </div>
            <button type="submit" class="btn btn-primary" name="btn_registrar" value="ok">registrar</button>
        </form>
    </div>

    <div class="col-8 p-3">
        <table class="table">
            <thead class="bg-info">
                <tr>
                    <th>id</th>
                    <th>nombre</th>
                    <th>precio</th>
                    <th>cantidad</th>
                    <th>descripcion</th>
                    <th></th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = $conexion->query("call sp_listar_productos()");
                while($datos = $sql->fetch_object()){
                ?>
                <tr>
                    <td><?= $datos->id_producto ?></td>
                    <td><?= $datos->nombre ?></td>
                    <td><?= $datos->precio ?></td>
                    <td><?= $datos->cantidad ?></td>
                    <td><?= $datos->descripcion ?></td>
                    <td>
                        <a href="modificar_producto.php?id=<?= $datos->id_producto ?>" class="btn btn-sm btn-warning">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                    </td>
                    <td>
                        <a href="index.php?id=<?= $datos->id_producto ?>" class="btn btn-sm btn-danger">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php } ?>
                <?php $conexion->next_result(); ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
