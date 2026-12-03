<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container-fluid">
        <a class="navbar-brand fs-4" href="index.php?vista=presentacion&modo=<?= $modo ?>">Tienda Musical</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navTienda" aria-controls="navTienda" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navTienda">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fs-6">
                <?php if ($modo == "usuario") { ?>
                    <li class="nav-item">
                        <a class="nav-link fs-6 <?= $vista == "tienda" ? "active" : "" ?>" href="index.php?vista=tienda&modo=usuario">Tienda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-6 <?= $vista == "carrito" ? "active" : "" ?>" href="index.php?vista=carrito&modo=usuario">Carrito</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-6 <?= $vista == "mis_compras" ? "active" : "" ?>" href="index.php?vista=mis_compras&modo=usuario">Mis Compras</a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link fs-6 <?= $vista == "estadisticas" ? "active" : "" ?>" href="index.php?vista=estadisticas&modo=empresa">Estadisticas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-6 <?= $vista == "gestion" ? "active" : "" ?>" href="index.php?vista=gestion&modo=empresa">Gestión de Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-6 <?= $vista == "ventas" ? "active" : "" ?>" href="index.php?vista=ventas&modo=empresa">Ventas</a>
                    </li>
                <?php } ?>
            </ul>

            <div class="d-flex align-items-center gap-2 fs-6">
                <?php if ($modo == "usuario") { ?>
                    <?php if (!!($_SESSION['cliente_id'] ?? '')) { ?>
                        <span class="navbar-text text-white">Hola, <?= ($_SESSION['cliente_nombre'] ?? '') ?></span>
                        <a class="btn btn-outline-light" href="index.php?salir_cliente=1">Salir</a>
                    <?php } else { ?>
                        <a class="btn btn-outline-light" href="index.php?vista=login&modo=usuario">Ingresar</a>
                    <?php } ?>
                    <?php $destinoEmpresa = !($_SESSION['empresa_id'] ?? '') ? "empresa_login" : "estadisticas"; ?>
                    <a class="btn btn-light" href="index.php?vista=<?= $destinoEmpresa ?>&modo=empresa">Modo empresa</a>
                <?php } else { ?>
                    <?php if (!!($_SESSION['empresa_id'] ?? '')) { ?>
                        <span class="navbar-text text-white"><?= ($_SESSION['empresa_nombre'] ?? '') ?></span>
                        <a class="btn btn-outline-light" href="index.php?salir_empresa=1&modo=empresa">Salir empresa</a>
                    <?php } ?>
                    <a class="btn btn-light" href="index.php?vista=tienda&modo=usuario">Modo usuario</a>
                <?php } ?>
            </div>
        </div>
    </div>
</nav>
