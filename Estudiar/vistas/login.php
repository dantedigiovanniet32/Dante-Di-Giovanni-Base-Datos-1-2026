<?php
// Archivo: vistas/login.php
// Función general: pantalla para que el cliente inicie sesión o cree una cuenta.
// Tiene dos formularios: ingresar y crear cuenta.
// Ambos envían por POST; los procesa controlador/cliente.php.

// "volver" indica a dónde redirigir después de loguearse/registrarse.
$volver = $_GET['volver'] ?? "tienda";
?>

<h2 class="h4 mb-3">Ingresar o crear una cuenta</h2>
<p class="text-muted">Demo: usuario <strong>1234</strong> / contrasenia <strong>1234</strong></p>

<div class="row g-3"> <!-- Fila con dos columnas -->
    <div class="col-md-6"> <!-- Columna izquierda: login -->
        <div class="card">
            <div class="card-header">Ingresar</div>
            <div class="card-body">
                <!-- Formulario de login: controlador/cliente.php detecta btn_login -->
                <form method="post">
                    <!-- Campo oculto para conservar la vista a la que debe volver -->
                    <input type="hidden" name="volver" value="<?= $volver ?>">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <!-- En este proyecto el "usuario" se ingresa en el campo correo -->
                        <input type="text" class="form-control" name="correo" value="1234">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contrasenia</label>
                        <input type="password" class="form-control" name="contrasenia" value="1234">
                    </div>
                    <button type="submit" class="btn btn-primary" name="btn_login" value="ok">Ingresar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6"> <!-- Columna derecha: registro -->
        <div class="card">
            <div class="card-header">Crear cuenta</div>
            <div class="card-body">
                <!-- Formulario de registro: controlador/cliente.php detecta btn_registro -->
                <form method="post">
                    <input type="hidden" name="volver" value="<?= $volver ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" class="form-control" name="apellido">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dni</label>
                        <input type="text" class="form-control" name="dni">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <!-- Se guarda en el campo correo del SP/BD -->
                        <input type="text" class="form-control" name="correo">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contrasenia</label>
                        <input type="password" class="form-control" name="contrasenia">
                    </div>
                    <button type="submit" class="btn btn-success" name="btn_registro" value="ok">Crear cuenta</button>
                </form>
            </div>
        </div>
    </div>
</div>