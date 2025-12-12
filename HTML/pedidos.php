<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Verificar la estructura real de tu proyecto
$base_dir = __DIR__; // C:\xampp\htdocs\johana-php-restaurante-main\Restaurante V2\html

// Intentar diferentes rutas posibles
$model_paths = [
    $base_dir . '/../model/platos.php',
    $base_dir . '/../model/plato.php',
    $base_dir . '/../model/Plato.php',
    $base_dir . '/model/PlatoModel.php',
    $base_dir . '/model/plato.php'
];

$model_loaded = false;
foreach ($model_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        $model_loaded = true;
        break;
    }
}

if (!$model_loaded) {
    die("Error: No se pudo encontrar el archivo del modelo Plato. Rutas probadas: " . implode(', ', $model_paths));
}

// Cargar el modelo de Pedido
require_once $base_dir . '/../model/pedido.php';

// Usar el nombre de clase correcto - verificar si es 'Plato' o 'PlatoModel'
if (class_exists('Plato')) {
    $platoModel = new Plato();
} elseif (class_exists('PlatoModel')) {
    $platoModel = new PlatoModel();
} else {
    die("Error: No se encontró la clase Plato o PlatoModel");
}

$pedidoModel = new PedidoModel();
$platos = $platoModel->obtenerTodosLosPlatos();

// Filtrar solo platos disponibles
$platosDisponibles = array_filter($platos, function($plato) {
    return $plato['disponible'] == 1;
});

// Manejar mensajes
$mensaje = '';
$tipoMensaje = '';
if (isset($_GET['success'])) {
    $tipoMensaje = 'success';
    switch ($_GET['success']) {
        case 'pedido_creado': $mensaje = '✅ Pedido realizado exitosamente'; break;
        case 'pedido_cancelado': $mensaje = '✅ Pedido cancelado exitosamente'; break;
    }
} elseif (isset($_GET['error'])) {
    $tipoMensaje = 'error';
    switch ($_GET['error']) {
        case 'platos_requeridos': $mensaje = '❌ Debes seleccionar al menos un plato'; break;
        case 'error_crear_pedido': $mensaje = '❌ Error al crear el pedido'; break;
        case 'no_autenticado': $mensaje = '❌ Debes iniciar sesión para hacer pedidos'; break;
        case 'error_cancelar_pedido': $mensaje = '❌ Error al cancelar el pedido'; break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Pedidos</title>
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/pedidos.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>🍽️ Sistema de Pedidos</h2>
            <p>Realiza tu pedido de manera fácil y rápida</p>
        </div>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo $tipoMensaje; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <!-- Formulario de Pedido -->
        <div class="form-section">
            <h3>➕ Realizar Nuevo Pedido</h3>
            <form method="POST" action="../controller/PedidoController.php" id="formulario-pedido">
                <input type="hidden" name="action" value="crear">
                <input type="hidden" name="pedido_data" id="pedido-data">

                <!-- Lista de Platos Disponibles -->
                <div class="platos-section">
                    <h4>🍴 Platos Disponibles</h4>
                    
                    <?php if (empty($platosDisponibles)): ?>
                        <p class="mensaje-vacio">No hay platos disponibles en este momento.</p>
                    <?php else: ?>
                        <div class="platos-grid">
                            <?php foreach ($platosDisponibles as $plato): ?>
                                <div class="plato-card" data-id="<?php echo $plato['id_menu']; ?>">
                                    <!-- Imagen del plato -->
                                    <div class="plato-imagen">
                                        <?php if (!empty($plato['imagen'])): ?>
                                            <?php 
                                            // Determinar el tipo de imagen (base64 o ruta de archivo)
                                            if (strpos($plato['imagen'], 'data:image') === 0) {
                                                // Es base64
                                                echo '<img src="' . $plato['imagen'] . '" alt="' . htmlspecialchars($plato['nombre_plato']) . '">';
                                            } else {
                                                // Es ruta de archivo
                                                echo '<img src="../img/platos/' . htmlspecialchars($plato['imagen']) . '" alt="' . htmlspecialchars($plato['nombre_plato']) . '">';
                                            }
                                            ?>
                                        <?php else: ?>
                                            <!-- Imagen por defecto -->
                                            <div class="imagen-default">
                                                🍽️
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="plato-info">
                                        <h5><?php echo htmlspecialchars($plato['nombre_plato']); ?></h5>
                                        <p class="plato-descripcion"><?php echo htmlspecialchars($plato['descripcion']); ?></p>
                                        <p class="plato-precio">$<?php echo number_format($plato['precio'], 2); ?></p>
                                    </div>
                                    <div class="cantidad-control">
                                        <button type="button" class="cantidad-btn disminuir">-</button>
                                        <span class="cantidad-display">0</span>
                                        <button type="button" class="cantidad-btn aumentar">+</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Resumen del Pedido -->
                <div class="resumen-section">
                    <h4>📋 Resumen de tu Pedido</h4>
                    <div id="lista-pedidos" class="lista-pedidos">
                        <p class="mensaje-vacio">No hay productos seleccionados</p>
                    </div>
                    <div class="total-pedido">
                        <strong>Total: $<span id="total">0.00</span></strong>
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary" id="confirmar-pedido" disabled>
                        ✅ Confirmar Pedido
                    </button>
                    <button type="button" class="btn btn-secondary" id="limpiar-pedido">
                        🗑️ Limpiar Pedido
                    </button>
                </div>
            </form>
        </div>

        <!-- Lista de Pedidos Existentes -->
        <div class="pedidos-section">
            <h3>📋 Mis Pedidos Recientes</h3>
            
            <?php 
            $pedidosUsuario = $pedidoModel->listarPedidosUsuario($_SESSION['usuario']['id_usuario']);
            if (empty($pedidosUsuario)): ?>
                <p class="mensaje-vacio">No tienes pedidos recientes.</p>
            <?php else: ?>
                <?php foreach ($pedidosUsuario as $pedido): ?>
                    <div class="pedido-card">
                        <div class="pedido-info">
                            <h4>Pedido #<?php echo $pedido['id_pedido']; ?></h4>
                            <p><strong>Fecha:</strong> <?php echo date('d M Y', strtotime($pedido['fecha'])); ?></p>
                            <p><strong>Hora:</strong> <?php echo date('H:i', strtotime($pedido['hora'])); ?></p>
                            <p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>
                            <p><strong>Estado:</strong> 
                                <span class="estado estado-<?php echo $pedido['estado']; ?>">
                                    <?php echo ucfirst($pedido['estado']); ?>
                                </span>
                            </p>
                            
                            <!-- Detalles del pedido -->
                            <?php 
                            $detalles = $pedidoModel->obtenerDetallePedido($pedido['id_pedido']);
                            if (!empty($detalles)): ?>
                                <div class="detalles-pedido">
                                    <strong>Detalles:</strong>
                                    <ul>
                                        <?php foreach ($detalles as $detalle): ?>
                                            <li>
                                                <?php echo $detalle['cantidad']; ?> x 
                                                <?php echo htmlspecialchars($detalle['nombre_plato']); ?> 
                                                - $<?php echo number_format($detalle['subtotal'], 2); ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="pedido-actions">
                            <?php if ($pedido['estado'] == 'pendiente'): ?>
                                <form method="POST" action="../controller/PedidoControlador.php" style="display: inline;">
                                    <input type="hidden" name="action" value="cancelar">
                                    <input type="hidden" name="id_pedido" value="<?php echo $pedido['id_pedido']; ?>">
                                    <button type="submit" class="btn btn-cancel" 
                                            onclick="return confirm('¿Estás seguro de que quieres cancelar este pedido?')">
                                        ❌ Cancelar
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="button-group">
            <a href="./indexprincipal.php" class="volver">← Volver al Inicio</a>
        </div>
    </div>

    <script>
        // El JavaScript permanece igual
        document.addEventListener('DOMContentLoaded', function() {
            const platos = document.querySelectorAll('.plato-card');
            const listaPedidos = document.getElementById('lista-pedidos');
            const totalElement = document.getElementById('total');
            const btnConfirmar = document.getElementById('confirmar-pedido');
            const btnLimpiar = document.getElementById('limpiar-pedido');
            const mensajeVacio = document.querySelector('.mensaje-vacio');
            const pedidoDataInput = document.getElementById('pedido-data');
            
            let pedido = {};
            let total = 0;
            
            // Precios y nombres de los platos
            const precios = {};
            const nombres = {};
            
            <?php foreach ($platosDisponibles as $plato): ?>
                precios[<?php echo $plato['id_menu']; ?>] = <?php echo $plato['precio']; ?>;
                nombres[<?php echo $plato['id_menu']; ?>] = '<?php echo addslashes($plato['nombre_plato']); ?>';
            <?php endforeach; ?>
            
            // Función para actualizar el resumen del pedido
            function actualizarResumen() {
                listaPedidos.innerHTML = '';
                total = 0;
                
                if (Object.keys(pedido).length === 0) {
                    listaPedidos.appendChild(mensajeVacio);
                    btnConfirmar.disabled = true;
                    totalElement.textContent = '0.00';
                    pedidoDataInput.value = '';
                    return;
                }
                
                let hayProductos = false;
                
                for (const id in pedido) {
                    if (pedido[id] > 0) {
                        hayProductos = true;
                        const item = document.createElement('div');
                        item.className = 'item-pedido';
                        
                        const cantidad = pedido[id];
                        const precio = precios[id];
                        const subtotal = cantidad * precio;
                        total += subtotal;
                        
                        item.innerHTML = `
                            <span class="item-nombre">${nombres[id]}</span>
                            <span class="item-cantidad">${cantidad} x $${precio.toFixed(2)}</span>
                            <span class="item-subtotal">$${subtotal.toFixed(2)}</span>
                        `;
                        
                        listaPedidos.appendChild(item);
                    }
                }
                
                if (hayProductos) {
                    totalElement.textContent = total.toFixed(2);
                    btnConfirmar.disabled = false;
                    
                    // Preparar datos para enviar al servidor
                    const pedidoArray = [];
                    for (const id in pedido) {
                        if (pedido[id] > 0) {
                            pedidoArray.push({
                                id_menu: parseInt(id),
                                cantidad: pedido[id]
                            });
                        }
                    }
                    pedidoDataInput.value = JSON.stringify(pedidoArray);
                } else {
                    listaPedidos.appendChild(mensajeVacio);
                    btnConfirmar.disabled = true;
                    totalElement.textContent = '0.00';
                    pedidoDataInput.value = '';
                }
            }
            
            // Añadir event listeners a los botones de cantidad
            platos.forEach(plato => {
                const id = plato.getAttribute('data-id');
                const btnAumentar = plato.querySelector('.aumentar');
                const btnDisminuir = plato.querySelector('.disminuir');
                const display = plato.querySelector('.cantidad-display');
                
                // Inicializar el pedido para este plato
                pedido[id] = 0;
                
                btnAumentar.addEventListener('click', function() {
                    pedido[id]++;
                    display.textContent = pedido[id];
                    actualizarResumen();
                });
                
                btnDisminuir.addEventListener('click', function() {
                    if (pedido[id] > 0) {
                        pedido[id]--;
                        display.textContent = pedido[id];
                        actualizarResumen();
                    }
                });
            });
            
            // Botón limpiar pedido
            btnLimpiar.addEventListener('click', function() {
                platos.forEach(plato => {
                    const id = plato.getAttribute('data-id');
                    const display = plato.querySelector('.cantidad-display');
                    pedido[id] = 0;
                    display.textContent = '0';
                });
                actualizarResumen();
            });
            
            // Validación del formulario
            document.getElementById('formulario-pedido').addEventListener('submit', function(e) {
                if (Object.keys(pedido).length === 0 || total === 0) {
                    e.preventDefault();
                    alert('Por favor, selecciona al menos un plato.');
                    return false;
                }
            });

            // Funcionalidad para mensajes de éxito/error
            setTimeout(() => {
                const mensajes = document.querySelectorAll('.mensaje');
                mensajes.forEach(mensaje => {
                    mensaje.style.transition = 'opacity 0.5s ease';
                    mensaje.style.opacity = '0';
                    setTimeout(() => mensaje.remove(), 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>