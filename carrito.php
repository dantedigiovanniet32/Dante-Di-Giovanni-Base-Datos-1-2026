<?php
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $volver = $_GET['volver'] ?? "tienda";

    $res = $conexion->query("call sp_obtener_producto($id)");
    $prod = $res ? $res->fetch_object() : null;
    $conexion->next_result();

    if ($prod) {
        $actual = ($_SESSION['carrito'] ?? [])[$id] ?? 0;
        if ($actual < $prod->stock) {
            $_SESSION['carrito'][$id] = $actual + 1;
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Producto añadido al carrito</div>";
        } else {
            $_SESSION['mensaje'] = "<div class='alert alert-warning'>No hay stock suficiente</div>";
        }
    }

    if ($volver == "producto") {
        header("Location: index.php?vista=producto&id=" . $id . "&modo=usuario");
    } else {
        header("Location: index.php?vista=tienda&modo=usuario");
    }
    exit;
}

if (isset($_POST['btn_actualizar'])) {
    $id = $_POST['id_producto'];
    $cantidad = $_POST['cantidad'];
    if ($cantidad > 0) {
        $res = $conexion->query("call sp_obtener_producto($id)");
        $prod = $res ? $res->fetch_object() : null;
        $conexion->next_result();

        $stock = $prod ? $prod->stock : 0;
        if ($cantidad > $stock) {
            $cantidad = $stock;
            $_SESSION['mensaje'] = "<div class='alert alert-warning'>Cantidad ajustada al stock disponible</div>";
        } else {
            $_SESSION['mensaje'] = "<div class='alert alert-success'>Cantidad actualizada</div>";
        }
        if ($cantidad > 0) {
            $_SESSION['carrito'][$id] = $cantidad;
        } else {
            unset($_SESSION['carrito'][$id]);
            $_SESSION['mensaje'] = "<div class='alert alert-info'>Producto sin stock</div>";
        }
    } else {
        unset($_SESSION['carrito'][$id]);
        $_SESSION['mensaje'] = "<div class='alert alert-info'>Producto quitado del carrito</div>";
    }
    header("Location: index.php?vista=carrito&modo=usuario");
    exit;
}

if (isset($_POST['btn_quitar'])) {
    $id = $_POST['id_producto'];
    unset($_SESSION['carrito'][$id]);
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Producto quitado del carrito</div>";
    header("Location: index.php?vista=carrito&modo=usuario");
    exit;
}

if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    $_SESSION['mensaje'] = "<div class='alert alert-info'>Carrito vaciado</div>";
    header("Location: index.php?vista=carrito&modo=usuario");
    exit;
}

if (isset($_POST['btn_comprar'])) {
    if (!($_SESSION['cliente_id'] ?? '')) {
        $_SESSION['mensaje'] = "<div class='alert alert-warning'>Debes ingresar o crear una cuenta para comprar</div>";
        header("Location: index.php?vista=login&modo=usuario&volver=carrito");
        exit;
    }

    $metodo_pago = $_POST['metodo_pago'];
    $id_cliente = ($_SESSION['cliente_id'] ?? '');
    $comprados = 0;
    $sin_stock = 0;
    foreach (($_SESSION['carrito'] ?? []) as $id_producto => $cantidad) {
        $res = $conexion->query("call sp_obtener_producto($id_producto)");
        $prod = $res ? $res->fetch_object() : null;
        $conexion->next_result();
        if ($prod && $prod->stock >= $cantidad) {
            $conexion->query("call sp_guardar_venta($id_cliente,$id_producto,$cantidad,'$metodo_pago')");
            $conexion->next_result();
            unset($_SESSION['carrito'][$id_producto]);
            $comprados++;
        } else {
            $sin_stock++;
        }
    }

    if ($comprados > 0 && $sin_stock == 0) {
        $_SESSION['mensaje'] = "<div class='alert alert-success'>Compra realizada</div>";
    } elseif ($comprados > 0) {
        $_SESSION['mensaje'] = "<div class='alert alert-warning'>Compra realizada parcialmente, algunos productos no tenian stock suficiente</div>";
    } else {
        $_SESSION['mensaje'] = "<div class='alert alert-danger'>No se pudo realizar la compra por falta de stock</div>";
    }
    header("Location: index.php?vista=mis_compras&modo=usuario");
    exit;
}
