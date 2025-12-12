<?php
require_once __DIR__ . '/../Config/conexion.php';

class Reservas {
    private $conn;
    private $table = "reservas";

    // Constructor con conexión PDO
    public function __construct($db = null) {
        if ($db) {
            $this->conn = $db;
        } else {
            $this->conn = Database::connect();
        }
    }

    // Crear nueva reserva
    public function crear($numero_mesa, $capacidad, $ubicacion, $disponible, $id_usuario) {
        $query = "INSERT INTO " . $this->table . " (numero_mesa, capacidad, ubicacion, Disponible, id_usuario)
                  VALUES (:mesa, :capacidad, :ubicacion, :disponible, :usuario)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mesa', $numero_mesa);
        $stmt->bindParam(':capacidad', $capacidad);
        $stmt->bindParam(':ubicacion', $ubicacion);
        $stmt->bindParam(':disponible', $disponible, PDO::PARAM_INT);
        $stmt->bindParam(':usuario', $id_usuario, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Obtener todas las reservas (para admin)
    public function obtenerTodas() {
        $query = "SELECT r.*, u.Nombre, u.apellido FROM " . $this->table . " r
                  LEFT JOIN usuario u ON r.id_usuario = u.id_usuario
                  ORDER BY r.id_reservas DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener reservas de un usuario específico
    public function obtenerPorUsuario($id_usuario) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_usuario = :usuario ORDER BY id_reservas DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Editar reserva existente
    public function editar($id_reserva, $numero_mesa, $capacidad, $ubicacion, $disponible) {
        $query = "UPDATE " . $this->table . " SET 
                  numero_mesa = :mesa,
                  capacidad = :capacidad,
                  ubicacion = :ubicacion,
                  Disponible = :disponible
                  WHERE id_reservas = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mesa', $numero_mesa);
        $stmt->bindParam(':capacidad', $capacidad);
        $stmt->bindParam(':ubicacion', $ubicacion);
        $stmt->bindParam(':disponible', $disponible, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id_reserva, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Eliminar reserva
    public function eliminar($id_reserva) {
        $query = "DELETE FROM " . $this->table . " WHERE id_reservas = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id_reserva, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Obtener una reserva específica
    public function obtenerPorId($id_reserva) {
        $query = "SELECT * FROM " . $this->table . " WHERE id_reservas = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id_reserva, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function actualizar($id_reserva, $numero_mesa, $capacidad, $ubicacion) {
    $query = "UPDATE " . $this->table . " SET 
              numero_mesa = :mesa,
              capacidad = :capacidad,
              ubicacion = :ubicacion
              WHERE id_reservas = :id";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':mesa', $numero_mesa);
    $stmt->bindParam(':capacidad', $capacidad);
    $stmt->bindParam(':ubicacion', $ubicacion);
    $stmt->bindParam(':id', $id_reserva, PDO::PARAM_INT);

    return $stmt->execute();
}


}
?>
