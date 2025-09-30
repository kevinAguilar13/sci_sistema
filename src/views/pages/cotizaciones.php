<!-- src/views/pages/cotizaciones.php -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3">Solicitudes de Cotización</h1>
    <a href="index.php?page=nueva_cotizacion" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-lg me-2"></i>Nueva Solicitud
    </a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Producto Buscado</th>
                    <th>Solicitado por</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['solicitudes'] as $solicitud): ?>
                <tr>
                    <td><strong>#<?php echo $solicitud['id']; ?></strong></td>
                    <td><?php echo htmlspecialchars($solicitud['nombre_producto']); ?></td>
                    <td><?php echo htmlspecialchars($solicitud['nombre_usuario']); ?></td>
                    <td><?php echo date("d-m-Y", strtotime($solicitud['fecha_solicitud'])); ?></td>
                    <td>
                        <!-- Lógica para mostrar la insignia de estado con el color correcto -->
                        <?php if ($solicitud['estado'] === 'Finalizada'): ?>
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">Finalizada</span>
                        <?php else: ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?php echo htmlspecialchars($solicitud['estado']); ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a href="index.php?page=resultados_cotizacion&id=<?php echo $solicitud['id']; ?>" class="btn btn-sm btn-info">Ver Resultados</a>
                        
                        <!-- ESTE ES EL CAMBIO: El botón para ejecutar el bot -->
                        <?php if ($solicitud['estado'] === 'Abierta'): ?>
                            <a href="index.php?page=ejecutar_scraper&id=<?php echo $solicitud['id']; ?>" class="btn btn-sm btn-primary">Buscar Precios</a>
                        <?php endif; ?>

                        <form action="index.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="deleteSolicitud">
                            <input type="hidden" name="id" value="<?php echo $solicitud['id']; ?>">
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