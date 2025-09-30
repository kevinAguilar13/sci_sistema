<div class="mb-4">
    <a href="index.php?page=cotizaciones" class="btn btn-sm btn-outline-secondary">← Volver a Solicitudes</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h2 class="h4 text-white">Cotización #<?php echo $data['solicitud']['id']; ?></h2>
        <p class="mb-0 text-white"><strong>Producto:</strong> <?php echo htmlspecialchars($data['solicitud']['nombre_producto'] ?? 'No encontrado'); ?></p>
        <p class="text-white mb-0"><strong>Solicitado por:</strong> <?php echo htmlspecialchars($data['solicitud']['nombre_usuario'] ?? 'N/A'); ?> el <?php echo date("d-m-Y", strtotime($data['solicitud']['fecha_solicitud'])); ?></p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0 text-white">Tabla Comparativa de Precios</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Proveedor</th>
                    <th>Disponibilidad</th>
                    <th class="text-end">Precio</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['resultados'])): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">No se encontraron resultados para esta cotización.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['resultados'] as $index => $resultado): ?>
                    <tr class="<?php echo ($index === 0) ? 'table-success border-start border-5 border-success' : ''; ?>">
                        <td>
                            <strong><?php echo htmlspecialchars($resultado['nombre_proveedor']); ?></strong><br>
                            <small class="text-muted">Método: <?php echo htmlspecialchars($resultado['metodo_obtencion']); ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?php echo htmlspecialchars($resultado['disponibilidad']); ?></span>
                        </td>
                        <td class="text-end"><strong>S/ <?php echo number_format($resultado['precio'], 2); ?></strong></td>
                        <td class="text-center">
                            <?php if ($index === 0): ?>
                                <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill">Mejor Opción</span>
                            <?php endif; ?>
                            <a href="#" class="btn btn-sm btn-primary ms-2">Elegir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>