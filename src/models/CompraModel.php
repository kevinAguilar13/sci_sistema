<?php
// src/models/CompraModel.php
require_once __DIR__ . '/../core/Connection.php';

class CompraModel {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Obtiene un historial completo de todas las decisiones de compra.
     * Esta consulta une 5 tablas para obtener información legible.
     */
    public function getAll() {
    $sql = "SELECT
                dc.id,
                p.nombre_producto,
                pr.nombre_empresa AS nombre_proveedor,
                rc.precio AS precio_final,
                u.nombre_completo AS nombre_usuario,
                dc.fecha_decision
            FROM decisiones_compra dc
            JOIN respuestas_cotizacion rc ON dc.id_respuesta_elegida = rc.id
            JOIN solicitudes_cotizacion sc ON rc.id_solicitud = sc.id
            JOIN productos p ON sc.id_producto = p.id
            JOIN proveedores pr ON rc.id_proveedor = pr.id
            JOIN usuarios u ON dc.id_usuario_decision = u.id
            ORDER BY dc.fecha_decision DESC";
    
    // LA LÍNEA CORREGIDA ESTÁ AQUÍ ABAJO:
    $result = $this->conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

    /**
     * Elimina un registro de decisión de compra por su ID.
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM decisiones_compra WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}