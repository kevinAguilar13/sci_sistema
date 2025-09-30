<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SCI - iComputec</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex" id="wrapper">
        <?php require 'sidebar.php'; ?>

        <div id="page-content-wrapper" class="w-100">
            <?php require 'header.php'; ?>

            <div class="container-fluid px-4">
                <?php
                // Carga el contenido de la página solicitada
                $page_file = __DIR__ . '/../pages/' . $page . '.php';
                if (file_exists($page_file)) {
                    require $page_file;
                } else {
                    echo "<h1>Página en Construcción: " . htmlspecialchars(ucfirst($page)) . "</h1>";
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>