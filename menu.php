
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/menu.css">
    <link rel="stylesheet" href="./assets/css/Estilos.css">
    <link rel="stylesheet" href="./assets/css/bootstrap.css">
    <link rel="stylesheet" href="./assets/css/master.css">
    <script src="https://kit.fontawesome.com/41bcea2ae3.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <title>Pizza la paz</title>
    
</head>
<body>

    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <img src="./assets/image/logo2.jpg" alt="Bootstrap" width="180" height="120">
                
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                <li><a href="./inicio/index.php">Inicio</a></li>
                <li><a href="./servicios/index.php">Servicios</a></li>
                <li><a href="./sobrenosotros/index.php">Sobre Nosotros</a></li>
                <li><a href="./contacto/index.php">Contacto</a></li>
                <li><a href="./administrador/Login.php">Administrador</a></li>
             <!---  <li><a href="./cerrar.php">Cerrar session</a></li> -->
            </ul>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.querySelector('.menu-items');
            menu.classList.toggle('active');
        }
    </script>

<!--- con este incluimos el footer de la optra pagina-->
<?php
include"footer.php"
?>

<br>

<div class="container">
        <hr>
       <center>
         <!--codigo para poner canciones dentro del la pagina mp3 y wav-->
         <b>Aqui puedes escuchar la musica de la casa mas grande de la ciudad de mexico <mark> <span style="color #ffff">Pitza Planeta </span> </mark><b/><br>
         <audio controls autoplay loop> <!--si quitamos el "autoplay"al momento de recargar ya no sonara y el termino loop es para volver a reproducir al terminar y mute para cargar en silencio-->
            <source src="./audio/Pizza Planet Rock (320 kbps).mp3" type="audio/mpeg">
            tu audio no es compatible con navegador en html
        </audio>
                 <!--hasta aqui termina el codigo de  musica -->
        </center>
        <hr>
    </div>


<center>
    <h1>Mostrador de Nuestro Planeta</h1>
</center>
<br>
<!--codigo de tarjetas de mostrador-->
    <div class="container">
    <div class="row">
<?php
// Incluir la conexión a la base de datos
include("./db/db.php");

// Realizar la consulta
$sql = "SELECT * FROM mostrador";
$result = $conexion->query($sql);

// Verificar si hay resultados
if ($result->num_rows > 0) {
    // Recorrer los resultados
    while($libro = $result->fetch_assoc()) {
?>

    
<!-- Cada tarjeta estará dentro de una columna de 3 en tamaño mediano (col-md-3) -->
<div class="col-md-3 mb-4">
            <div class="card">
                <img class="card-img-top" src="./assets/img/<?php echo $libro['imagen']; ?>" width="100" height="210" alt="">

                <div class="card-body">
                    <h4 class="card-title"> <?php echo $libro['nombre']; ?> </h4>
                    <a> <?php echo $libro['pais']; ?> </a>
                    <br>
                    <a> <?php echo $libro['fecha']; ?> </a>
                    <br>
                    <a class="btn btn-primary" href="https://goalkicker.com/" role="button">Ver más</a>
                </div>
            </div>
        </div>
    
<?php
    }
} else {
    echo "No hay registros.";
}
?>
</div>
</div>
















    
<footer>

        <div class="container__footer">
            <div class="box__footer">
                <div class="logo">
                    <img src="./assets/image/Angelpreuss.png" alt="">
                </div>
                <div class="terms">
                    <p>Pizza Planeta México es una destacada pizzería que ofrece una experiencia culinaria única en el país. Con un menú que combina recetas tradicionales con innovaciones contemporáneas, cada pizza se prepara con ingredientes frescos y de alta calidad. La pasión por la perfección se refleja en su masa artesanal y en las variadas opciones de cobertura. Además de sus deliciosas pizzas, el local proporciona un ambiente acogedor y familiar, ideal para disfrutar en compañía. Pizza Planeta se ha convertido en un lugar de referencia para los amantes de la buena pizza en México, destacándose por su atención al cliente y su compromiso con la excelencia. Cada visita a Pizza Planeta es una celebración de sabores y una promesa de satisfacción
                    .</p>
                </div>
            </div>
            <div class="box__footer">
                <h2>Soluciones</h2>
                <a href="https://www.google.com">App Desarrollo</a>
                <a href="#">App Marketing</a>
                <a href="#">IOS Desarrollo</a>
                <a href="#">Android Desarrollo</a>
            </div>

            <div class="box__footer">
                <h2>Compañia</h2>
                <a href="#">Acerca de</a>
                <a href="#">Trabajos</a>
                <a href="#">Procesos</a>
                <a href="#">Servicios</a>              
            </div>

            <div class="box__footer">
                <h2>Redes Sociales</h2>
                <a href="#"> <i class="fab fa-facebook-square"></i> Facebook</a>
                <a href="#"><i class="fab fa-twitter-square"></i> Twitter</a>
                <a href="#"><i class="fab fa-linkedin"></i> Linkedin</a>
                <a href="#"><i class="fab fa-instagram-square"></i> Instagram</a>
            </div>

        </div>

        <div class="box__copyright">
            <hr>
            <p>Todos los derechos reservados © 2024 <b>Angel Ulises Jimenez Carrales</b></p>
        </div>
    </footer>

    
<!---<p>© 2023 Pagina Publica la paz (Ciudad de Mexico), Todos los derechos reservados </p>-->
     
     
<script src="./assets/js/bootstrap.bundle.js"></script>
<script src="./assets/js/funciones.js"></script>
     

</body>
</html>
