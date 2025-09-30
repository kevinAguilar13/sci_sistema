<?php
// src/controllers/CompraController.php
require_once __DIR__ . '/../models/CompraModel.php';

/**
 * Prepara los datos para la página del historial de compras.
 */
function prepareCompraData() {
    $compraModel = new CompraModel();
    $compras = $compraModel->getAll();
    return ['compras' => $compras];
}

/**
 * Procesa la eliminación de un registro de compra.
 */
function handleDeleteCompra() {
    $compraModel = new CompraModel();
    $compraModel->delete($_POST['id']);
    header('Location: index.php?page=compras');
    exit();
}