<?php
include "../db/db.php";

// Verificar si todos los datos necesarios están presentes en $_POST
if (
    isset($_POST['id_pedido']) &&
    isset($_POST['id_producto']) &&
    isset($_POST['cantidad']) &&
    isset($_POST['sin_ingrediente']) &&
    isset($_POST['refresco']) &&
    isset($_POST['comer_aqui']) &&
    isset($_POST['subtotal'])
) {
    // Escapar los datos recibidos para prevenir SQL Injection
    $id_pedido = mysqli_real_escape_string($conexion, $_POST['id_pedido']);
    $id_producto = mysqli_real_escape_string($conexion, $_POST['id_producto']);
    $cantidad = mysqli_real_escape_string($conexion, $_POST['cantidad']);
    $sin_ingrediente = mysqli_real_escape_string($conexion, $_POST['sin_ingrediente']);
    $refresco = mysqli_real_escape_string($conexion, $_POST['refresco']);
    $comer_aqui = mysqli_real_escape_string($conexion, $_POST['comer_aqui']);
    $subtotal = mysqli_real_escape_string($conexion, $_POST['subtotal']);

    // Verificar si el id_pedido existe en la tabla pedidos
    $verificar_pedido = "SELECT * FROM pedidos WHERE id_pedido = '$id_pedido'";
    $resultado_verificacion = mysqli_query($conexion, $verificar_pedido);

    if (mysqli_num_rows($resultado_verificacion) > 0) {
        // Verificar si el id_producto existe en la tabla productos
        $verificar_producto = "SELECT * FROM productos WHERE id_producto = '$id_producto'";
        $resultado_verificacion_producto = mysqli_query($conexion, $verificar_producto);

        if (mysqli_num_rows($resultado_verificacion_producto) > 0) {
            // Consulta SQL para insertar los datos
            $peticion = "
            INSERT INTO detalles_pedido (id_pedido, id_producto, cantidad, sin_ingrediente, refresco, comer_aqui, subtotal)
            VALUES ('$id_pedido', '$id_producto', '$cantidad', '$sin_ingrediente', '$refresco', '$comer_aqui', '$subtotal')";

            // Ejecutar la consulta
            if (mysqli_query($conexion, $peticion)) {
                // Redirigir a la página con un mensaje de éxito
                header("Location: cliente_inicio.php?mensaje=4");
                exit();
            } else {
                // Mostrar el error si la consulta falla
                echo "Error en la consulta: " . mysqli_error($conexion);
            }
        } else {
            echo "Error: El id_producto no existe en la tabla productos.";
        }
    } else {
        echo "Error: El id_pedido no existe en la tabla pedidos.";
    }
} else {
    // Mostrar un mensaje de error si no se reciben todos los datos necesarios
    echo "Error: Faltan datos en el formulario.";
}

// Cerrar la conexión
mysqli_close($conexion);
?>