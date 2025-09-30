<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Historial de Compras</h1>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Producto Comprado</th>
                        <th>Proveedor Elegido</th>
                        <th>Precio Final</th>
                        <th>Aprobado por</th>
                        <th>Fecha de Decisión</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['compras'])): ?>
                        <?php foreach ($data['compras'] as $compra): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($compra['nombre_producto']); ?></td>
                            <td><?php echo htmlspecialchars($compra['nombre_proveedor']); ?></td>
                            <td>S/ <?php echo htmlspecialchars(number_format($compra['precio_final'], 2)); ?></td>
                            <td><?php echo htmlspecialchars($compra['nombre_usuario']); ?></td>
                            <td><?php echo htmlspecialchars($compra['fecha_decision']); ?></td>
                            <td>
                                <form action="index.php" method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="deleteCompra">
                                    <input type="hidden" name="id" value="<?php echo $compra['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de que quieres cancelar este registro de compra?');">
                                        Cancelar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Aún no hay registros de compras.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>