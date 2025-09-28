<?php
include "../db/db.php"; // Asegúrate de que esta ruta es correcta

// Verificar si se ha pasado un ID de empleado
if (isset($_GET['id'])) {
    $id_empleado = intval($_GET['id']); // Aseguramos que es un entero
    
    // Verificar si el ID es válido
    if ($id_empleado > 0) {
        // Preparar la consulta para eliminar el empleado
        $query = "DELETE FROM imagenes WHERE id = ?";
        $stmt = mysqli_prepare($conexion, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $id_empleado); // Vinculamos el parámetro
            
            // Ejecutar la consulta
            if (mysqli_stmt_execute($stmt)) {
                // Si la ejecución es exitosa, podemos redirigir con un mensaje
                $_SESSION['mensaje'] = "Empleado eliminado correctamente.";
            } else {
                // Si hay error en la ejecución
                $_SESSION['mensaje_error'] = "Error al eliminar el empleado: " . mysqli_error($conexion);
            }

            // Cerrar la declaración
            mysqli_stmt_close($stmt);
        } else {
            // Si la preparación de la consulta falla
            $_SESSION['mensaje_error'] = "Error en la preparación de la consulta: " . mysqli_error($conexion);
        }
    } else {
        $_SESSION['mensaje_error'] = "ID de empleado no válido.";
    }
} else {
    $_SESSION['mensaje_error'] = "ID de empleado no especificado.";
}

// Cerrar la conexión a la base de datos
mysqli_close($conexion);

// Redirigir a la página de listado de empleados después de procesar
header("Location: tabla_empleados.php");
exit;
?>