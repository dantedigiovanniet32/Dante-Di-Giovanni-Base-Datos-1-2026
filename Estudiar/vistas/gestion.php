<?php
// Archivo: vistas/gestion.php
// Función general: panel de gestión de productos para la empresa.
// Permite listar productos, registrar nuevos, editar y eliminar.
// Usa modales de Bootstrap para formularios de alta y edición.

// 1) Lista todos los productos (sin filtro de subcategoría ni búsqueda).
$consulta = $conexion->query("call sp_listar_productos(0,'')");
$filas = []; // Arreglo con todos los productos.
while ($dato = $consulta->fetch_object()) {
    $filas[] = $dato;
}
$conexion->next_result();

// 2) Carga subcategorías para los selects de los formularios.
$consulta = $conexion->query("call sp_listar_subcategorias()");
$subcategorias = [];
while ($dato = $consulta->fetch_object()) {
    $subcategorias[] = $dato;
}
$conexion->next_result();

// 3) Carga marcas para los selects.
$consulta = $conexion->query("call sp_listar_marcas()");
$marcas = [];
while ($dato = $consulta->fetch_object()) {
    $marcas[] = $dato;
}
$conexion->next_result();

// 4) Carga proveedores para los selects.
$consulta = $conexion->query("call sp_listar_proveedores()");
$proveedores = [];
while ($dato = $consulta->fetch_object()) {
    $proveedores[] = $dato;
}
$conexion->next_result();

// 5) Carga artistas con una consulta directa (no hay SP para esto).
$consulta = $conexion->query("SELECT id_artista, nombre FROM artista ORDER BY nombre");
$artistas = [];
if ($consulta) { // Verifica que la consulta no haya fallado.
    while ($dato = $consulta->fetch_object()) {
        $artistas[] = $dato;
    }
}
?>

<!-- Encabezado con botón para abrir modal de registro -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Todos los productos</h2>
    <!-- data-bs-toggle/target abren el modal con id modalRegistrarProducto -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRegistrarProducto">Registrar</button>
</div>

<!-- ===== MODAL: REGISTRAR PRODUCTO ===== -->
<div class="modal fade" id="modalRegistrarProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- modal-lg = más ancho -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo producto</h5>
                <!-- Botón X para cerrar el modal -->
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Formulario POST con enctype multipart para poder subir archivo de imagen -->
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body row g-2"> <!-- Grilla dentro del modal -->
                    <div class="col-md-6">
                        <label class="form-label">Modelo</label>
                        <input type="text" class="form-control" name="modelo" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Codigo</label>
                        <input type="text" class="form-control" name="codigo" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Descripcion</label>
                        <textarea class="form-control" name="descripcion" rows="2"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Precio</label>
                        <input type="number" step="0.01" min="0" class="form-control" name="precio" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Stock</label>
                        <input type="number" min="0" class="form-control" name="stock" value="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Subcategoria</label>
                        <select class="form-select" name="id_subcategoria">
                            <?php foreach ($subcategorias as $subcategoria) { ?>
                                <option value="<?= $subcategoria->id_subcategoria ?>"><?= $subcategoria->nombre ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Marca</label>
                        <select class="form-select" name="id_marca">
                            <option value="">Sin marca</option> <!-- Opción para NULL -->
                            <?php foreach ($marcas as $marca) { ?>
                                <option value="<?= $marca->id_marca ?>"><?= $marca->nombre ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Artista</label>
                        <select class="form-select" name="id_artista">
                            <option value="">Sin artista</option>
                            <?php foreach ($artistas as $artista) { ?>
                                <option value="<?= $artista->id_artista ?>"><?= $artista->nombre ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Proveedor</label>
                        <select class="form-select" name="id_proveedor">
                            <option value="">Sin proveedor</option>
                            <?php foreach ($proveedores as $proveedor) { ?>
                                <option value="<?= $proveedor->id_proveedor ?>"><?= $proveedor->nombre ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Imagen</label>
                        <!-- input file para subir imagen; required en registro -->
                        <input type="file" class="form-control" name="imagen" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- btn_registrar_producto lo procesa controlador/producto.php -->
                    <button type="submit" class="btn btn-success" name="btn_registrar_producto" value="ok">Registrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== TABLA DE PRODUCTOS ===== -->
<table class="table table-hover table-striped align-middle">
    <thead class="bg-dark text-white">
        <tr>
            <th>Id</th>
            <th>Imagen</th>
            <th>Modelo</th>
            <th>Codigo</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Subcategoria</th>
            <th></th> <!-- Acciones -->
        </tr>
    </thead>
    <tbody>
        <?php foreach ($filas as $producto) { ?> <!-- Una fila por producto -->
            <tr>
                <td><?= $producto->id_producto ?></td>
                <!-- Miniatura de la imagen -->
                <td><img src="<?= $producto->imagen_directorio ?>" style="width:60px;height:60px;object-fit:cover;" alt=""></td>
                <td><?= $producto->modelo ?></td>
                <td><?= $producto->codigo ?></td>
                <td>$ <?= $producto->precio_venta ?></td>
                <td><?= $producto->stock ?></td>
                <td><?= $producto->subcategoria ?></td>
                <td>
                    <div class="d-flex gap-1">
                        <!-- Abre el modal de edición de este producto específico -->
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $producto->id_producto ?>">editar</button>
                        <!-- Formulario para eliminar: envía id_producto y btn_eliminar_producto -->
                        <form method="post" class="m-0">
                            <input type="hidden" name="id_producto" value="<?= $producto->id_producto ?>">
                            <button type="submit" class="btn btn-danger btn-sm" name="btn_eliminar_producto" value="ok">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<!-- ===== MODALES DE EDICIÓN (uno por producto) ===== -->
<?php foreach ($filas as $producto) { ?>
    <!-- El id del modal incluye el id_producto para que sea único -->
    <div class="modal fade" id="modalEditar<?= $producto->id_producto ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modificar producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Formulario de edición; enctype para permitir cambiar imagen -->
                <form method="post" enctype="multipart/form-data">
                    <!-- ID del producto que se va a modificar -->
                    <input type="hidden" name="id_producto" value="<?= $producto->id_producto ?>">
                    <div class="modal-body row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Modelo</label>
                            <!-- value precarga el valor actual -->
                            <input type="text" class="form-control" name="modelo" value="<?= $producto->modelo ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Codigo</label>
                            <input type="text" class="form-control" name="codigo" value="<?= $producto->codigo ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripcion</label>
                            <textarea class="form-control" name="descripcion" rows="2"><?= $producto->descripcion ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" min="0" class="form-control" name="precio" value="<?= $producto->precio_venta ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock</label>
                            <input type="number" min="0" class="form-control" name="stock" value="<?= $producto->stock ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Subcategoria</label>
                            <select class="form-select" name="id_subcategoria">
                                <?php foreach ($subcategorias as $subcategoria) { ?>
                                    <!-- Marca como selected la subcategoría actual del producto -->
                                    <option value="<?= $subcategoria->id_subcategoria ?>" <?= $producto->id_subcategoria === $subcategoria->id_subcategoria ? "selected" : "" ?>>
                                        <?= $subcategoria->nombre ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Marca</label>
                            <select class="form-select" name="id_marca">
                                <option value="">Sin marca</option>
                                <?php foreach ($marcas as $marca) { ?>
                                    <option value="<?= $marca->id_marca ?>" <?= $producto->id_marca === $marca->id_marca ? "selected" : "" ?>>
                                        <?= $marca->nombre ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Artista</label>
                            <select class="form-select" name="id_artista">
                                <option value="">Sin artista</option>
                                <?php foreach ($artistas as $artista) { ?>
                                    <option value="<?= $artista->id_artista ?>" <?= $producto->id_artista === $artista->id_artista ? "selected" : "" ?>>
                                        <?= $artista->nombre ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Proveedor</label>
                            <select class="form-select" name="id_proveedor">
                                <option value="">Sin proveedor</option>
                                <?php foreach ($proveedores as $proveedor) { ?>
                                    <option value="<?= $proveedor->id_proveedor ?>" <?= $producto->id_proveedor === $proveedor->id_proveedor ? "selected" : "" ?>>
                                        <?= $proveedor->nombre ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Imagen actual</label>
                            <!-- Muestra la imagen actual para referencia -->
                            <div><img src="<?= $producto->imagen_directorio ?>" style="width:70px;height:70px;object-fit:cover;" alt=""></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Nueva imagen (opcional)</label>
                            <!-- Si se selecciona, reemplaza la imagen actual -->
                            <input type="file" class="form-control" name="imagen">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- btn_actualizar_producto lo procesa controlador/producto.php -->
                        <button type="submit" class="btn btn-warning" name="btn_actualizar_producto" value="ok">Modificar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php } ?>
