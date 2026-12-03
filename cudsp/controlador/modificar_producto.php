<?php
if(isset($_POST['btn_modificar'])){
    if(!empty($_POST['nombre']) && !empty($_POST['precio']) && !empty($_POST['cantidad']) && !empty($_POST['descripcion'])){
        $id = (int)$_POST['id'];
        $nombre = $_POST['nombre'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];
        $descripcion = $_POST['descripcion'];

        $sql = $conexion->query("call sp_actualizar_producto($id,'$nombre','$precio','$cantidad','$descripcion')");
        $conexion->next_result();

        if($sql == 1){
            header("location: index.php");
        }else{
            $mensaje = "<div class='alert alert-danger'>error al modificar producto</div>";
        }
    }else{
        $mensaje = "<div class='alert alert-warning'>campos vacios</div>";
    }
}
?>
