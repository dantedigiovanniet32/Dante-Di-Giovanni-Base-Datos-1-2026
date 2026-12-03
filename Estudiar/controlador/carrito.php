<?php
// Archivo: controlador/carrito.php
// Función general: maneja toda la lógica del carrito de compras.
// Acciones: agregar producto, actualizar cantidad, quitar producto, vaciar carrito, comprar.
// El carrito se guarda en $_SESSION['carrito'] como [id_producto => cantidad].

// ===== AGREGAR PRODUCTO AL CARRITO =====
// Se activa cuando la URL trae ?add=ID
if (isset($_GET['add'])) {
    // ID del producto a agregar.
    $id = $_GET['add'];
    // "volver" indica si debe volver a tienda o al detalle del producto.
    $volver = $_GET['volver'] ?? "tienda";

    // Consulta el producto en BD para conocer su stock.
    $res = $conexion->query("call sp_obtener_producto($id)");
    $prod = $res ? $res->fetch_object() : null;
    $conexion->next_result();

    // Si el producto existe...
    if ($prod) {
        // Cantidad actual de ese producto en el carrito (0 si no estaba).
        $actual = $_SESSION['carrito'][$id] ?? 0;
        // Solo agrega si la cantidad actual es menor al stock disponible.
        if ($actual < $prod->stock) {
            $_SESSION['carrito'][$id] = $actual + 1; // Suma 1 al carrito.
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto añadido al carrito</div>";
        } else {
            // Si ya alcanzó el stock, no agrega más.
            $_SESSION['mensaje'] = "<div class='alert alert-warning'>No hay stock suficiente</div>";
        }
    }

    // Redirige según desde dónde se agregó.
    if ($volver == "producto") {
        header("Location: index.php?vista=producto&id=" . $id . "&modo=usuario");
    } else {
        header("Location: index.php?vista=tienda&modo=usuario");
    }
    exit;
}

// ===== ACTUALIZAR CANTIDAD DE UN PRODUCTO EN CARRITO =====
if (isset($_POST['btn_actualizar'])) {
    $id = $_POST['id_producto'];       // Producto a actualizar.
    $cantidad = $_POST['cantidad'];    // Nueva cantidad enviada por el formulario.

    if ($cantidad > 0) {
        // Consulta stock actual del producto.
        $res = $conexion->query("call sp_obtener_producto($id)");
        $prod = $res ? $res->fetch_object() : null;
        $conexion->next_result();

        $stock = $prod ? $prod->stock : 0;
        // Si pide más que el stock, se ajusta al máximo disponible.
        if ($cantidad > $stock) {
            $cantidad = $stock;
            $_SESSION['mensaje'] = "<div class='alert alert-warning'>Cantidad ajustada al stock disponible</div>";
        } else {
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Cantidad actualizada</div>";
        }
        // Si quedó cantidad mayor a 0, actualiza; si no, lo quita.
        if ($cantidad > 0) {
            $_SESSION['carrito'][$id] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$id]);
            $_SESSION['mensaje'] = "<div class='alert alert-info'>Producto sin stock</div>";
        }
    } else {
        // Si la cantidad es 0 o menor, elimina el producto del carrito.
        unset($_SESSION['carrito'][$id]);
        $_SESSION['mensaje'] = "<div class='alert alert-info'>Producto quitado del carrito</div>";
    }
    header("Location: index.php?vista=carrito&modo=usuario");
    exit;
}

// ===== QUITAR UN PRODUCTO DEL CARRITO =====
if (isset($_POST['btn_quitar'])) {
    $id = $_POST['id_producto']; // ID del producto a quitar.
    unset($_SESSION['carrito'][$id]); // Lo elimina del arreglo de carrito.
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Producto quitado del carrito</div>";
    header("Location: index.php?vista=carrito&modo=usuario");
    exit;
}

// ===== VACIAR TODO EL CARRITO =====
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = []; // Reemplaza el carrito por un arreglo vacío.
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Carrito vaciado</div>";
    header("Location: index.php?vista=carrito&modo=usuario");
    exit;
}

// ===== COMPRAR =====
if (isset($_POST['btn_comprar'])) {
    // Para comprar hay que estar logueado como cliente.
    if (!($_SESSION['cliente_id'] ?? 0)) {
        $_SESSION['mensaje'] = "<div class='alert alert-warning'>Debes ingresar o crear una cuenta para comprar</div>";
        header("Location: index.php?vista=login&modo=usuario&volver=carrito");
        exit;
    }

    // Método de pago elegido en el formulario del carrito.
    $metodo_pago = $_POST['metodo_pago'];
    // ID del cliente logueado.
    $id_cliente = $_SESSION['cliente_id'];
    // Contadores para saber el resultado de la compra.
    $comprados = 0;
    $sin_stock = 0;

    // Recorre cada producto del carrito.
    foreach (($_SESSION['carrito'] ?? []) as $id_producto => $cantidad) {
        // Consulta el producto para verificar stock actual.
        $res = $conexion->query("call sp_obtener_producto($id_producto)");
        $prod = $res ? $res->fetch_object() : null;
        $conexion->next_result();

        // Si hay stock suficiente, registra la venta mediante SP.
        if ($prod && $prod->stock >= $cantidad) {
            $conexion->query("call sp_guardar_venta($id_cliente,$id_producto,$cantidad,'$metodo_pago')");
            $conexion->next_result();
            unset($_SESSION['carrito'][$id_producto]); // Quita del carrito el producto comprado.
            $comprados++;
        } else {
            // Si no hay stock suficiente, no lo compra.
            $sin_stock++;
        }
    }

    // Define el mensaje según el resultado.
    if ($comprados > 0 && $sin_stock == 0) {
        $_SESSION['mensaje'] = "<div class='alert alert-success'>Compra realizada</div>";
    } elseif ($comprados > 0) {
        $_SESSION['mensaje'] = "<div class='alert alert-warning'>Compra realizada parcialmente, algunos productos no tenian stock suficiente</div>";
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>No se pudo realizar la compra por falta de stock</div>";
    }
    // Redirige a "Mis compras".
    header("Location: index.php?vista=mis_compras&modo=usuario");
    exit;
}
