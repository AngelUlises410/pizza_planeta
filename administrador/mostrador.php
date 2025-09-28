<?php
//conexion a la base de datos
$host="localhost";
$bd="pitzaz";
$usuario="ulises";
$contrasenia="1234";


try {
    $conexion=new PDO("mysql:host=$host;dbname=$bd",$usuario,$contrasenia);
    
} catch ( Exception $ex) {
    echo $ex->getMessage();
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
     <!-- Required meta tags -->
     <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    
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
                <li><a href="./mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Clientes</a></li>
                <li><a href="detalle_pedido_inicio.php">detalle pedidos</a></li>
                <li><a href="inicio_pedidos.php">pedidos</a></li>
                <li><a href="inicio_productos.php">producto</a></li>
                <li><a href="historial_pedidos.php">Historial pedidos</a></li>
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




<div class="container">
<br>
    <div clas="row">


<?php
// Variables
$txtID = isset($_POST['txtID']) ? $_POST['txtID'] : "";
$txtNombre = isset($_POST['txtNombre']) ? $_POST['txtNombre'] : "";
$txtPais = isset($_POST['txtPais']) ? $_POST['txtPais'] : "";
$txtFecha = isset($_POST['txtFecha']) ? $_POST['txtFecha'] : "";
$txtImagen = isset($_FILES['txtImagen']['name']) ? $_FILES['txtImagen']['name'] : "";
$accion = isset($_POST['accion']) ? $_POST['accion'] : "";

// Incluir base de datos
include "../db/db.php"; // Asegúrate de que este archivo incluya la conexión mysqli correctamente

// Función para manejar la subida de imagen
function manejarImagen($txtImagen) {
    $fecha = new DateTime();
    $nombreArchivo = $txtImagen ? $fecha->getTimestamp() . "_" . $_FILES["txtImagen"]["name"] : "imagen.jpg";
    $tmpImagen = $_FILES["txtImagen"]["tmp_name"];
    
    if ($tmpImagen) {
        // Validar el tipo de archivo (MIME y extensión)
        $ext = pathinfo($nombreArchivo, PATHINFO_EXTENSION);
        $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        // Comprobar la extensión del archivo
        if (in_array($ext, $validExtensions)) {
            move_uploaded_file($tmpImagen, "../assets/img/" . $nombreArchivo);
        } else {
            echo "Archivo no válido.";
            exit;
        }
    }

    return $nombreArchivo;
}

switch ($accion) {
    case "Agregar":
        // Insertar en la base de datos usando mysqli
        $sentenciaSQL = $conexion->prepare("INSERT INTO mostrador (nombre, pais, fecha, imagen) VALUES (?, ?, ?, ?)");
        $sentenciaSQL->bind_param("ssss", $txtNombre, $txtPais, $txtFecha, $nombreArchivo);

        // Manejo de imagen
        $nombreArchivo = manejarImagen($txtImagen);
        $sentenciaSQL->execute();

        header("Location: mostrador.php");
        break;

    case "Modificar":
        // Actualizar los datos usando mysqli
        $sentenciaSQL = $conexion->prepare("UPDATE mostrador SET nombre = ?, pais = ?, fecha = ? WHERE id = ?");
        $sentenciaSQL->bind_param("sssi", $txtNombre, $txtPais, $txtFecha, $txtID);
        $sentenciaSQL->execute();

        // Si hay una nueva imagen
        if ($txtImagen) {
            $nombreArchivo = manejarImagen($txtImagen);
            $sentenciaSQL = $conexion->prepare("UPDATE mostrador SET imagen = ? WHERE id = ?");
            $sentenciaSQL->bind_param("si", $nombreArchivo, $txtID);
            $sentenciaSQL->execute();
        }

        header("Location: mostrador.php");
        break;

    case "Cancelar":
        header("Location: mostrador.php");
        break;

    case "Seleccionar":
        // Seleccionar un producto usando mysqli
        $sentenciaSQL = $conexion->prepare("SELECT * FROM mostrador WHERE id = ?");
        $sentenciaSQL->bind_param("i", $txtID);
        $sentenciaSQL->execute();
        $result = $sentenciaSQL->get_result(); // Obtener el resultado
        $mostrador = $result->fetch_assoc(); // Usar fetch_assoc para obtener una fila

        $txtNombre = $mostrador['nombre'];
        $txtPais = $mostrador['pais'];
        $txtFecha = $mostrador['fecha'];
        $txtImagen = $mostrador['imagen'];
        break;

    case "Borrar":
        // Borrar un producto usando mysqli
        $sentenciaSQL = $conexion->prepare("SELECT imagen FROM mostrador WHERE id = ?");
        $sentenciaSQL->bind_param("i", $txtID);
        $sentenciaSQL->execute();
        $result = $sentenciaSQL->get_result(); // Obtener el resultado
        $mostrador = $result->fetch_assoc(); // Usar fetch_assoc para obtener una fila

        // Borrar imagen si no es la imagen predeterminada
        if (isset($mostrador["imagen"]) && $mostrador["imagen"] != "imagen.jpg") {
            if (file_exists("../assets/img/" . $mostrador["imagen"])) {
                unlink("../assets/img/" . $mostrador["imagen"]);
            }
        }

        // Eliminar el registro
        $sentenciaSQL = $conexion->prepare("DELETE FROM mostrador WHERE id = ?");
        $sentenciaSQL->bind_param("i", $txtID);
        $sentenciaSQL->execute();

        header("Location: mostrador.php");
        break;
}

// Obtener la lista de productos usando mysqli
$sentenciaSQL = $conexion->query("SELECT * FROM mostrador"); // Usar query() directamente
$listamostrador = [];

// Usar fetch_assoc() en un bucle para obtener todas las filas
while ($row = $sentenciaSQL->fetch_assoc()) {
    $listamostrador[] = $row; // Almacenar las filas en un array
}
?>



<div class="container">
    <div class="row">
        <!-- Columna para el formulario (4 partes del espacio) -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    Datos de mostrador
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="txtID">ID:</label>
                            <input type="text" required readonly class="form-control" value="<?php echo $txtID; ?>" name="txtID" id="txtID" placeholder="ID">
                        </div>

                        <div class="form-group">
                            <label for="txtNombre">Nombre:</label>
                            <input type="text" required class="form-control" value="<?php echo $txtNombre; ?>" name="txtNombre" id="txtNombre" placeholder="Nombre">
                        </div>

                        <div class="form-group">
                            <label for="txtPais">Pais:</label>
                            <input type="text" required class="form-control" value="<?php echo $txtPais; ?>" name="txtPais" id="txtPais" placeholder="Pais">
                        </div>

                        <div class="form-group">
                            <label for="txtFecha">Fecha:</label>
                            <input type="Date" required class="form-control" value="<?php echo $txtFecha; ?>" name="txtFecha" id="txtFecha" placeholder="Fecha">
                        </div>

                        <div class="form-group">
                            <label for="txtImagen">Imagen:</label>
                            </br>
                            <?php if($txtImagen!=""){ ?>
                                <img class="img-thumbnail rounded" src="../assets/img/<?php echo $txtImagen;?>" width="50" alt="" srcset="">    
                            <?php } ?>
                            <input type="file" class="form-control" name="txtImagen" id="txtImagen" placeholder="Nombre del libro">
                        </div>

                        <div class="btn-group" role="group" aria-label="">
                            <button type="submit" name="accion" <?php echo ($accion=="Seleccionar")?"disabled":""; ?> value="Agregar" class="btn btn-success">Agregar</button>
                            <button type="submit" name="accion" <?php echo ($accion!=="Seleccionar")?"disabled":""; ?> value="Modificar" class="btn btn-warning">Modificar</button>
                            <button type="submit" name="accion" <?php echo ($accion!=="Seleccionar")?"disabled":""; ?> value="Cancelar" class="btn btn-info">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Columna para la tabla (8 partes del espacio) -->
        <div class="col-md-8">
            <table class="table table-bordered">
                <thead class="table-info"> 
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Pais</th>
                        <th>Fecha</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($listamostrador as $mostrador) { ?>
                    <tr>
                        <td><?php echo $mostrador['id']; ?></td>
                        <td><?php echo $mostrador['nombre']; ?></td>
                        <td><?php echo $mostrador['pais']; ?></td>
                        <td><?php echo $mostrador['fecha']; ?></td>
                        <td>
                            <img class="img-thumbnail rounded" src="../assets/img/<?php echo $mostrador['imagen']; ?>" width="50" alt="">
                        </td>
                        <td>
                            <!-- Botones para acciones -->
                            <form method="post">
                                <input type="hidden" name="txtID" id="txtID" value="<?php echo $mostrador['id']; ?>"/>
                                <input type="submit" name="accion" value="Seleccionar" class="btn btn-primary"/>
                                <input type="submit" name="accion" value="Borrar" class="btn btn-danger"/>
                            </form>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>