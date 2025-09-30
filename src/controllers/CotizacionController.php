<?php
// src/controllers/CotizacionController.php
require_once __DIR__ . '/../models/SolicitudModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/RespuestaModel.php'; // <-- Se añade este modelo

/**
 * Prepara los datos para la página del historial de cotizaciones.
 */
function prepareCotizacionesData() {
    $solicitudModel = new SolicitudModel();
    $solicitudes = $solicitudModel->getAll();
    return ['solicitudes' => $solicitudes];
}

/**
 * Prepara los datos para la página de 'Nueva Cotización'.
 */
function prepareNuevaCotizacionData() {
    $productoModel = new ProductoModel();
    $productos = $productoModel->getAll();
    return ['productos' => $productos];
}

/**
 * Procesa la creación de una nueva solicitud.
 */
function handleCreateSolicitud() {
    $solicitudModel = new SolicitudModel();
    $id_producto = $_POST['id_producto'];
    $id_usuario = $_SESSION['user_id']; // El usuario que está logueado
    $solicitudModel->create($id_producto, $id_usuario);
    header('Location: index.php?page=cotizaciones');
    exit();
}

/**
 * Procesa la eliminación de una solicitud.
 */
function handleDeleteSolicitud() {
    $solicitudModel = new SolicitudModel();
    $solicitudModel->delete($_POST['id']);
    header('Location: index.php?page=cotizaciones');
    exit();
}

/**
 * Prepara los datos REALES para la página de resultados de una cotización.
 * ESTA ES LA FUNCIÓN NUEVA QUE DEBES AÑADIR.
 */
function prepareResultadosData() {
    // Obtenemos el ID de la solicitud desde la URL (ej: ?page=resultados_cotizacion&id=101)
    $id_solicitud = $_GET['id'] ?? 0;

    // Creamos instancias de los modelos que necesitamos
    $solicitudModel = new SolicitudModel();
    $respuestaModel = new RespuestaModel();

    // Obtenemos los datos de la solicitud principal y los resultados encontrados
    // Aquí usamos el nuevo método 'getById' del SolicitudModel
    $solicitud = $solicitudModel->getById($id_solicitud); 
    // Y el nuevo método 'getBySolicitudId' del RespuestaModel
    $resultados = $respuestaModel->getBySolicitudId($id_solicitud);
    
    // Devolvemos todos los datos a la vista
    return ['solicitud' => $solicitud, 'resultados' => $resultados];
}