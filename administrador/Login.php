<!--- con  este codigo php manda mensaje de alerta de cerrar sesion exitosa el administrador-->
<?php
if (isset($_GET['mensaje']) && $_GET['mensaje'] == 3) {
    echo "<script>alert('Sesión cerrada exitosamente.');</script>";
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    <link rel="stylesheet" href="../assets/css/login.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="shortcut icon" href="../assets/img/favicon.ico" type="image/x-icon">

    <script src="https://kit.fontawesome.com/eb496ab1a0.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <title>Inicio</title>
    
</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
            <img src="../assets/image/pizza6.jpg" alt="Bootstrap" width="180" height="120">
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                
            <li><a href="../menu.php">regresar a menu</a></li>
            </ul>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.querySelector('.menu-items');
            menu.classList.toggle('active');
        }
    </script>




<div class="container">

<?php
    error_reporting(0);
    if ($_GET['mensaje']==1) {
        echo '
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
<strong>Usuario y/o contraseña</strong> Incorrectos.
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
        ';
    }elseif ($_GET['mensaje']==2) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>No puedes ingresar de esta manera</strong> Prueba colocando tu usuario y contraseña.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
    }elseif ($_GET['mensaje']==3){
        echo '
        <div class="alert alert-danger alert-dismissible " role="alert">
<strong>Exito!</strong> Tu sesión se cerro satisfactoriamente.
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
        ';
    }

?>



<div class="row d-flex justify-content-center">
    <div class="login"class="col-12 col-md-8 mt-3 ">
     <img src="../assets/image/toystory4.jpg" class="d-block w-150" height="100"  style="display: block;margin-left: auto;margin-right: auto;">

<h1 class="h2" align="center">Inicio de Sesión</h1>

<form action="comprobar.php" method="post">

<div class="social-container" align="center">
    <a href="https://es-la.facebook.com" ><i class="fab fa-facebook-f" style="color:#27416d;"></i></a>
    <a href="https://twitter.com" class="social"><i class="fab fa-twitter" style="color:#08bbe7;"></i></a>
    <a href="https://www.instagram.com" ><i class="fab fa-instagram" style="color:#F5547C;"></i></a>
    <a href="https://www.tiktok.com" class="social"><i class="fab fa-tiktok"></i></a>
</div>

    <div class="input-box mb-3">
        <span class="icon"><i class="validacion_usuario fas fa-solid fa-user"></i></span>
        <label for="usuario" class="form-label; h5">Usuario: </label>
        <input class="controls"type="text" name="usuario" class="form-control" required>
        <div class="form-text">Coloca tu Usuario.</div>
    </div>


    <div class="input-box mb-3">
        <span class="icon"><i class="validacion_contrasena fas fa-solid fa-lock"></i></span>
        <label for="contrasena" class="form-label; h5">Contraseña: </label>
        <input class="controls"type="password" name="contrasena" class="form-control" required>
        <div class="form-text">Coloca tu Contraseña.</div>
    </div>
    <button class="button"type="submit" class="btn btn-danger w-100">Entrar</button>
    <br>
    <br>
</form>

            </div>    
        </div>
        </section>
        <footer>
        <p align="center" class="h7">© 2024 pizza planeta, Todos los derechos reservados - Angel ulises jimenez Carrales</p>
        </footer>
    </div>
        
    <script src="../assets/js/bootstrap.bundle.js"></script>
    <script src="../assets/js/funciones.js"></script>
    <script src="https://kit.fontawesome.com/2c36e9b7b1.js" crossorigin="anonymous"></script>
</body>