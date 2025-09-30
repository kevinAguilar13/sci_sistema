<?php
// src/models/ProductoModel.php
require_once __DIR__ . '/../core/Connection.php';

class ProductoModel {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Obtiene todos los productos con el nombre de su categoría.
     */
    public function getAll() {
        $sql = "SELECT p.*, c.nombre_categoria 
                FROM productos p 
                LEFT JOIN categorias c ON p.id_categoria = c.id 
                ORDER BY p.nombre_producto ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Obtiene un solo producto por su ID. (LA FUNCIÓN QUE FALTABA)
     * @param int $id El ID del producto a buscar.
     * @return array|null Los datos del producto si se encuentra.
     */
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    /**
     * Obtiene todas las categorías disponibles.
     */
    public function getAllCategorias() {
        $result = $this->conn->query("SELECT * FROM categorias ORDER BY nombre_categoria ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Crea un nuevo producto.
     */
    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO productos (id_categoria, nombre_producto) VALUES (?, ?)");
        $stmt->bind_param("is", $data['id_categoria'], $data['nombre_producto']);
        return $stmt->execute();
    }

    /**
     * Actualiza un producto existente.
     */
    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE productos SET id_categoria = ?, nombre_producto = ? WHERE id = ?");
        $stmt->bind_param("isi", $data['id_categoria'], $data['nombre_producto'], $id);
        return $stmt->execute();
    }

    /**
     * Elimina un producto por su ID.
     */
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}