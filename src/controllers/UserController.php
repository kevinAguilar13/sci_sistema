<?php
// src/controllers/UserController.php
require_once __DIR__ . '/../models/UserModel.php';

/**
 * Prepara los datos y muestra la página principal de gestión de usuarios.
 */
function prepareUserData() {
    $userModel = new UserModel();
    $usuarios = $userModel->getAll();
    return $usuarios;
}

/**
 * Procesa la creación de un nuevo usuario.
 */
function handleCreateUser() {
    $userModel = new UserModel();
    $success = $userModel->create($_POST['nombre_completo'], $_POST['correo_electronico'], $_POST['password'], $_POST['rol']);
    
    // (Aquí se podrían añadir mensajes de sesión para éxito o error)
    header('Location: index.php?page=usuarios');
    exit();
}

/**
 * Procesa la actualización de un usuario existente.
 */
function handleUpdateUser() {
    $userModel = new UserModel();
    $success = $userModel->update($_POST['id'], $_POST['nombre_completo'], $_POST['correo_electronico'], $_POST['rol'], $_POST['password']);
    
    header('Location: index.php?page=usuarios');
    exit();
}

/**
 * Procesa la eliminación de un usuario.
 */
function handleDeleteUser() {
    $userModel = new UserModel();
    $success = $userModel->delete($_POST['id']);
    
    header('Location: index.php?page=usuarios');
    exit();
}