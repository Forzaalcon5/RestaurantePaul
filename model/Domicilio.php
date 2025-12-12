<?php
require_once 'pedido.php';

class Domicilio {
    private $db;

    public function __construct() {
        $this->db = new mysqli("localhost", "root", "", "restaurante");
        if ($this->db->connect_error) {
            die("Conexión fallida: " . $this->db->connect_error);
        }
    }

    // Obtener todos los domicilios con información del pedido
    public function obtenerTodos() {
        $sql = "SELECT d.*, p.id_usuario, p.fecha, p.hora, u.Nombre, u.apellido, u.Correo
                FROM domicilios d
                JOIN Pedidos p ON d.id_pedido = p.id_pedido
                JOIN usuario u ON p.id_usuario = u.id_usuario
                ORDER BY d.fecha_creacion DESC";
        $result = $this->db->query($sql);

        $domicilios = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $domicilios[] = $row;
            }
        }
        return $domicilios;
    }

    // Actualizar domicilio
    public function actualizar($id_domicilio, $direccion, $contacto) {
        $stmt = $this->db->prepare("UPDATE domicilios SET direccion_entrega=?, contacto_entrega=? WHERE id_domicilio=?");
        $stmt->bind_param("ssi", $direccion, $contacto, $id_domicilio);
        return $stmt->execute();
    }

    // Actualizar estado del domicilio
    public function actualizarEstado($id_domicilio, $estado) {
        $stmt = $this->db->prepare("UPDATE domicilios SET estado=? WHERE id_domicilio=?");
        $stmt->bind_param("si", $estado, $id_domicilio);
        return $stmt->execute();
    }

    // Obtener domicilio por ID
    public function obtenerPorId($id_domicilio) {
        $stmt = $this->db->prepare("SELECT * FROM domicilios WHERE id_domicilio=?");
        $stmt->bind_param("i", $id_domicilio);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Eliminar domicilio
    public function eliminar($id_domicilio) {
        $stmt = $this->db->prepare("DELETE FROM domicilios WHERE id_domicilio=?");
        $stmt->bind_param("i", $id_domicilio);
        return $stmt->execute();
    }
    // Crear un nuevo domicilio
public function crearDomicilio($id_pedido, $direccion, $contacto) {
    $stmt = $this->db->prepare("INSERT INTO domicilios (id_pedido, direccion_entrega, contacto_entrega, estado) VALUES (?, ?, ?, 'pendiente')");
    $stmt->bind_param("iss", $id_pedido, $direccion, $contacto);
    return $stmt->execute();
}

}
