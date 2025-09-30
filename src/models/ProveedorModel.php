<?php
// este si el profe pide desarrollo.
// src/models/ProveedorModel.php
require_once __DIR__ . '/../core/Connection.php';

class ProveedorModel {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Obtiene todos los proveedores de la base de datos.
     */
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM proveedores ORDER BY nombre_empresa ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Crea un nuevo proveedor.
     */
    public function create($data) {
        // La contraseña se cifra de forma reversible. base64 es un ejemplo simple.
        // En un entorno de producción real, se usaría un método más seguro como OpenSSL.
        $cifrada = !empty($data['contrasena_web']) ? base64_encode($data['contrasena_web']) : null;
        $requiereLogin = isset($data['requiere_login']) ? 1 : 0;

        $stmt = $this->conn->prepare(
            "INSERT INTO proveedores (nombre_empresa, sitio_web, whatsapp, requiere_login, usuario_web, contrasena_web_cifrada) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssiss", 
            $data['nombre_empresa'], 
            $data['sitio_web'],
            $data['whatsapp'],
            $requiereLogin,
            $data['usuario_web'],
            $cifrada
        );
        return $stmt->execute();
    }

    /**
     * Actualiza un proveedor existente.
     */
    public function update($id, $data) {
        $cifrada = !empty($data['contrasena_web']) ? base64_encode($data['contrasena_web']) : null;
        $requiereLogin = isset($data['requiere_login']) ? 1 : 0;
        
        $stmt = $this->conn->prepare(
            "UPDATE proveedores SET nombre_empresa = ?, sitio_web = ?, whatsapp = ?, requiere_login = ?, usuario_web = ?, contrasena_web_cifrada = ?
             WHERE id = ?"
        );
        $stmt->bind_param("sssissi", 
            $data['nombre_empresa'], 
            $data['sitio_web'],
            $data['whatsapp'],
            $requiereLogin,
            $data['usuario_web'],
            $cifrada,
            $id
        );
        return $stmt->execute();
    }

    /**
     * Elimina un proveedor por su ID.
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM proveedores WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}