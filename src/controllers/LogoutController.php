<?php
// src/controllers/LogoutController.php

function handleLogout() {
    // La sesión ya está iniciada por el router (index.php)

    // Limpia todas las variables de la sesión (ej. user_id, user_name)
    session_unset();

    // Destruye la sesión por completo
    session_destroy();

    // Redirige al usuario a la página de inicio de sesión
    header('Location: index.php?page=login');
    exit(); // Detiene la ejecución del script para asegurar la redirección
}