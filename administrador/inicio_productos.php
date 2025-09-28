
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    
    <title>Inicio</title>
    

</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <a href="#">Productos</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="./mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Clientes</a></li>
                <li><a href="inicio.php">detalle pedidos</a></li>
                <li><a href="inicio_pedidos.php">pedidos</a></li>
                <li><a href="inicio_productos.php">producto</a></li>
                <li><a href="historial_pedidos.php">Historial pedidos</a></li>
                <li><a href="historial_ventas.php">Historial ventas</a></li>

                <li><a href="./cerrar.php">Cerrar session</a></li>
                
            </ul>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.querySelector('.menu-items');
            menu.classList.toggle('active');
        }
    </script>


<!-- codigo de tarjeta donde va el formulario-->
<div class="container">
    

  <div class="row">
<!--este es para centrar el formulario-->
<div class="col-md-4">
    
</div>

    <div class="col-md-4">

    <br><br><br>
           <div class="card">
            <div class="card-header" align="center"> Formulario Agregar Productos</div>
               <div class="card-body">
                <div  role="alert">
                
            </div>
              

                                        <!---codigo de formulario-->
            <form action="insertar_productos.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre producto:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="nombre" required>
            </div>

            <div class="form-group">
                <label for="precio">Precio:</label>
                <input type="number" class="form-control" id="precio" name="precio" placeholder="precio" required>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripcion:</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="descripcion" required>
            </div>

            
                
               <br>
               <button  class="btn btn-primary" type="submit" value="Agregar">Enviar</button>
               
               </form>
