<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/index.css">
    <link rel="stylesheet" href="../CSS/bootstrap-5.0.2-dist/css/bootstrap.rtl.min.css">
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
               <a class="nav-link" href="./Register.php">Register</a>
            </li>
             <li>
               <a class="nav-link" href="./Login.php">Login</a>
            </li>
            <li>
              <a class="nav-link" href="./perfil.php">Perfil</a>

            </li> 
            <li>
                <a href="../Controller/logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </li>
            </ul>
        </div>
        </div>
    </nav>
    <div class="contenedor">
        <div class="animacion"></div>
        <div class="animacion2"></div>
        <div class="animacion3"></div>
        <div class="animacion4"></div>
        
     </div>
     <div class="container">
        <h1 class="text">Bienvenidos</h1>

        <h1 class="text1">Nuestra Recomendacion</h1>

        <div id="demo" class="carousel slide" data-bs-ride="carousel">

            <!-- Indicators/dots -->
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
              <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
              <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
            </div>
            
            <!-- The slideshow/carousel -->
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="/JP/img/Platof 1.JPG" alt="Los Angeles" class="d-block" style="width:100%">
                <div class="carousel-caption">
                  <h3>Pasta</h3>
                  <p>Muy Buena para el apetito</p>
                </div>
              </div>
              <div class="carousel-item">
                <img src="/JP/img/platof2.JPG" alt="Chicago" class="d-block" style="width:100%">
                <div class="carousel-caption">
                  <h3>Lasagna</h3>
                  <p>Recomendada papu</p>
                </div> 
              </div>
              <div class="carousel-item">
                <img src="/JP/img/Entrada 2.JPG" alt="New York" class="d-block" style="width:100%">
                <div class="carousel-caption">
                  <h3>Ñoquis</h3>
                  <p>Buena para entrar</p>
                </div>  
              </div>
            </div>
            
            <!-- Left and right controls/icons -->
            <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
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
              <a href="#"><img src="../img/facebook-png-icon-follow-us-facebook-1.png" alt="Facebook"></a>
              <a href="#"><img src="../img/Instagram-Logo-2016.png" alt="Instagram"></a>
              <a href="#"><img src="../img/twitter.png" alt="Twitter"></a>
            </div>
          </div>
        </div>
      
        <div class="footer-bottom">
          <p>&copy; 2025 Le Messie Official  Todos los derechos reservados.</p>
        </div>
      </footer>
    
    
</body>
</html>