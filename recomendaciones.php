<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="InicioGreg.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <header class="header">
        <div class="container">
        <div class="logo">
<h1>Pernambucanos</h1>

        </div>
        <nav class="menu">
<a href="InicioGreg.html">Inicio</a>
<a href="Menu.html">Menú</a>
<a href="recomendaciones.php">Recomendaciones</a>
<a href="historia.html">Historia</a>
        </nav>
        </div>

        </nav>
    </header>
    
    <div class="container-form">
<h2>Recomendaciones</h2>
<p>"Gracias por estar aquí. Estamos trabajando constantemente para mejorar esta web y tu opinión es fundamental. Si tienes alguna recomendación, idea o simplemente quieres contarnos qué te gustaría ver en el futuro, por favor, déjanos tu comentario. ¡Ayúdanos a hacer de este un lugar mejor para ti!"</p>
<a href="#"> <i class="fa-solid fa-headphones"></i>
+504 9237-4463
</a>
<a href="#"><i class="fa-solid fa-envelope"></i>
pernambucanos@gmail.com
</a>    
<a href="#" ><i class="fa-solid fa-location-dot"></i>
Barrio las acacias, Choluteca   
</a>
<form method="post" action="recomendaciones.php" autocomplete="off">
<input type="text" name="nombre"
placeholder="Ingresa tu nombre"
class="campo">
<input type="email" name="email"
placeholder="Ingresa tu correo"
class="campo">
<textarea name="mensaje"
placeholder="Ingresa mensaje">
</textarea>
<input type="submit" name="enviar" value="Enviar mensaje"
class="btn-enviar">
</form>
</div>

 <?php 
        include("registrar.php");
        ?>

<footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>Sobre nosotros</h3>
                <p>Somos una empresa dedicada a la calidad y el buen servicio.
                </p>
                <ul>
                    <li><a href="historia.html"><font color="yellow">Leer mas</font></a></li>
            </div>
            <div class="footer-section">
                <h3>Enlaces rápidos</h3>
                <ul>
                    <li><a href="InicioGreg.html">Inicio</a></li>
                    <li><a href="Menu.html">Men&uacute;</a></li>
                    <li><a href="recomendaciones.php">Recomendaciones</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contacto</h3>
                <p>Teléfono: +504 9237-4463</p>
                <p>Email: pernambucanos@gmail.com</p>
            </div>
            <div class="footer-section social">
                <h3>Síguenos</h3>
   <a href="https://www.facebook.com/share/1DUTD7QWPQ/" class="btn-fb" target="_blank">
    <i class="fab fa-facebook-f"></i>
</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Pernambucanos. Todos los derechos reservados.</p>
        </div>
    </footer>

    <div class="resolucion">
        <div class="desktop">
        </div>
        <div class="tablet">
        </div>
        <div class="movil">
        </div>
    </div>
</body>
</html>