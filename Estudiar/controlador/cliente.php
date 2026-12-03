<?php
// Archivo: controlador/cliente.php
// Función general: maneja las acciones de cuenta de cliente.
// - cerrar sesión de cliente
// - registrar un cliente nuevo
// - iniciar sesión de cliente
// Este archivo se incluye desde index.php, por eso usa $conexion y $_SESSION.

// ===== CERRAR SESIÓN CLIENTE =====
// Si llega ?salir_cliente=1 por la URL...
if (isset($_GET['salir_cliente'])) {
    // Quita de la sesión los datos del cliente logueado.
    unset($_SESSION['cliente_id'], $_SESSION['cliente_nombre']);
    // Guarda un mensaje flash para mostrar en la próxima carga.
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Sesion cerrada</div>";
    // Redirige a la tienda en modo usuario.
    header("Location: index.php?vista=tienda&modo=usuario");
    // Detiene la ejecución para que no siga el script después de redirigir.
    exit;
}

// ===== REGISTRO DE CLIENTE =====
// Si se envió el formulario con el botón btn_registro...
if (isset($_POST['btn_registro'])) {
    // Toma los datos enviados por POST desde el formulario.
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $dni = $_POST['dni'];
    $correo = $_POST['correo'];
    $contrasenia = $_POST['contrasenia'];

    // "volver" indica a qué vista regresar después del registro/login.
    $volver = $_POST['volver'] ?? "tienda";

    // Verifica que los campos obligatorios no estén vacíos.
    if ($nombre != "" && $apellido != "" && $correo != "" && $contrasenia != "") {
        // Llama al procedimiento almacenado que inserta el cliente en la BD.
        $sql = $conexion->query("call sp_registrar_cliente('$nombre','$apellido','$dni','$correo','$contrasenia')");
        // Después de un CALL en mysqli, hay que liberar el siguiente resultado.
        $conexion->next_result();

        // Si la consulta se ejecutó, guarda mensaje de éxito.
        if ($sql) {
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Cuenta creada, ahora podes ingresar</div>";
        } else {
            // Si falló, guarda mensaje de error.
            $_SESSION['mensaje'] = "<div class='alert alert-danger'>No se pudo registrar</div>";
        }
    } else {
        // Si faltan campos obligatorios, muestra mensaje de error.
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Completa los campos obligatorios</div>";
    }

    // Redirige de vuelta a la vista de login, conservando la vista "volver".
    header("Location: index.php?vista=login&modo=usuario&volver=" . $volver);
    exit;
}

// ===== LOGIN DE CLIENTE =====
// Si se envió el formulario con el botón btn_login...
if (isset($_POST['btn_login'])) {
    // Toma usuario/correo y contraseña del formulario.
    $usuario = $_POST['correo'];
    $contrasenia = $_POST['contrasenia'];
    // Vista a la que debe volver después de iniciar sesión.
    $volver = $_POST['volver'] ?? "tienda";

    // Llama al SP que busca un cliente con ese usuario/correo y contraseña.
    $sql = $conexion->query("call sp_login_cliente('$usuario','$contrasenia')");
    // Obtiene la fila encontrada como objeto (o null si no hay).
    $datos = $sql ? $sql->fetch_object() : null;
    // Libera el resultado del CALL.
    if ($sql) {
        $conexion->next_result();
    }

    // Si encontró un cliente con esos datos...
    if ($datos) {
        // Guarda datos del cliente en sesión para saber que está logueado.
        $_SESSION['cliente_id'] = $datos->id_cliente;
        $_SESSION['cliente_nombre'] = $datos->nombre;
        $_SESSION['mensaje'] = "<div class='alert alert-success'>Sesion iniciada</div>";

        // Si venía del carrito y el carrito tiene productos, lo manda al carrito.
        if ($volver == "carrito" && ($_SESSION['carrito'] ?? [])) {
            header("Location: index.php?vista=carrito&modo=usuario");
        } else {
            // Si no, lo manda a la vista que pidió.
            header("Location: index.php?vista=" . $volver . "&modo=usuario");
        }
    } else {
        // Si no encontró cliente, muestra error y vuelve al login.
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Usuario o contrasenia incorrectos</div>";
        header("Location: index.php?vista=login&modo=usuario&volver=" . $volver);
    }
    // Termina la ejecución después de redirigir.
    exit;
}
