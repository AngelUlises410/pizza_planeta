
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    
    <title>Empleados</title>
    
</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <a href="#">Empleados</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="tabla_empleados.php">Tabla Empleados</a></li>
                <li><a href="./mostrador.php">Mostrador</a></li>

                <li><a href="cliente_inicio.php">regresar</a></li>
                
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
  <div class="row">
<!--este es para centrar el formulario-->
<div class="col-md-4">
    
</div>

    <div class="col-md-4">

    <br><br><br>
           <div class="card">
            <div class="card-header">Formulario Empleado</div>
               <div class="card-body">
                <div  role="alert">
                
            </div>




<form action="insertar_empleados.php" method="post" enctype="multipart/form-data">
    
    <label>Nombre:</label>
    <input type="text" class="form-control" name="nombre" placeholder="nombre">
    <br>
    <label>Pais:</label>
    <input type="text" class="form-control" name="pais" placeholder="pais">
    <br>
    <label>Edad:</label>
    <input type="text" class="form-control" name="edad" placeholder="edad">
    <br>
    <label>Correo:</label>
    <input type="email" class="form-control" name="correo" placeholder="correo">
    <br>
    <label>Matricula:</label>
    <input type="text" class="form-control" name="matricula" placeholder="matricula">
    <br>
    <label>Fecha:</label>
    <input type="date" class="form-control" name="fecha" placeholder="fecha">
    <br>
    <label>Imagen ingresar:</label><br>
    <input type="file" class="form-control" name="archivox">
    <br><br>
    <button class="btn btn-secondary" >enviar</button>
    
    </form>


