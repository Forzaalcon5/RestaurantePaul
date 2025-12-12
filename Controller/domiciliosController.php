<?php
session_start();
require_once __DIR__ . '/../model/domicilio.php';

$domicilioModel = new Domicilio();

if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Eliminar domicilio
    if ($action === 'eliminar' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        if ($domicilioModel->eliminarDomicilio($id)) {
            header("Location: ../HTML/index.php?msg=domicilio_eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el domicilio";
        }
    }

    // Actualizar estado desde select
    if ($action === 'actualizarEstado' && isset($_GET['id'], $_GET['estado'])) {
        $id = intval($_GET['id']);
        $estado = $_GET['estado'];
        if ($domicilioModel->actualizarEstado($id, $estado)) {
            header("Location: ../HTML/index.php?msg=estado_domicilio_actualizado");
            exit;
        } else {
            echo "❌ Error al actualizar el estado";
        }
    }
}

// Obtener todos los domicilios para listarlos en el index
$domicilios = $domicilioModel->obtenerTodos();
?>
