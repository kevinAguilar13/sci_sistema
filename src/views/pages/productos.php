<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestión de Productos</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductoModal">
        + Nuevo Producto
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nombre del Producto</th>
                    <th>Categoría</th>
                    <th>Último Precio</th>
                    <th>Última Fecha</th> <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['productos'] as $producto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['nombre_producto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['nombre_categoria']); ?></td>
                    <td>S/ <?php echo htmlspecialchars($producto['ultimo_precio_registrado'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($producto['fecha_ultima_compra'] ?? 'N/A'); ?></td> <td>
                        <button type="button" class="btn btn-sm btn-warning edit-btn" 
                                data-bs-toggle="modal" data-bs-target="#editProductoModal"
                                data-id="<?php echo $producto['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($producto['nombre_producto']); ?>"
                                data-categoria-id="<?php echo $producto['id_categoria']; ?>">
                            Editar
                        </button>
                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="deleteProducto">
                            <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?');">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="createProductoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="createProducto">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="create-nombre" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="create-nombre" name="nombre_producto" required>
                    </div>
                    <div class="mb-3">
                        <label for="create-categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="create-categoria" name="id_categoria" required>
                            <option value="" disabled selected>Selecciona una categoría</option>
                            <?php foreach($data['categorias'] as $categoria): ?>
                                <option value="<?php echo $categoria['id']; ?>"><?php echo htmlspecialchars($categoria['nombre_categoria']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editProductoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProductoModalLabel">Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="updateProducto">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit-nombre" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="edit-nombre" name="nombre_producto" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-categoria" class="form-label">Categoría</label>
                        <select class="form-select" id="edit-categoria" name="id_categoria" required>
                            <?php foreach($data['categorias'] as $categoria): ?>
                                <option value="<?php echo $categoria['id']; ?>"><?php echo htmlspecialchars($categoria['nombre_categoria']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const editProductoModal = document.getElementById('editProductoModal');
    if (editProductoModal) {
        editProductoModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const categoriaId = button.getAttribute('data-categoria-id');

            editProductoModal.querySelector('#edit-id').value = id;
            editProductoModal.querySelector('#edit-nombre').value = nombre;
            editProductoModal.querySelector('#edit-categoria').value = categoriaId;
            editProductoModal.querySelector('.modal-title').textContent = `Editar Producto: ${nombre}`;
        });
    }
</script>