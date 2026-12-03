<?php
if (isset($_GET['salir_cliente'])) {
    unset($_SESSION['cliente_id'], $_SESSION['cliente_nombre']);
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Sesion cerrada</div>";
    header("Location: index.php?vista=tienda&modo=usuario");
    exit;
}

if (isset($_POST['btn_registro'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];
    $correo = $_POST['correo'];
    $contrasenia = $_POST['contrasenia'];
    $volver = $_POST['volver'] ?? "tienda";
    

    if ($nombre != "" && $apellido != "" && $correo != "" && $contrasenia != "") {
        $sql = $conexion->query("call sp_registrar_cliente('$nombre','$apellido','$dni','$correo','$contrasenia')");
        $conexion->next_result();

        if ($sql) {
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Cuenta creada, ahora podes ingresar</div>";
        } else {
            $_SESSION['mensaje'] = "<div class='alert alert-danger'>No se pudo registrar</div>";
        }
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Completa los campos obligatorios</div>";
    }

    header("Location: index.php?vista=login&modo=usuario&volver=" . $volver);
    exit;
}

if (isset($_POST['btn_login'])) {
    $usuario = $_POST['correo'];
    $contrasenia = $_POST['contrasenia'];
    $volver = $_POST['volver'] ?? "tienda";
    

    $sql = $conexion->query("call sp_login_cliente('$usuario','$contrasenia')");
    $datos = $sql ? $sql->fetch_object() : null;
    if ($sql) {
        $conexion->next_result();
    }

    if ($datos) {
        $_SESSION['cliente_id'] = $datos->id_cliente;
        $_SESSION['cliente_nombre'] = $datos->nombre;
        $_SESSION['mensaje'] = "<div class='alert alert-success'>Sesion iniciada</div>";

        if ($volver == "carrito" && !!($_SESSION['carrito'] ?? [])) {
            header("Location: index.php?vista=carrito&modo=usuario");
        } else {
            header("Location: index.php?vista=" . $volver . "&modo=usuario");
        }
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Usuario o contrasenia incorrectos</div>";
        header("Location: index.php?vista=login&modo=usuario&volver=" . $volver);
    }
    exit;
}
