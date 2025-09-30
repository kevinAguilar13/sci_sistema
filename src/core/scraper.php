<?php
// src/core/scraper.php

require_once __DIR__ . '/../models/SolicitudModel.php';
require_once __DIR__ . '/../models/ProveedorModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/RespuestaModel.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use Goutte\Client;

/**
 * Función final y funcional que ejecuta el scraper.
 */
function ejecutarScraperParaSolicitud($id_solicitud) {
    $cliente = new Client();
    $solicitudModel = new SolicitudModel();
    $proveedorModel = new ProveedorModel();
    $respuestaModel = new RespuestaModel();
    $productoModel = new ProductoModel();

    $solicitud = $solicitudModel->getById($id_solicitud);
    if (!$solicitud) { return; }

    $producto = $productoModel->getById($solicitud['id_producto']);
    $terminoBusqueda = $producto['nombre_producto'];

    $proveedores = $proveedorModel->getAll();

    foreach ($proveedores as $proveedor) {
        if (empty($proveedor['search_url_template']) || empty($proveedor['selector_enlace_producto']) || empty($proveedor['selector_precio'])) {
            continue;
        }

        try {
            // PASO 1: Visitar la página de búsqueda
            $urlBusqueda = sprintf($proveedor['search_url_template'], urlencode($terminoBusqueda));
            $crawler = $cliente->request('GET', $urlBusqueda);

            // PASO 2: Encontrar el enlace al primer producto y "hacer clic"
            $enlaceNodo = $crawler->filter($proveedor['selector_enlace_producto'])->first();
            if ($enlaceNodo->count() === 0) { continue; }
            $paginaProducto = $cliente->click($enlaceNodo->link());

            // PASO 3: Extraer y limpiar los datos de la página de detalle
            $precioNodo = $paginaProducto->filter($proveedor['selector_precio']);
            $stockNodo = $paginaProducto->filter($proveedor['selector_disponibilidad']);

            if ($precioNodo->count() > 0) {
                $precioTexto = $precioNodo->text();
                // Lógica para extraer el precio web si existen ambos
                preg_match('/web\s*S\/\s*([0-9.]+)/i', $precioTexto, $matches);
                $precioNumerico = isset($matches[1]) ? (float)$matches[1] : (float)preg_replace('/[^0-9.]/', '', $precioTexto);
                
                $disponibilidad = 'No especificado';
                if ($stockNodo->count() > 0) {
                    $disponibilidad = trim($stockNodo->text());
                }

                // PASO 4: Guardar el resultado en la base de datos
                if ($precioNumerico > 0) {
                     $respuestaModel->create([
                        'id_solicitud' => $id_solicitud,
                        'id_proveedor' => $proveedor['id'],
                        'precio' => $precioNumerico,
                        'disponibilidad' => $disponibilidad,
                        'metodo_obtencion' => 'automatico_web'
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Si algo falla, simplemente continuamos con el siguiente proveedor.
        }
    }
    
    // PASO 5: Actualizar el estado de la solicitud a "Finalizada"
    $solicitudModel->updateStatus($id_solicitud, 'Finalizada');
}