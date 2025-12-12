<?php
session_start();
require_once __DIR__ . '/../model/Reservas.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

// Solo admins pueden acceder
$usuario = $_SESSION['usuario'];
if ($usuario['rol'] !== 'Admin') {
    die("Acceso denegado. Esta sección es solo para administradores.");
}

$modelReservas = new Reservas();

// Obtener ID de la reserva
if (!isset($_GET['id'])) {
    die("ID de reserva no especificado.");
}

$id_reserva = intval($_GET['id']);

// Obtener datos de la reserva
$reserva = $modelReservas->obtenerPorId($id_reserva);
if (!$reserva) {
    die("Reserva no encontrada.");
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_mesa = intval($_POST['numero_mesa']);
    $capacidad = intval($_POST['capacidad']);
    $ubicacion = trim($_POST['ubicacion']);

    if ($modelReservas->actualizar($id_reserva, $numero_mesa, $capacidad, $ubicacion)) {
        header("Location: index.php?msg=reserva_actualizada");
        exit;
    } else {
        $error = "Error al actualizar la reserva. Inténtalo nuevamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/editarreserva.css">
</head>
<body>
    <div class="form-container">
        <h2>Editar Reserva #<?= htmlspecialchars($reserva['id_reservas']) ?></h2>

        <?php if (isset($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="">

            <label for="numero_mesa">Número de Mesa</label>
            <input 
                type="number" 
                name="numero_mesa" 
                id="numero_mesa" 
                value="<?= htmlspecialchars($reserva['numero_mesa']) ?>" 
                required
            >

            <label for="capacidad">Capacidad</label>
            <input 
                type="number" 
                name="capacidad" 
                id="capacidad" 
                value="<?= htmlspecialchars($reserva['capacidad']) ?>" 
                required
            >

            <label for="ubicacion">Ubicación</label>
            <input 
                type="text" 
                name="ubicacion" 
                id="ubicacion" 
                value="<?= htmlspecialchars($reserva['ubicacion']) ?>" 
                required
            >

            <button type="submit" class="btn-guardar">Actualizar Reserva</button>
        </form>
    </div>
</body>
</html>
