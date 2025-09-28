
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





































</body>
</html>