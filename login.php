<?php
$volver = $_GET['volver'] ?? "tienda";

?>

<h2 class="h4 mb-3">Ingresar o crear una cuenta</h2>
<p class="text-muted">Demo: usuario <strong>1234</strong> / contrasenia <strong>1234</strong></p>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Ingresar</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="volver" value="<?= $volver ?>">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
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

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Crear cuenta</div>
            <div class="card-body">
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
