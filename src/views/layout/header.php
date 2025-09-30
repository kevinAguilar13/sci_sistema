<?php
require_once __DIR__ . '/../../core/helpers.php';
?>
<nav class="navbar navbar-expand navbar-light topbar static-top">
    <div class="container-fluid">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown no-arrow">
                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="avatar-initials me-2">
                        <?php echo getInitials($_SESSION['user_name']); ?>
                    </div>
                    <span class="d-none d-lg-inline text-white small"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                    <h6 class="dropdown-header">
                        Tema
                    </h6>
                    <a class="dropdown-item" href="#">☀️ Claro</a>
                    <a class="dropdown-item" href="#">🌙 Oscuro</a>
                    <a class="dropdown-item" href="#">💻 Sistema</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="index.php?page=logout">
                        Cerrar Sesión
                    </a>
                </div>
            </li>
        </ul>
    </div>
</nav>