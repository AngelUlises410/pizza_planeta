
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
                <a href="#">Inicio</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Clientes</a></li>
                <li><a href="detalle_pedido_inicio.php">detalle pedidos</a></li>
                <li><a href="inicio_pedidos.php">pedidos</a></li>
                <li><a href="inicio_productos.php">producto</a></li>
                <li><a href="historial_pedidos.php">Historial pedidos</a></li>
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


<center>
<H1>Bienvenidos Compañeros les deseamos siempre un buen dia </H1>
    </center>