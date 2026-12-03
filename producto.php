<?php
if (!($_SESSION['empresa_id'] ?? 0)) {
    return;
}

if (isset($_POST['btn_registrar_producto'])) {
    $modelo = $_POST['modelo'];
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_subcategoria = $_POST['id_subcategoria'];
    $id_marca = $_POST['id_marca'] == "" ? "NULL" : $_POST['id_marca'];
    $id_artista = $_POST['id_artista'] == "" ? "NULL" : $_POST['id_artista'];
    $id_proveedor = $_POST['id_proveedor'] == "" ? "NULL" : $_POST['id_proveedor'];

    $imagen = $_FILES['imagen']['tmp_name'];
    $nombre_imagen = $_FILES['imagen']['name'];
    $tipo = strtolower(end(explode('.', $nombre_imagen)));

    if ($modelo != "" && $codigo != "" && $imagen) {
        $conexion->query("call sp_registrar_producto('$modelo','$codigo','$descripcion','$precio','$stock','$id_subcategoria',$id_marca,$id_artista,$id_proveedor,'',@nuevo_id)");
        $conexion->next_result();

        $consulta = $conexion->query("select @nuevo_id as id");
        $dato = $consulta->fetch_object();
        $id = $dato->id;

        if ($id > 0) {
            $ruta = "archivos/" . $id . "." . $tipo;
            $conexion->query("call sp_actualizar_producto('$id','$modelo','$codigo','$descripcion','$precio','$stock','$id_subcategoria',$id_marca,$id_artista,$id_proveedor,'$ruta')");
            $conexion->next_result();
            move_uploaded_file($imagen, $ruta);
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto registrado</div>";
        } else {
            $_SESSION['mensaje'] = "<div class='alert alert-danger'>No se pudo registrar el producto</div>";
        }
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Completa los datos y selecciona una imagen valida</div>";
    }
    header("Location: index.php?vista=gestion&modo=empresa");
    exit;
}

if (isset($_POST['btn_actualizar_producto'])) {
    $id = $_POST['id_producto'];
    $modelo = $_POST['modelo'];
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_subcategoria = $_POST['id_subcategoria'];
    $id_marca = $_POST['id_marca'] == "" ? "NULL" : $_POST['id_marca'];
    $id_artista = $_POST['id_artista'] == "" ? "NULL" : $_POST['id_artista'];
    $id_proveedor = $_POST['id_proveedor'] == "" ? "NULL" : $_POST['id_proveedor'];

    $res = $conexion->query("call sp_obtener_producto($id)");
    $fila = $res->fetch_object();
    $imagen_actual = $fila->imagen_directorio;
    $conexion->next_result();

    $ruta = $imagen_actual;
    if ($_FILES['imagen']['name'] != "") {
        $tmp = $_FILES['imagen']['tmp_name'];
        $nombre = $_FILES['imagen']['name'];
        $tipo = strtolower(end(explode('.', $nombre)));
        $ruta = "archivos/" . $id . "." . $tipo;
        if ($imagen_actual != "" && $imagen_actual != $ruta && file_exists($imagen_actual)) {
            unlink($imagen_actual);
        }
        move_uploaded_file($tmp, $ruta);
    }

    $conexion->query("call sp_actualizar_producto('$id','$modelo','$codigo','$descripcion','$precio','$stock','$id_subcategoria',$id_marca,$id_artista,$id_proveedor,'$ruta')");
    $conexion->next_result();
    $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto actualizado</div>";
    header("Location: index.php?vista=gestion&modo=empresa");
    exit;
}

if (isset($_POST['btn_eliminar_producto'])) {
    $id = $_POST['id_producto'];

    $res = $conexion->query("call sp_obtener_producto($id)");
    $fila = $res->fetch_object();
    $imagen_actual = $fila->imagen_directorio;
    $conexion->next_result();

    $conexion->query("call sp_eliminar_producto($id)");
    $conexion->next_result();

    if ($imagen_actual != "" && file_exists($imagen_actual)) {
        unlink($imagen_actual);
    }

    $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto eliminado</div>";
    header("Location: index.php?vista=gestion&modo=empresa");
    exit;
}
