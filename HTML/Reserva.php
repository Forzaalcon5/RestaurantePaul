<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/bootstrap.rtl.min.css">
   <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/style.css">
    <script src="../CSS/bootstrap-5.0.2-dist/js/bootstrap.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
        <div class="container-fluid">
            <img src="../img/Captura de pantalla 2025-03-13 064144.png" alt="Avatar Logo" style="width:80px;" class="rounded-pill"> 
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="./index.html">Incio</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="./menu.html">Menu</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="./SobreN.html">Sobre Nosotros</a>
            </li>  
            <li>
                <a class="nav-link" href="./Contacto.html">Contacto</a>
            </li>  
            <li>
                <a class="nav-link" href="./Reserva.html">Reserva</a>
            </li>
            <li>
                <a class="nav-link" href="./Domicilios.html">Domicilios</a>
            </li>
             <li>
               <a class="nav-link" href="./Register.html">Register</a>
            </li>
             <li>
               <a class="nav-link" href="./Login.html">Login</a>
            </li>
            </ul>
        </div>
        </div>
    </nav>
</head>
<style>
    /* Center the form on the page */
   
</style>
</head>
<body>
<main>
  
 <form action="../Controller/ReservasController.php" method="POST">

    <label for="numero_mesa">Número de Mesa</label>
    <input type="number" name="numero_mesa" id="numero_mesa" class="box" required>

    <label for="capacidad">Capacidad</label>
    <input type="number" name="capacidad" id="capacidad" class="box" required>

    <label for="ubicacion">Ubicación</label>
    <input type="text" name="ubicacion" id="ubicacion" class="box" required>

    <label for="disponible">Disponible</label>
<input type="checkbox" name="disponible" id="disponible" value="1" class="box">

    <button type="submit">CONFIRMAR RESERVA</button>

</form>


</main>

<!-- Button to trigger modal -->


<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">TARJETA DE PRESENTACION DE RESERVA</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h1>HOLAAAA</h1>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
</div>
<footer class="footer">
    <div class="footer-content">
      <div class="footer-logo">
        <img src="./img/logo.PNG" alt="Logo" class="logo-footer">
        <h3>Le Messie</h3>
      </div>
  
      <div class="footer-links">
        <h4>Enlaces</h4>
        <ul>
          <li><a href="index.html">Inicio</a></li>
          <li><a href="ACERCA DE.html">Sobre Nosotros</a></li>
          <li><a href="Menu.html">Menu</a></li>
          <li><a href="Reserva.html">Registro</a></li>
        </ul>
      </div>
  
      <div class="footer-social">
        <h4>Seguinos</h4>
        <div class="social-icons">
          <a href="#"><img src="./img/facebook.png" alt="Facebook"></a>
          <a href="#"><img src="./img/instagram.png" alt="Instagram"></a>
          <a href="#"><img src="./img/twitter.png" alt="Twitter"></a>
        </div>
      </div>
    </div>
  
    <div class="footer-bottom">
      <p>&copy; 2025 Le Messie Official  Todos los derechos reservados.</p>
    </div>
  </footer>


    </body>
</html>