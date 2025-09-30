<h1 class="h3 mb-4">Nueva Solicitud de Cotización</h1>
<div class="card shadow-sm">
    <div class="card-body">
        <form action="index.php" method="POST">
            <input type="hidden" name="action" value="createSolicitud">
            <div class="mb-3">
                <label for="producto" class="form-label text-white">Producto del Catálogo</label>
                <select class="form-select" id="producto" name="id_producto" required>
                    <option selected disabled value="">Selecciona un producto...</option>
                    <?php foreach ($data['productos'] as $producto): ?>
                        <option value="<?php echo $producto['id']; ?>"><?php echo htmlspecialchars($producto['nombre_producto']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Iniciar Búsqueda de Precios</button>
                <a href="index.php?page=cotizaciones" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>