<?php
session_start();
require_once __DIR__ . '/../model/Reservas.php';

// Verificar sesión
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

$usuario = $_SESSION['usuario'];

// Traer reservas del usuario
$reservaModel = new Reservas();
$reservasUsuario = $reservaModel->obtenerPorUsuario($usuario['id_usuario']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/perfil.css"/>
   
</head>
<body>

<div class="dashboard">
    <!-- Perfil -->
    <div class="perfil-container">
        <div class="avatar-section">
            <div class="avatar-container">
                <?php if (!empty($usuario['imagen'])): ?>
                    <img src="../img/usuarios/<?= htmlspecialchars($usuario['imagen']) ?>" 
                         alt="<?= htmlspecialchars($usuario['Nombre']) ?>" class="avatar-image" width="120">
                <?php else: ?>
                    <img src="../img/perfil.jpg" alt="Foto por defecto" class="avatar-image" width="120">
                <?php endif; ?>
            </div>
        </div>

        <h2>Bienvenido, <?= htmlspecialchars($usuario['Nombre']) ?> <?= htmlspecialchars($usuario['apellido']) ?></h2>

        <a href="indexprincipal.php" class="btn btn-red">Volver al inicio</a>
        <a href="editarUsuarioRol.php?id=<?= $usuario['id_usuario'] ?>" class="btn">Editar Mi Perfil</a>
        <a href="Reserva.php" class="btn btn-red">Hacer Reserva</a>
        <a href="pedidos.php" class="btn btn-red">Hacer Pedido</a>
        <a href="Domicilio.php" class="btn btn-red">Hacer Domicilio</a>
        

    </div>

    <!-- Tabla de reservas -->
    <div class="reservas-container">
        <h3>Mis Reservas</h3>
        <table>
            <thead>
                <tr>
                    <th>ID Reserva</th>
                    <th>Número de Mesa</th>
                    <th>Capacidad</th>
                    <th>Ubicación</th>
                    <th>Disponible</th>
                  
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reservasUsuario)): ?>
                    <?php foreach ($reservasUsuario as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['id_reservas']) ?></td>
                            <td><?= htmlspecialchars($r['numero_mesa']) ?></td>
                            <td><?= htmlspecialchars($r['capacidad']) ?></td>
                            <td><?= htmlspecialchars($r['ubicacion']) ?></td>
                            <td><?= $r['disponible'] ? 'Sí' : 'No' ?></td>
                            <td>
                             
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No tienes reservas registradas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
