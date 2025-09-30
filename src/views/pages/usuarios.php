<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Gestión de Usuarios</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
        + Nuevo Usuario
    </button>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nombre Completo</th>
                    <th>Correo Electrónico</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?php echo htmlspecialchars($usuario['nombre_completo']); ?></td>
                    <td><?php echo htmlspecialchars($usuario['correo_electronico']); ?></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($usuario['rol']); ?></span></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning edit-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#editUserModal"
                                data-id="<?php echo $usuario['id']; ?>"
                                data-nombre="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>"
                                data-email="<?php echo htmlspecialchars($usuario['correo_electronico']); ?>"
                                data-rol="<?php echo $usuario['rol']; ?>">
                            Editar
                        </button>
                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="deleteUser">
                            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar a este usuario?');">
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

<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Crear Nuevo Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="createUser">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="create-nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="create-nombre" name="nombre_completo" required>
                    </div>
                    <div class="mb-3">
                        <label for="create-email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="create-email" name="correo_electronico" required>
                    </div>
                    <div class="mb-3">
                        <label for="create-password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="create-password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="create-rol" class="form-label">Rol</label>
                        <select class="form-select" id="create-rol" name="rol" required>
                            <option value="tecnico" selected>Técnico</option>
                            <option value="administrador">Administrador</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Usuario</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="updateUser">
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit-nombre" class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" id="edit-nombre" name="nombre_completo" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="edit-email" name="correo_electronico" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-password" class="form-label">Nueva Contraseña (Opcional)</label>
                        <input type="password" class="form-control" id="edit-password" name="password" placeholder="Dejar en blanco para no cambiar">
                    </div>
                    <div class="mb-3">
                        <label for="edit-rol" class="form-label">Rol</label>
                        <select class="form-select" id="edit-rol" name="rol" required>
                            <option value="tecnico">Técnico</option>
                            <option value="administrador">Administrador</option>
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
    const editUserModal = document.getElementById('editUserModal');
    if (editUserModal) {
        editUserModal.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const email = button.getAttribute('data-email');
            const rol = button.getAttribute('data-rol');

            const modalTitle = editUserModal.querySelector('.modal-title');
            const idInput = editUserModal.querySelector('#edit-id');
            const nombreInput = editUserModal.querySelector('#edit-nombre');
            const emailInput = editUserModal.querySelector('#edit-email');
            const rolInput = editUserModal.querySelector('#edit-rol');

            modalTitle.textContent = `Editar Usuario: ${nombre}`;
            idInput.value = id;
            nombreInput.value = nombre;
            emailInput.value = email;
            rolInput.value = rol;
        });
    }
</script>