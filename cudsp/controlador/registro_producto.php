<?php
if(isset($_POST['btn_registrar'])){
    if(!empty($_POST['nombre']) && !empty($_POST['precio']) && !empty($_POST['cantidad']) && !empty($_POST['descripcion'])){
        $nombre = $_POST['nombre'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];
        $descripcion = $_POST['descripcion'];

        $sql = $conexion->query("call sp_guardar_producto('$nombre','$precio','$cantidad','$descripcion')");
        $conexion->next_result();

        if($sql == 1){
            $mensaje = "<div class='alert alert-success'>producto registrado correctamente</div>";
        }else{
            $mensaje = "<div class='alert alert-danger'>error al registrar producto</div>";
        }
    }else{
        $mensaje = "<div class='alert alert-warning'>alguno de los campos esta vacio</div>";
    }
}
?>
