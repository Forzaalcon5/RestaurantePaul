<?php
session_start();
require_once __DIR__ . '/../model/Usuario.php';
require_once __DIR__ . '/../model/Domicilio.php';
require_once __DIR__ . '/../model/pedido.php';

// Verificar que el usuario esté logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

$usuario = $_SESSION['usuario'];

// Solo admins
if ($usuario['rol'] !== 'Admin') {
    die("Acceso denegado. Solo administradores.");
}

$domicilioModel = new Domicilio();
$pedidoModel = new PedidoModel();

// Variables por defecto
$id_domicilio = $id_pedido = $direccion_entrega = $contacto_entrega = $estado = '';
$accion = 'crear';

// Editar domicilio
if (isset($_GET['id'])) {
    $id_domicilio = intval($_GET['id']);
    $domicilio = $domicilioModel->obtenerPorId($id_domicilio);

    if ($domicilio) {
        $id_pedido = $domicilio['id_pedido'];
        $direccion_entrega = $domicilio['direccion_entrega'];
        $contacto_entrega = $domicilio['contacto_entrega'];
        $estado = $domicilio['estado'];
        $accion = 'editar';
    }
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pedido = $_POST['id_pedido'];
    $direccion_entrega = $_POST['direccion_entrega'];
    $contacto_entrega = $_POST['contacto_entrega'];
    $estado = $_POST['estado'] ?? 'pendiente';

    if ($_POST['accion'] === 'crear') {
        if ($domicilioModel->crearDomicilio($id_pedido, $direccion_entrega, $contacto_entrega, $estado)) {
            header("Location: index.php?msg=domicilio_creado");
            exit;
        } else {
            $error = "Error al crear el domicilio.";
        }
    } elseif ($_POST['accion'] === 'editar' && isset($_POST['id_domicilio'])) {
        $id_domicilio = intval($_POST['id_domicilio']);
        if ($domicilioModel->actualizarDomicilio($id_domicilio, $id_pedido, $direccion_entrega, $contacto_entrega, $estado)) {
            header("Location: index.php?msg=domicilio_actualizado");
            exit;
        } else {
            $error = "Error al actualizar el domicilio.";
        }
    }
}

// Obtener todos los pedidos para el select
$pedidos = $pedidoModel->obtenerTodosLosPedidos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/Domicilio.css">

    <meta charset="UTF-8">
    <title><?= ucfirst($accion) ?> Domicilio</title>
   
</head>
<body>
    <div class="form-container">
        <h2><?= ucfirst($accion) ?> Domicilio</h2>

        <?php if (!empty($error)) : ?>
            <p class="msg error"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="accion" value="<?= $accion ?>">
            <?php if ($accion === 'editar'): ?>
                <input type="hidden" name="id_domicilio" value="<?= $id_domicilio ?>">
            <?php endif; ?>

            <label for="id_pedido">Pedido:</label>
            <select name="id_pedido" id="id_pedido" required>
                <option value="">-- Seleccionar Pedido --</option>
                <?php foreach ($pedidos as $p): ?>
                    <option value="<?= $p['id_pedido'] ?>" <?= $p['id_pedido'] == $id_pedido ? 'selected' : '' ?>>
                        Pedido #<?= $p['id_pedido'] ?> - <?= htmlspecialchars($p['usuario_nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="direccion_entrega">Dirección de Entrega:</label>
            <input type="text" name="direccion_entrega" id="direccion_entrega" value="<?= htmlspecialchars($direccion_entrega) ?>" required>

            <label for="contacto_entrega">Contacto de Entrega:</label>
            <input type="text" name="contacto_entrega" id="contacto_entrega" value="<?= htmlspecialchars($contacto_entrega) ?>" required>

            <label for="estado">Estado:</label>
            <select name="estado" id="estado">
                <option value="pendiente" <?= $estado === 'pendiente' ? 'selected' : '' ?>>PENDIENTE</option>
                <option value="en camino" <?= $estado === 'en camino' ? 'selected' : '' ?>>EN CAMINO</option>
                <option value="entregado" <?= $estado === 'entregado' ? 'selected' : '' ?>>ENTREGADO</option>
            </select>

            <button type="submit" class="btn"><?= ucfirst($accion) ?> Domicilio</button>
            <a href="index.php" class="btn btn-red">Cancelar</a>
        </form>
    </div>
</body>
</html>
