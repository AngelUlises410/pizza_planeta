
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    <title>Tabla actualizar</title>
    <style>
        .container {
            width: 90%;
            margin: auto;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <a href="#">Tabla actualizar</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="tabla_empleados.php">Tabla Empleados</a></li>
                <li><a href="./mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Regresar</a></li>
            </ul>
        </div>
    </div>

    <script>
        function toggleMenu() {
            const menu = document.querySelector('.menu-items');
            menu.classList.toggle('active');
        }
    </script> 


<div class="row">
<!--este es para centrar el formulario-->
<div class="col-md-4">
    
</div>

    <div class="col-md-4">

    <br><br><br>
           <div class="card">
            <div class="card-header"align="center">Actualizar datos empleado</div>
               <div class="card-body">
                <div  role="alert">
                
            </div>





<?php 
// Incluir la conexión a la base de datos
include $_SERVER['DOCUMENT_ROOT'] . '/Pizza_planeta/db/db.php';  // Usar ruta absoluta

// Verificar si la conexión fue exitosa
if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Verificar si se ha pasado un ID en la URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Consultar la base de datos para obtener los datos del ID especificado
    $peticion = "SELECT * FROM imagenes WHERE id=?";
    $statement = mysqli_prepare($conexion, $peticion);
    mysqli_stmt_bind_param($statement, "i", $id);
    mysqli_stmt_execute($statement);
    $resultado = mysqli_stmt_get_result($statement);

    // Verificar si se encontraron resultados
    if (mysqli_num_rows($resultado) > 0) {
        $fila = mysqli_fetch_array($resultado);
        // Aquí puedes usar los datos para mostrar en tus campos de formulario para edición
        $nombre = $fila['nombre'];
        $pais = $fila['pais'];
        $edad = $fila['edad'];
        $correo = $fila['correo'];
        $matricula = $fila['matricula'];
        $fecha = $fila['fecha'];
        $url = $fila['url'];

        // Mostrar los datos en el formulario de edición
?>
        <!--este container es para centrar el codigo de ABAJO-->
        <div class="container">

        <!-- Aquí va tu formulario de edición -->
        <form action="procesar_actualizar_empleado.php" method="post" enctype="multipart/form-data">
      
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label>Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $nombre; ?>"><br>
            <label>Pais:</label>
            <input type="text" name="pais" class="form-control" value="<?php echo $pais; ?>"><br>
            <label>Edad:</label>
            <input type="text" name="edad" class="form-control" value="<?php echo $edad; ?>"><br>
            <label>Correo:</label>
            <input type="email" name="correo" class="form-control" value="<?php echo $correo; ?>"><br>
            <label>Matricula:</label>
            <input type="text" name="matricula" class="form-control" value="<?php echo $matricula; ?>"><br>    
            <label>Fecha:</label>
            <input type="date" name="fecha" class="form-control" value="<?php echo $fecha; ?>"><br>
            <label>Imagen Actual:</label><br>
            <img src="<?php echo $url; ?>" alt="Imagen Actual" style="max-width: 200px;"><br>
            <label>Seleccionar Nueva Imagen:</label>
            <input type="file" class="form-control" name="nueva_imagen"><br>
            <br>
            <input type="submit" value="Actualizar">
        </form>
<?php
    } else {
        echo "No se encontraron datos para el ID especificado.";
    }

    // Cerrar la conexión y liberar recursos
    mysqli_stmt_close($statement);
} else {
    // Mostrar el formulario vacío para agregar un nuevo registro
?>
    <!-- Aquí va tu formulario de edición vacío -->
    <form action="procesar_actualizar.php" method="post" enctype="multipart/form-data">
    
        <label>Nombre:</label>
        <input type="text" class="form-control" name="nombre"><br>
        <label>Pais:</label>
        <input type="text" class="form-control" name="pais"><br>
        <label>Edad:</label>
        <input type="text" class="form-control" name="edad"><br>
        <label>Correo:</label>
        <input type="email" class="form-control" name="correo"><br>
        <label>Matricula:</label>
        <input type="text" class="form-control" name="matricula"><br>
        <label>Fecha:</label>
        <input type="date" class="form-control" name="fecha"><br>
        <label>Seleccionar Imagen:</label>
        <input type="file" name="nueva_imagen"><br><br>
        <input type="submit" value="Agregar">
    </form>

<?php
}


// Cerrar la conexión
mysqli_close($conexion);
?>