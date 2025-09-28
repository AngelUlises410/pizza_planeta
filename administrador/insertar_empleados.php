<?php 
// Obtener los valores del formulario
$nombre = $_POST['nombre'];
$pais = $_POST['pais'];
$edad = $_POST['edad'];
$correo = $_POST['correo'];
$matricula = $_POST['matricula'];
$fecha = $_POST['fecha'];

// Obtener el nombre y la ubicación temporal del archivo
$img = $_FILES['archivox']['name'];
$img_temp = $_FILES['archivox']['tmp_name'];

// Validar si se ha seleccionado un archivo
if(empty($img)) {
    echo "Por favor selecciona un archivo";
    exit();
}

// Ruta donde se guardarán las imágenes en tu servidor de tu página
$upload_directory = "../../assets/images";

// Construir la ruta completa al directorio de destino
$destination = $upload_directory . '/' . $img;  // Asegúrate de separar el nombre del archivo con '/'

// Verificar si el directorio de destino existe, si no, crearlo
if (!file_exists($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

// Mover la imagen al directorio de destino
if (move_uploaded_file($img_temp, $destination)) {
    // Prevenir inyección SQL utilizando prepared statements

    // Asegúrate de que la conexión esté definida correctamente
    include $_SERVER['DOCUMENT_ROOT'] . '/Pizza_planeta/db/db.php';  // Usar ruta absoluta

    // Verifica si la conexión fue exitosa
    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    $peticion = "INSERT INTO imagenes (nombre, pais, edad, correo, matricula, fecha, url) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $statement = mysqli_prepare($conexion, $peticion);

    if ($statement) {
        mysqli_stmt_bind_param($statement, "sssssss", $nombre, $pais, $edad, $correo, $matricula, $fecha, $destination);
        $resultado = mysqli_stmt_execute($statement);

        if ($resultado) {
            echo "Imagen y datos cargados correctamente";
            // Redireccionar a empleados.php
            header("Location: empleados.php");
            exit();  // Importante para detener la ejecución del script
        } else {
            echo "Error al cargar la imagen y los datos";
        }

        // Cerrar la conexión y liberar recursos
        mysqli_stmt_close($statement);
    } else {
        echo "Error al preparar la consulta";
    }

    // Cerrar la conexión a la base de datos
    mysqli_close($conexion);
} else {
    echo "Error al mover el archivo al directorio de destino";
}
?>