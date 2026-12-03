<?php
// Archivo: controlador/producto.php
// Función general: maneja el CRUD de productos desde el panel de empresa.
// Acciones: registrar producto, actualizar producto, eliminar producto.
// También maneja la subida/eliminación de archivos de imagen en la carpeta archivos/.
// Solo funciona si hay una empresa logueada.

// Si no hay empresa en sesión, no permite ejecutar acciones de este controlador.
if (!($_SESSION['empresa_id'] ?? 0)) {
    return;
}

// ===== REGISTRAR PRODUCTO =====
if (isset($_POST['btn_registrar_producto'])) {
    // Toma los datos del formulario.
    $modelo = $_POST['modelo'];
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $id_subcategoria = $_POST['id_subcategoria'];
    // Para claves foráneas opcionales: si viene vacío se usa NULL en SQL.
    $id_marca = $_POST['id_marca'] == "" ? "NULL" : $_POST['id_marca'];
    $id_artista = $_POST['id_artista'] == "" ? "NULL" : $_POST['id_artista'];
    $id_proveedor = $_POST['id_proveedor'] == "" ? "NULL" : $_POST['id_proveedor'];

    // Datos del archivo subido.
    $imagen = $_FILES['imagen']['tmp_name']; // Ruta temporal del archivo.
    $nombre_imagen = $_FILES['imagen']['name']; // Nombre original del archivo.
    // Obtiene la extensión: separa por "." y toma el último pedazo.
    $tipo = strtolower(end(explode('.', $nombre_imagen)));

    // Validación mínima: modelo, código e imagen.
    if ($modelo != "" && $codigo != "" && $imagen) {
        // 1) Inserta el producto con imagen vacía y obtiene el ID generado (OUT @nuevo_id).
        $conexion->query("call sp_registrar_producto('$modelo','$codigo','$descripcion','$precio','$stock','$id_subcategoria',$id_marca,$id_artista,$id_proveedor,'',@nuevo_id)");
        $conexion->next_result();

        // 2) Lee el ID generado por el SP.
        $consulta = $conexion->query("select @nuevo_id as id");
        $dato = $consulta->fetch_object();
        $id = $dato->id;

        // Si se obtuvo un ID válido...
        if ($id > 0) {
            // 3) Construye la ruta final de la imagen usando el ID del producto.
            $ruta = "archivos/" . $id . "." . $tipo;
            // 4) Actualiza el producto para guardar la ruta de imagen.
            $conexion->query("call sp_actualizar_producto('$id','$modelo','$codigo','$descripcion','$precio','$stock','$id_subcategoria',$id_marca,$id_artista,$id_proveedor,'$ruta')");
            $conexion->next_result();
            // 5) Mueve el archivo temporal a la carpeta archivos/ con el nombre final.
            move_uploaded_file($imagen, $ruta);
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto registrado</div>";
        } else {
            $_SESSION['mensaje'] = "<div class='alert alert-danger'>No se pudo registrar el producto</div>";
        }
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>Completa los datos y selecciona una imagen valida</div>";
    }
    // Vuelve a la gestión de productos.
    header("Location: index.php?vista=gestion&modo=empresa");
    exit;
}

// ===== ACTUALIZAR PRODUCTO =====
if (isset($_POST['btn_actualizar_producto'])) {
    // Datos del formulario de edición.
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

    // Obtiene la imagen actual del producto desde BD.
    $res = $conexion->query("call sp_obtener_producto($id)");
    $fila = $res->fetch_object();
    $imagen_actual = $fila->imagen_directorio;
    $conexion->next_result();

    // Por defecto mantiene la ruta actual.
    $ruta = $imagen_actual;
    // Si se subió una nueva imagen...
    if ($_FILES['imagen']['name'] != "") {
        $tmp = $_FILES['imagen']['tmp_name'];
        $nombre = $_FILES['imagen']['name'];
        $tipo = strtolower(end(explode('.', $nombre)));
        // Nueva ruta con el ID del producto.
        $ruta = "archivos/" . $id . "." . $tipo;
        // Si había una imagen anterior distinta, la borra del disco.
        if ($imagen_actual != "" && $imagen_actual != $ruta && file_exists($imagen_actual)) {
            unlink($imagen_actual);
        }
        // Guarda la nueva imagen.
        move_uploaded_file($tmp, $ruta);
    }

    // Actualiza el producto en BD con los datos nuevos.
    $conexion->query("call sp_actualizar_producto('$id','$modelo','$codigo','$descripcion','$precio','$stock','$id_subcategoria',$id_marca,$id_artista,$id_proveedor,'$ruta')");
    $conexion->next_result();
    $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto actualizado</div>";
    header("Location: index.php?vista=gestion&modo=empresa");
    exit;
}

// ===== ELIMINAR PRODUCTO =====
if (isset($_POST['btn_eliminar_producto'])) {
    $id = $_POST['id_producto']; // ID del producto a eliminar.

    // Busca el producto para saber qué imagen tiene.
    $res = $conexion->query("call sp_obtener_producto($id)");
    $fila = $res->fetch_object();
    $imagen_actual = $fila->imagen_directorio;
    $conexion->next_result();

    // Elimina el registro del producto en la BD.
    $conexion->query("call sp_eliminar_producto($id)");
    $conexion->next_result();

    // Si el archivo de imagen existe en disco, lo borra.
    if ($imagen_actual != "" && file_exists($imagen_actual)) {
        unlink($imagen_actual);
    }

    $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto eliminado</div>";
    header("Location: index.php?vista=gestion&modo=empresa");
    exit;
}
