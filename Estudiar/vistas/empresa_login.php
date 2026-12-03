<?php
// Archivo: vistas/empresa_login.php
// Función general: formulario de login para la empresa/sucursal.
// Envía por POST a index.php; el procesamiento lo hace controlador/empresa.php.
?>
<h2 class="h4 mb-3">Ingreso de empresa</h2> <!-- Título de la vista -->
<p class="text-muted">Demo: usuario <strong>1234</strong> / contrasenia <strong>1234</strong></p> <!-- Credenciales demo -->

<div class="row">
    <div class="col-md-5"> <!-- Columna con ancho medio en pantallas medianas -->
        <div class="card"> <!-- Tarjeta Bootstrap -->
            <div class="card-header">Sucursal</div>
            <div class="card-body">
                <!-- Formulario POST; controlador/empresa.php detecta btn_login_empresa -->
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <!-- Campo de usuario -->
                        <input type="text" class="form-control" name="usuario" value="1234">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contrasenia</label>
                        <!-- Campo de contraseña -->
                        <input type="password" class="form-control" name="contrasenia" value="1234">
                    </div>
                    <!-- Botón que envía el formulario; el name es el que detecta el controlador -->
                    <button type="submit" class="btn btn-primary" name="btn_login_empresa" value="ok">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
</div>