<?php
if (isset($_GET['salir_empresa'])) {
    unset($_SESSION['empresa_id'], $_SESSION['empresa_nombre']);
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Sesion de empresa cerrada</div>";
    header("Location: index.php?vista=tienda&modo=usuario");
    exit;
}

if (isset($_POST['btn_login_empresa'])) {
    $usuario = $_POST['usuario'];
    $contrasenia = $_POST['contrasenia'];

    $sql = $conexion->query("call sp_login_empresa('$usuario','$contrasenia')");
    $datos = $sql ? $sql->fetch_object() : null;
    if ($sql) {
        $conexion->next_result();
    }

    if ($datos) {
        $_SESSION['empresa_id'] = $datos->id_sucursal;
        $_SESSION['empresa_nombre'] = $datos->nombre;
        $_SESSION['mensaje'] = "<div class='alert alert-success'>Sesion de empresa iniciada</div>";
        header("Location: index.php?vista=estadisticas&modo=empresa");
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Usuario o contrasenia incorrectos</div>";
        header("Location: index.php?vista=empresa_login&modo=empresa");
    }
    exit;
}
