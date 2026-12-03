<?php
if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    $sql = $conexion->query("call sp_eliminar_producto($id)");
    $conexion->next_result();

    if($sql == 1){
        $mensaje = "<div class='alert alert-success'>producto eliminado correctamente</div>";
    }else{
        $mensaje = "<div class='alert alert-danger'>error al eliminar producto</div>";
    }
}
?>
