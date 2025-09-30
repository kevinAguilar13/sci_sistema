<?php
//avances de clase
// src/controllers/ProveedorController.php
require_once __DIR__ . '/../models/ProveedorModel.php';

/**
 * Prepara los datos para la página de gestión de proveedores.
 */
function prepareProveedorData() {
    $proveedorModel = new ProveedorModel();
    $proveedores = $proveedorModel->getAll();
    return ['proveedores' => $proveedores];
}

/**
 * Procesa la creación de un nuevo proveedor.
 */
function handleCreateProveedor() {
    $proveedorModel = new ProveedorModel();
    $proveedorModel->create($_POST);
    header('Location: index.php?page=proveedores');
    exit();
}

/**
 * Procesa la actualización de un proveedor.
 */
function handleUpdateProveedor() {
    $proveedorModel = new ProveedorModel();
    $proveedorModel->update($_POST['id'], $_POST);
    header('Location: index.php?page=proveedores');
    exit();
}

/**
 * Procesa la eliminación de un proveedor.
 */
function handleDeleteProveedor() {
    $proveedorModel = new ProveedorModel();
    $proveedorModel->delete($_POST['id']);
    header('Location: index.php?page=proveedores');
    exit();
}