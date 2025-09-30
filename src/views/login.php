<?php
// La sesión ya es manejada por el index.php principal
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - SCI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="card p-4 login-card">
        <div class="card-body">
            <div class="text-center mb-5">
                <h1 class="h3 fw-bold text-white mb-1">SCI - icomputec</h1>
                <p class="h5 text-white fw-normal">Iniciar sesión</p>
            </div>

            <?php
            if (isset($_SESSION['error_login'])) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_login']) . '</div>';
                unset($_SESSION['error_login']);
            }
            ?>

            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="doLogin">
                <div class="mb-3">
                    <label for="correo" class="form-label">Dirección de correo electrónico</label>
                    <input type="email" class="form-control" id="correo" name="correo_electronico" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                    <label class="form-check-label text-white" for="rememberMe">
                        Acuérdate de mi
                    </label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Ingresar</button>
            </form>
        </div>
    </div>
</body>
</html>