<?php
// src/models/RespuestaModel.php
require_once __DIR__ . '/../core/Connection.php';

class RespuestaModel {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    /**
     * Obtiene todos los resultados de una solicitud, uniendo el nombre del proveedor.
     * @param int $id_solicitud El ID de la solicitud a buscar.
     * @return array La lista de resultados encontrados.
     */
    public function getBySolicitudId($id_solicitud) {
        $stmt = $this->conn->prepare(
            "SELECT r.*, p.nombre_empresa AS nombre_proveedor
             FROM respuestas_cotizacion r
             JOIN proveedores p ON r.id_proveedor = p.id
             WHERE r.id_solicitud = ?
             ORDER BY r.precio ASC" // Ordenamos por precio para que el más barato salga primero
        );
        $stmt->bind_param("i", $id_solicitud);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO respuestas_cotizacion (id_solicitud, id_proveedor, precio, disponibilidad, metodo_obtencion) 
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iidss", 
            $data['id_solicitud'],
            $data['id_proveedor'],
            $data['precio'],
            $data['disponibilidad'],
            $data['metodo_obtencion']
        );
        return $stmt->execute();
    }
}