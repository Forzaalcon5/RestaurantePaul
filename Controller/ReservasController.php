<?php
session_start();
require_once __DIR__ . '/../model/Reservas.php';

// Verificar sesión
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$reserva = new Reservas();

// Verificar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
    isset($_POST['numero_mesa']) &&
    isset($_POST['capacidad']) &&
    isset($_POST['ubicacion'])
) {
    $numero_mesa = $_POST['numero_mesa'];
    $capacidad = $_POST['capacidad'];
    $ubicacion = $_POST['ubicacion'];
    $disponible = isset($_POST['disponible']) ? 1 : 0;

    $id_usuario = $usuario['id_usuario']; // Usuario logueado

    if ($reserva->crear($numero_mesa, $capacidad, $ubicacion, $disponible, $id_usuario)) {
        header("Location: ../html/perfil.php");
        exit;
    } else {
        echo "Error al guardar la reserva.";
    }
} else {
    echo "Todos los campos son obligatorios.";
}
}

   
?>
