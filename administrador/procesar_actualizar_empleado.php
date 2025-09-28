<?php
// Incluir la conexión a la base de datos
include $_SERVER['DOCUMENT_ROOT'] . '/Pizza_planeta/db/db.php';

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id'])) {
        $id = intval($_POST['id']);
        $nombre = $_POST['nombre'];
        $pais = $_POST['pais'];
        $edad = $_POST['edad'];
        $correo = $_POST['correo'];
        $matricula = $_POST['matricula'];
        $fecha = $_POST['fecha'];

        // Verificar si se ha subido una nueva imagen
        if (!empty($_FILES['nueva_imagen']['name'])) {
            $nueva_imagen = basename($_FILES['nueva_imagen']['name']);
            $nueva_imagen_temp = $_FILES['nueva_imagen']['tmp_name'];

            // Ruta absoluta para guardar físicamente el archivo
            $upload_directory = $_SERVER['DOCUMENT_ROOT'] . '/Pizza_planeta/assets/images/';
            $destination_path = $upload_directory . $nueva_imagen;

            // Mover el archivo subido
            if (move_uploaded_file($nueva_imagen_temp, $destination_path)) {
                // Guardar solo el nombre de archivo en la base de datos
                $peticion_update = "UPDATE imagenes SET nombre=?, pais=?, edad=?, correo=?, matricula=?, fecha=?, url=? WHERE id=?";
                $statement = mysqli_prepare($conexion, $peticion_update);
                mysqli_stmt_bind_param($statement, "ssissssi", $nombre, $pais, $edad, $correo, $matricula, $fecha, $nueva_imagen, $id);
            } else {
                echo "Error al mover la nueva imagen al directorio.";
                exit();
            }
        } else {
            // Si no hay nueva imagen, actualizar los demás campos
            $peticion_update = "UPDATE imagenes SET nombre=?, pais=?, edad=?, correo=?, matricula=?, fecha=? WHERE id=?";
            $statement = mysqli_prepare($conexion, $peticion_update);
            mysqli_stmt_bind_param($statement, "ssisssi", $nombre, $pais, $edad, $correo, $matricula, $fecha, $id);
        }

        // Ejecutar y verificar resultado
        if (mysqli_stmt_execute($statement)) {
            header("Location: tabla_empleados.php?mensaje=actualizado");
            exit();
        } else {
            echo "Error al actualizar los datos: " . mysqli_error($conexion);
        }

        mysqli_stmt_close($statement);
    } else {
        echo "ID no especificado.";
    }
} else {
    header("Location: tabla_empleados.php");
    exit();
}

mysqli_close($conexion);
?>
