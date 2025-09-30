<?php
// src/models/UserModel.php
require_once __DIR__ . '/../core/Connection.php';

class UserModel {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT id, nombre_completo, password_hash, rol FROM usuarios WHERE correo_electronico = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT id, nombre_completo, correo_electronico, rol FROM usuarios ORDER BY nombre_completo ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Obtiene un solo usuario por su ID.
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT id, nombre_completo, correo_electronico, rol FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id); // "i" significa que es un entero
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($nombre, $email, $password, $rol) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO usuarios (nombre_completo, correo_electronico, password_hash, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $email, $passwordHash, $rol);
        return $stmt->execute();
    }

    /**
     * Actualiza los datos de un usuario existente.
     * La contraseña es opcional, solo se actualiza si se proporciona una nueva.
     */
    public function update($id, $nombre, $email, $rol, $password = null) {
        if (!empty($password)) {
            // Si se proporcionó una nueva contraseña, la encriptamos y la incluimos en la consulta.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo_electronico = ?, rol = ?, password_hash = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $nombre, $email, $rol, $passwordHash, $id);
        } else {
            // Si no se proporcionó contraseña, la consulta no la actualiza.
            $stmt = $this->conn->prepare("UPDATE usuarios SET nombre_completo = ?, correo_electronico = ?, rol = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nombre, $email, $rol, $id);
        }
        return $stmt->execute();
    }

    /**
     * Elimina un usuario de la base de datos por su ID.
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}