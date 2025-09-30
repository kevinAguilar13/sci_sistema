<?php
// src/controllers/LoginController.php
require_once __DIR__ . '/../models/UserModel.php';

function handleLogin() {
    $email = $_POST['correo_electronico'] ?? '';
    $password = $_POST['password'] ?? '';

    $userModel = new UserModel();
    $user = $userModel->findByEmail($email);

    if ($user && password_verify($password, $user['password_hash'])) {
        // Si las credenciales son correctas, guarda los datos en la sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre_completo'];
        $_SESSION['user_rol'] = $user['rol'];
        header("Location: index.php?page=dashboard"); // Redirige al panel principal
        exit();
    } else {
        // Si no, prepara un error y redirige de vuelta al login
        $_SESSION['error_login'] = "El correo o la contraseña son incorrectos.";
        header("Location: index.php?page=login");
        exit();
    }
}