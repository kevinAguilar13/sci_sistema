<?php
// src/controllers/ProductoController.php
require_once __DIR__ . '/../models/ProductoModel.php';

/**
 * Prepara los datos para la página de gestión de productos.
 */
function prepareProductoData() {
    $productoModel = new ProductoModel();
    $productos = $productoModel->getAll();
    $categorias = $productoModel->getAllCategorias();
    
    // Devolvemos ambos arrays para que la vista los pueda usar
    return ['productos' => $productos, 'categorias' => $categorias];
}

/**
 * Procesa la creación de un nuevo producto.
 */
function handleCreateProducto() {
    $productoModel = new ProductoModel();
    $productoModel->create($_POST);
    header('Location: index.php?page=productos');
    exit();
}

/**
 * Procesa la actualización de un producto.
 */
function handleUpdateProducto() {
    $productoModel = new ProductoModel();
    $productoModel->update($_POST['id'], $_POST);
    header('Location: index.php?page=productos');
    exit();
}

/**
 * Procesa la eliminación de un producto.
 */
function handleDeleteProducto() {
    $productoModel = new ProductoModel();
    $productoModel->delete($_POST['id']);
    header('Location: index.php?page=productos');
    exit();
}