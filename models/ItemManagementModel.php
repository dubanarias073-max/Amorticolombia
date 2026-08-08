<?php
class ItemManagementModel {
    private $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Obtener todos los ítems
     * @return array
     */
    public function getAllItems() {
        $query = "SELECT * FROM items ORDER BY id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener un ítem por su ID
     * @param int $id
     * @return array|false
     */
    public function getItemById($id) {
        $query = "SELECT * FROM items WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crear un nuevo ítem
     * @param string $nombre
     * @param string $descripcion
     * @param float $precio
     * @param int $stock
     * @return bool
     */
    public function createItem($nombre, $descripcion, $precio, $stock = 0) {
        $query = "INSERT INTO items (nombre, descripcion, precio, stock) 
                  VALUES (:nombre, :descripcion, :precio, :stock)";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':precio', $precio);
        $stmt->bindValue(':stock', (int)$stock, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Actualizar un ítem
     * @param int $id
     * @param string $nombre
     * @param string $descripcion
     * @param float $precio
     * @param int $stock
     * @return bool
     */
public function updateItem($id, $nombre, $descripcion, $precio, $stock) {
    $query = "UPDATE items 
              SET nombre = :nombre, descripcion = :descripcion, precio = :precio, stock = :stock
              WHERE id = :id";
    $stmt = $this->db->prepare($query);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindValue(':descripcion', $descripcion, PDO::PARAM_STR);
    $stmt->bindValue(':precio', $precio);
    $stmt->bindValue(':stock', (int)$stock, PDO::PARAM_INT);
    return $stmt->execute();
}


    /**
     * Eliminar un ítem
     * @param int $id
     * @return bool
     */
    public function deleteItem($id) {
        $query = "DELETE FROM items WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
