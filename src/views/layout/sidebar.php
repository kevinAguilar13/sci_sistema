<div id="sidebar" class="d-flex flex-column flex-shrink-0 p-3">
    <a href="index.php?page=dashboard" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4">SCI - icomputec</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php?page=dashboard" class="nav-link text-white <?php echo ($page === 'dashboard') ? 'active' : ''; ?>">
                <i class="bi bi-house-door me-2"></i> Inicio
            </a>
        </li>
        
        <li class="sidebar-heading pt-3">OPERACIONES</li>
        <li>
            <a href="index.php?page=cotizaciones" class="nav-link text-white <?php echo ($page === 'cotizaciones') ? 'active' : ''; ?>">
                <i class="bi bi-search me-2"></i> Cotizaciones
            </a>
        </li>
        <li>
            <a href="index.php?page=compras" class="nav-link text-white <?php echo ($page === 'compras') ? 'active' : ''; ?>">
                <i class="bi bi-cart-check me-2"></i> Compras
            </a>
        </li>

        <li class="sidebar-heading pt-3">CATÁLOGO</li>
        <li>
            <a href="index.php?page=productos" class="nav-link text-white <?php echo ($page === 'productos') ? 'active' : ''; ?>">
                <i class="bi bi-box-seam me-2"></i> Productos
            </a>
        </li>
        <li>
            <a href="index.php?page=proveedores" class="nav-link text-white <?php echo ($page === 'proveedores') ? 'active' : ''; ?>">
                <i class="bi bi-truck me-2"></i> Proveedores
            </a>
        </li>

        <?php if ($_SESSION['user_rol'] === 'administrador'): ?>
        <li class="sidebar-heading pt-3">ADMINISTRACIÓN</li>
        <li>
            <a href="index.php?page=usuarios" class="nav-link text-white <?php echo ($page === 'usuarios') ? 'active' : ''; ?>">
                <i class="bi bi-people me-2"></i> Usuarios
            </a>
        </li>
        <?php endif; ?>
    </ul>
    </div>