<?php
require_once "../model/pedido.php";
require_once "../model/platos.php";

if (!isset($_GET['id_pedido'])) {
    header("Location: pedidos.php?error=pedido_no_valido");
    exit;
}

$id_pedido = $_GET['id_pedido'];

$pedidoModel = new PedidoModel();
$pedido = $pedidoModel->obtenerDetallePedidoCompleto($id_pedido); // ← usa tu método real

if (!$pedido || count($pedido) == 0) {
    header("Location: pedidos.php?error=pedido_no_encontrado");
    exit;
}

// INFO GENERAL DEL PEDIDO (viene repetida, así que tomo la primera fila)
$info = $pedido[0];

// LISTAR PLATOS
$platoModel = new Plato();
$platos = $platoModel->obtenerTodosLosPlatos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Pedido</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2>Editar Pedido</h2>

<form action="../Controller/PedidoController.php" method="POST">

    <input type="hidden" name="action" value="actualizar">
    <input type="hidden" name="id_pedido" value="<?= $info['id_pedido'] ?>">

    <label>Cliente:</label>
    <input type="text" value="<?= $info['usuario_nombre'] ?>" readonly>

    <label>Estado:</label>
    <select name="estado" required>
        <option value="pendiente"   <?= $info['estado']=='pendiente' ? 'selected' : '' ?>>Pendiente</option>
        <option value="confirmado"  <?= $info['estado']=='confirmado' ? 'selected' : '' ?>>Confirmado</option>
        <option value="completado"  <?= $info['estado']=='completado' ? 'selected' : '' ?>>Completado</option>
        <option value="cancelado"   <?= $info['estado']=='cancelado' ? 'selected' : '' ?>>Cancelado</option>
    </select>

    <h3>Platos del Pedido</h3>

    <?php foreach ($pedido as $detalle): ?>
        <div class="detalle-box">

            <label>Plato:</label>
            <select name="platos[<?= $detalle['id_menu'] ?>][id_menu]" required>
                <?php foreach ($platos as $p): ?>
                    <option value="<?= $p['id_menu'] ?>"
                        <?= ($detalle['id_menu'] == $p['id_menu']) ? 'selected' : '' ?>>
                        <?= $p['nombre_plato'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Cantidad:</label>
            <input type="number" 
                   name="platos[<?= $detalle['id_menu'] ?>][cantidad]" 
                   min="1" 
                   value="<?= $detalle['cantidad'] ?>" 
                   required>

        </div>
        <hr>
    <?php endforeach; ?>

    <br>
    <button type="submit">Guardar Cambios</button>
    <a href="pedidos.php">Cancelar</a>

</form>

</body>
</html>
