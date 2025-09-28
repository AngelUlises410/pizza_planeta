
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    
    <title>Cliente</title>
    
</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <a href="#">Cliente</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="./mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Clientes</a></li>
                <li><a href="detalle_pedido_inicio.php">detalle pedidos</a></li>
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



<div class="container">
  <div class="row">
<!--este es para centrar el formulario-->
<div class="col-md-4">
    
</div>

    <div class="col-md-4">

    <br><br><br>
           <div class="card">
            <div class="card-header">Formulario Cliente</div>
               <div class="card-body">
                <div  role="alert">
                
            </div>
              


               <form action="insertar_clientes.php" method="POST">
               
               <div class = "form-group">
               <label>Nombre:</label>
               <input type="text" class="form-control" name="nombre"  placeholder="nombre">
               </div>

               <div class="form-group">
               <label>Telefono:</label>
               <input type="number" class="form-control" name="telefono" placeholder="telefono">
               </div>

               <div class="form-group">
               <label>Direccion:</label>
               <input type="text" class="form-control" name="direccion" placeholder="direccion">
               </div>
                
               <br>
               <button  class="btn btn-primary" type="submit" value="Agregar">Enviar</button>
               
               </form>
               
               


               </div>

            </div>

    </div>
   </div>
</div>

