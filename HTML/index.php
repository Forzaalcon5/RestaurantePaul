<?php
session_start();
require_once __DIR__ . '/../model/usuario.php';
require_once '../model/platos.php';
require_once '../model/Reservas.php';
require_once '../model/pedido.php';
require_once '../model/Domicilio.php';

// Modelos
$modelPedidos = new PedidoModel();
$pedidos = $modelPedidos->obtenerTodosLosPedidos();

$modelPlatos = new Plato();
$platos = $modelPlatos->obtenerTodosLosPlatos(); 

$modelReservas = new Reservas();
$reservas = $modelReservas->obtenerTodas();

$modelDomicilios = new Domicilio();
$domicilios = $modelDomicilios->obtenerTodos();

// Verifica sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.php");
    exit;
}

$usuario = $_SESSION['usuario'];
$userModel = new UsuarioModel();

// Solo admins
if ($usuario['rol'] !== 'Admin') {
    die("Acceso denegado. Solo administradores.");
}

// Acciones
if (isset($_GET['action'])) {
    $action = $_GET['action'];

    // Eliminar usuario
    if ($action === 'eliminar' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        if ($id === intval($usuario['id_usuario'])) {
            echo "❌ No puedes eliminar tu propia cuenta.";
            exit;
        }
        if ($userModel->eliminarUsuario($id)) {
            header("Location: index.php?msg=eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el usuario.";
        }
    }

    // Eliminar plato
    if ($action === 'eliminarPlato' && isset($_GET['id'])) {
        $id_plato = intval($_GET['id']);
        if ($modelPlatos->eliminarPlato($id_plato)) {
            header("Location: index.php?msg=plato_eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el plato.";
        }
    }

    // Eliminar reserva
    if ($action === 'eliminarReserva' && isset($_GET['id'])) {
        $id_reserva = intval($_GET['id']);
        if ($modelReservas->eliminar($id_reserva)) {
            header("Location: index.php?msg=reserva_eliminada");
            exit;
        } else {
            echo "❌ Error al eliminar la reserva.";
        }
    }

    // Eliminar pedido
    if ($action === 'eliminarPedido' && isset($_GET['id'])) {
        $id_pedido = intval($_GET['id']);
        if ($modelPedidos->eliminarPedido($id_pedido)) {
            header("Location: index.php?msg=pedido_eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el pedido.";
        }
    }

    // Cancelar pedido
    if ($action === 'cancelarPedido' && isset($_GET['id'])) {
        $id_pedido = intval($_GET['id']);
        if ($modelPedidos->actualizarEstadoPedido($id_pedido, 'cancelado')) {
            header("Location: index.php?msg=pedido_cancelado");
            exit;
        } else {
            echo "❌ Error al cancelar el pedido.";
        }
    }

    // Actualizar estado pedido
    if ($action === 'actualizarEstadoPedido' && isset($_GET['id'], $_GET['estado'])) {
        $id_pedido = intval($_GET['id']);
        $estado = $_GET['estado'];
        if ($modelPedidos->actualizarEstadoPedido($id_pedido, $estado)) {
            header("Location: index.php?msg=estado_pedido_actualizado");
            exit;
        } else {
            echo "❌ Error al actualizar el estado del pedido.";
        }
    }

    // Actualizar domicilio
    if ($action === 'actualizarDomicilio' && isset($_GET['id'])) {
        $id_domicilio = intval($_GET['id']);
        $direccion = $_POST['direccion'] ?? '';
        $contacto = $_POST['contacto'] ?? '';
        if ($modelDomicilios->actualizar($id_domicilio, $direccion, $contacto)) {
            header("Location: index.php?msg=domicilio_actualizado");
            exit;
        } else {
            echo "❌ Error al actualizar domicilio.";
        }
    }

    // Actualizar estado domicilio
    if ($action === 'actualizarEstadoDomicilio' && isset($_GET['id'], $_GET['estado'])) {
        $id_domicilio = intval($_GET['id']);
        $estado = $_GET['estado'];
        if ($modelDomicilios->actualizarEstado($id_domicilio, $estado)) {
            header("Location: index.php?msg=estado_domicilio_actualizado");
            exit;
        } else {
            echo "❌ Error al actualizar estado del domicilio.";
        }
    }

    // Eliminar domicilio
    if ($action === 'eliminarDomicilio' && isset($_GET['id'])) {
        $id_domicilio = intval($_GET['id']);
        if ($modelDomicilios->eliminar($id_domicilio)) {
            header("Location: index.php?msg=domicilio_eliminado");
            exit;
        } else {
            echo "❌ Error al eliminar el domicilio.";
        }
    }

    // Editar usuario
    if ($action === 'editar' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        header("Location: editarUsuario.php?id=$id");
        exit;
    }

    // Editar plato
    if ($action === 'editarPlato' && isset($_GET['id'])) {
        $id_plato = intval($_GET['id']);
        header("Location: editarPlato.php?id=$id_plato");
        exit;
    }
}

// Obtener lista de usuarios
$usuarios = $userModel->listarusuarios();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/indexadmin.css">
</head>
<body>

<div class="dashboard">
    <div class="perfil-container">
        <h2>Bienvenido, <?= htmlspecialchars($usuario['Nombre']) ?> (<?= $usuario['rol'] ?>)</h2>
        <a href="../html/RegistrarUsuarios.php" class="btn">Registrar Usuario</a>
        <a href="../Controller/logout.php" class="btn btn-red">Cerrar Sesión</a>
    </div>

    <!-- USUARIOS -->
    <div class="usuarios-container">
        <h3>Usuarios Registrados</h3>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
            <p class="msg success">✅ Usuario eliminado correctamente.</p>
        <?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id_usuario'] ?></td>
                        <td><?= htmlspecialchars($u['Nombre'] . ' ' . $u['apellido']) ?></td>
                        <td><?= htmlspecialchars($u['Correo']) ?></td>
                        <td><?= htmlspecialchars($u['rol']) ?></td>
                        <td>
                            <a href="index.php?action=editar&id=<?= $u['id_usuario'] ?>" class="btn">Editar</a>
                            <a href="index.php?action=eliminar&id=<?= $u['id_usuario'] ?>" class="btn btn-red" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($usuarios)): ?>
                    <tr><td colspan="5">No hay usuarios registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PLATOS -->
    <div class="platos-container">
        <h3>Platos Registrados</h3>
        <a href="../html/formulariomenu.php" class="btn" style="margin-bottom: 15px;">Registrar Plato</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Disponible</th>
                    <th>Imagen</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($platos)): ?>
                    <?php foreach ($platos as $p): ?>
                        <tr>
                            <td><?= $p['id_menu'] ?></td>
                            <td><?= htmlspecialchars($p['nombre_plato']) ?></td>
                            <td><?= htmlspecialchars($p['descripcion']) ?></td>
                            <td>$<?= number_format($p['precio'], 2) ?></td>
                            <td><?= $p['disponible'] ? 'Sí' : 'No' ?></td>
                            <td>
                                <?php if (!empty($p['imagen'])): ?>
                                    <img src="../img/platos/<?= $p['imagen'] ?>" alt="<?= htmlspecialchars($p['nombre_plato']) ?>" style="max-width:100px; max-height:80px;">
                                <?php else: ?>
                                    Sin imagen
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="index.php?action=editarPlato&id=<?= $p['id_menu'] ?>" class="btn">Editar</a>
                                <a href="index.php?action=eliminarPlato&id=<?= $p['id_menu'] ?>" class="btn btn-red" onclick="return confirm('¿Seguro?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">No hay platos registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- RESERVAS -->
    <div class="reservas-container">
        <h3>Reservas Registradas</h3>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'reserva_eliminada'): ?>
            <p class="msg success">✅ Reserva eliminada correctamente.</p>
        <?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Mesa</th>
                    <th>Capacidad</th>
                    <th>Ubicación</th>
                    <th>Disponible</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($reservas)): ?>
                    <?php foreach ($reservas as $r): ?>
                        <tr>
                            <td><?= $r['id_reservas'] ?></td>
                            <td><?= $r['numero_mesa'] ?></td>
                            <td><?= $r['capacidad'] ?></td>
                            <td><?= $r['ubicacion'] ?></td>
                            <td><?= $r['disponible'] ? 'Sí' : 'No' ?></td>
                            <td>
                                <a href="editarReserva.php?id=<?= $r['id_reservas'] ?>" class="btn">Editar</a>
                                <a href="index.php?action=eliminarReserva&id=<?= $r['id_reservas'] ?>" class="btn btn-red" onclick="return confirm('¿Seguro?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">No hay reservas registradas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- PEDIDOS -->
    <div class="pedidos-container">
        <h3>📦 Pedidos Registrados</h3>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'estado_pedido_actualizado'): ?>
            <div class="msg success">✅ Estado del pedido actualizado correctamente</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'pedido_cancelado'): ?>
            <div class="msg success">✅ Pedido cancelado correctamente</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'pedido_eliminado'): ?>
            <div class="msg success">✅ Pedido eliminado correctamente</div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pedidos)): ?>
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td>#<?= $pedido['id_pedido'] ?></td>
                            <td><?= date('d/m/Y', strtotime($pedido['fecha'])) ?></td>
                            <td><?= date('H:i', strtotime($pedido['hora'])) ?></td>
                            <td><?= htmlspecialchars($pedido['usuario_nombre']) ?></td>
                            <td><?= htmlspecialchars($pedido['usuario_email']) ?></td>
                            <td><?= $pedido['total_items'] ?> ITEMS</td>
                            <td>$<?= number_format($pedido['total_pedido'], 2) ?></td>
                            <td>
                                <span class="status-badge status-<?= $pedido['estado'] ?>"><?= strtoupper($pedido['estado']) ?></span>
                            </td>
                            <td>
                                <select onchange="actualizarEstado(<?= $pedido['id_pedido'] ?>, this.value)">
                                    <option value="pendiente" <?= $pedido['estado']==='pendiente'?'selected':'';?>>PENDIENTE</option>
                                    <option value="confirmado" <?= $pedido['estado']==='confirmado'?'selected':'';?>>CONFIRMADO</option>
                                    <option value="completado" <?= $pedido['estado']==='completado'?'selected':'';?>>COMPLETADO</option>
                                    <option value="cancelado" <?= $pedido['estado']==='cancelado'?'selected':'';?>>CANCELADO</option>
                                </select>
                                <a href="index.php?action=cancelarPedido&id=<?= $pedido['id_pedido'] ?>" class="btn btn-small btn-red" onclick="return confirm('¿Seguro?')">❌</a>
                                <a href="index.php?action=eliminarPedido&id=<?= $pedido['id_pedido'] ?>" class="btn btn-small btn-red" onclick="return confirm('¿Seguro?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9">No hay pedidos registrados</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- DOMICILIOS -->
    <div class="domicilios-container">
        <h3>🚚 Domicilios Registrados</h3>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'estado_domicilio_actualizado'): ?>
            <div class="msg success">✅ Estado del domicilio actualizado correctamente</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'domicilio_eliminado'): ?>
            <div class="msg success">✅ Domicilio eliminado correctamente</div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pedido ID</th>
                    <th>Usuario</th>
                    <th>Contacto</th>
                    <th>Dirección</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($domicilios)): ?>
                    <?php foreach ($domicilios as $d): ?>
                        <tr>
                            <td><?= $d['id_domicilio'] ?></td>
                            <td>#<?= $d['id_pedido'] ?></td>
                            <td><?= htmlspecialchars($d['Nombre'].' '.$d['apellido']) ?></td>
                            <td><?= htmlspecialchars($d['contacto_entrega']) ?></td>
                            <td><?= htmlspecialchars($d['direccion_entrega']) ?></td>
                            <td>
                                <span class="status-badge status-<?= $d['estado'] ?>"><?= strtoupper($d['estado']) ?></span>
                            </td>
                            <td>
                                <select onchange="actualizarEstadoDomicilio(<?= $d['id_domicilio'] ?>, this.value)">
                                    <option value="pendiente" <?= $d['estado']==='pendiente'?'selected':'';?>>PENDIENTE</option>
                                    <option value="en camino" <?= $d['estado']==='en camino'?'selected':'';?>>EN CAMINO</option>
                                    <option value="entregado" <?= $d['estado']==='entregado'?'selected':'';?>>ENTREGADO</option>
                                </select>
                                <a href="index.php?action=eliminarDomicilio&id=<?= $d['id_domicilio'] ?>" class="btn btn-small btn-red" onclick="return confirm('¿Seguro?')">🗑️</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">No hay domicilios registrados</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
function actualizarEstado(idPedido, estado) {
    if(confirm('¿Deseas actualizar el estado del pedido?')) {
        window.location.href = `index.php?action=actualizarEstadoPedido&id=${idPedido}&estado=${estado}`;
    }
}
function actualizarEstadoDomicilio(id, estado) {
    if(confirm('¿Deseas actualizar el estado del domicilio?')) {
        window.location.href = `index.php?action=actualizarEstadoDomicilio&id=${id}&estado=${estado}`;
    }
}
</script>

</body>
</html>
