<?php
// src/models/SolicitudModel.php
require_once __DIR__ . '/../core/Connection.php';

class SolicitudModel {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Obtiene todas las solicitudes, uniendo los nombres del producto y del usuario.
     */
    public function getAll() {
        $sql = "SELECT 
                    s.id, 
                    s.estado, 
                    s.fecha_solicitud,
                    p.nombre_producto, 
                    u.nombre_completo AS nombre_usuario
                FROM solicitudes_cotizacion s
                JOIN productos p ON s.id_producto = p.id
                JOIN usuarios u ON s.id_usuario = u.id
                ORDER BY s.fecha_solicitud DESC";
        
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Obtiene una solicitud específica por su ID, incluyendo los datos del producto y usuario.
     * ESTA ES LA FUNCIÓN CORREGIDA
     */
    public function getById($id) {
        // La consulta ahora es idéntica a la de getAll(), pero con un WHERE para buscar un solo ID.
        $sql = "SELECT 
                    s.id, s.id_producto, s.id_usuario, s.estado, s.fecha_solicitud,
                    p.nombre_producto, 
                    u.nombre_completo AS nombre_usuario
                FROM solicitudes_cotizacion s
                JOIN productos p ON s.id_producto = p.id
                JOIN usuarios u ON s.id_usuario = u.id
                WHERE s.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Crea una nueva solicitud de cotización con estado 'Abierta'.
     */
    public function create($id_producto, $id_usuario) {
        $estado = "Abierta";
        $stmt = $this->conn->prepare("INSERT INTO solicitudes_cotizacion (id_producto, id_usuario, estado) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $id_producto, $id_usuario, $estado);
        return $stmt->execute();
    }
    
    /**
     * Actualiza el estado de una solicitud (ej. de 'Abierta' a 'Finalizada').
     */
    public function updateStatus($id, $estado) {
        $stmt = $this->conn->prepare("UPDATE solicitudes_cotizacion SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $estado, $id);
        return $stmt->execute();
    }

    /**
     * Elimina una solicitud de cotización por su ID.
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM solicitudes_cotizacion WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}