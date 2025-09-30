<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestión de Proveedores</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProveedorModal">
        + Nuevo Proveedor
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nombre de la Empresa</th>
                    <th>Sitio Web</th>
                    <th>WhatsApp</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['proveedores'] as $proveedor): ?>
                <tr>
                    <td><?php echo htmlspecialchars($proveedor['nombre_empresa']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($proveedor['sitio_web']); ?>" target="_blank"><?php echo htmlspecialchars($proveedor['sitio_web']); ?></a></td>
                    <td><?php echo htmlspecialchars($proveedor['whatsapp']); ?></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning edit-btn" 
                                data-bs-toggle="modal" data-bs-target="#editProveedorModal"
                                data-id="<?php echo $proveedor['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($proveedor['nombre_empresa']); ?>"
                                data-sitio="<?php echo htmlspecialchars($proveedor['sitio_web']); ?>"
                                data-whatsapp="<?php echo htmlspecialchars($proveedor['whatsapp']); ?>"
                                data-requiere-login="<?php echo $proveedor['requiere_login']; ?>"
                                data-usuario-web="<?php echo htmlspecialchars($proveedor['usuario_web']); ?>">
                            Editar
                        </button>
                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="deleteProveedor">
                            <input type="hidden" name="id" value="<?php echo $proveedor['id']; ?>">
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

<div class="modal fade" id="createProveedorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="createProveedor">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Empresa</label>
                        <input type="text" class="form-control" name="nombre_empresa" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sitio Web</label>
                            <input type="url" class="form-control" name="sitio_web" placeholder="https://ejemplo.com">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control" name="whatsapp" placeholder="+51999999999">
                        </div>
                    </div>
                    <hr>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="requiere_login" name="requiere_login">
                        <label class="form-check-label" for="requiere_login">
                            El sitio web requiere iniciar sesión
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Usuario Web</label>
                            <input type="text" class="form-control" name="usuario_web">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contraseña Web</label>
                            <input type="password" class="form-control" name="contrasena_web">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editProveedorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProveedorModalLabel">Editar Proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="updateProveedor">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Empresa</label>
                        <input type="text" class="form-control" id="edit-nombre" name="nombre_empresa" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Sitio Web</label>
                            <input type="url" class="form-control" id="edit-sitio" name="sitio_web">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control" id="edit-whatsapp" name="whatsapp">
                        </div>
                    </div>
                    <hr>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" value="1" id="edit-requiere-login" name="requiere_login">
                        <label class="form-check-label" for="edit-requiere-login">
                            El sitio web requiere iniciar sesión
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Usuario Web</label>
                            <input type="text" class="form-control" id="edit-usuario-web" name="usuario_web">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nueva Contraseña Web (Opcional)</label>
                            <input type="password" class="form-control" name="contrasena_web" placeholder="Dejar en blanco para no cambiar">
                        </div>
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
    const editProveedorModal = document.getElementById('editProveedorModal');
    if (editProveedorModal) {
        editProveedorModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const sitio = button.getAttribute('data-sitio');
            const whatsapp = button.getAttribute('data-whatsapp');
            const requiereLogin = button.getAttribute('data-requiere-login');
            const usuarioWeb = button.getAttribute('data-usuario-web');

            editProveedorModal.querySelector('#edit-id').value = id;
            editProveedorModal.querySelector('#edit-nombre').value = nombre;
            editProveedorModal.querySelector('#edit-sitio').value = sitio;
            editProveedorModal.querySelector('#edit-whatsapp').value = whatsapp;
            editProveedorModal.querySelector('#edit-requiere-login').checked = (requiereLogin == 1);
            editProveedorModal.querySelector('#edit-usuario-web').value = usuarioWeb;
            editProveedorModal.querySelector('.modal-title').textContent = `Editar Proveedor: ${nombre}`;
        });
    }
</script>