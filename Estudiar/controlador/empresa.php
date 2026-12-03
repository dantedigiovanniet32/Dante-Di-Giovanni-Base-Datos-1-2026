<?php
// Archivo: controlador/empresa.php
// Función general: maneja la sesión de la empresa/sucursal.
// - cerrar sesión de empresa
// - iniciar sesión de empresa
// Se incluye desde index.php.

// ===== CERRAR SESIÓN EMPRESA =====
if (isset($_GET['salir_empresa'])) {
    // Elimina los datos de empresa de la sesión.
    unset($_SESSION['empresa_id'], $_SESSION['empresa_nombre']);
    // Mensaje flash informativo.
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Sesion de empresa cerrada</div>";
    // Redirige al modo usuario/tienda.
    header("Location: index.php?vista=tienda&modo=usuario");
    exit;
}

// ===== LOGIN EMPRESA =====
if (isset($_POST['btn_login_empresa'])) {
    // Toma usuario y contraseña del formulario de empresa.
    $usuario = $_POST['usuario'];
    $contrasenia = $_POST['contrasenia'];

    // Llama al SP de login de empresa.
    $sql = $conexion->query("call sp_login_empresa('$usuario','$contrasenia')");
    // Obtiene la sucursal encontrada, o null.
    $datos = $sql ? $sql->fetch_object() : null;
    // Libera el resultado del CALL.
    if ($sql) {
        $conexion->next_result();
    }

    // Si las credenciales son correctas...
    if ($datos) {
        // Guarda en sesión el id y nombre de la sucursal/empresa.
        $_SESSION['empresa_id'] = $datos->id_sucursal;
        $_SESSION['empresa_nombre'] = $datos->nombre;
        $_SESSION['mensaje'] = "<div class='alert alert-success'>Sesion de empresa iniciada</div>";
        // Redirige al panel de estadísticas de empresa.
        header("Location: index.php?vista=estadisticas&modo=empresa");
    } else {
        // Si no coincide, vuelve al login de empresa con error.
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Usuario o contrasenia incorrectos</div>";
        header("Location: index.php?vista=empresa_login&modo=empresa");
    }
    exit;
}
