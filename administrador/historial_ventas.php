<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    
    <title>Historial Ventas</title>
   <!--aqui empieza el codigo de la tabla el style se encuentra en la parte de arriba --> 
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
            border: 2px solid #ddd;
        }

        th, td {
            padding: -0px;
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
                <a href="#">Historial Ventas</a>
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




<!--aqui empieza el codigo de la tabla el style se encuentra en la parte de arriba -->
    <div class="container">
        <br>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Cliente Nombre</th>
                    <th>Cliente Teléfono</th>
                    <th>Cliente Dirección</th>
                    <th>Fecha Pedido</th>
                    <th>Producto Nombre</th>
                    <th>Producto Descripción</th>
                    <th>Dp Cantidad</th>
                    <th>ingrediente</th>
                    <th>Refresco</th>
                    <th>Comer aquí</th>
                    <th>Pago efectivo</th>
                    <th>Total calculado</th>
                    <th>Cambio final</th>
                </tr>
            </thead>
            <tbody>

<?php
include "../db/db.php";

// Consulta SQL para obtener los datos necesarios
$query = "
SELECT 
    c.id_cliente,
    c.nombre AS cliente_nombre,
    c.telefono AS cliente_telefono,
    c.direccion AS cliente_direccion,
    p.fecha_pedido,
    pr.nombre AS producto_nombre,
    pr.descripcion AS producto_descripcion,
    dp.cantidad,
    dp.sin_ingrediente,
    dp.refresco,
    dp.comer_aqui AS comida_aqui,
    p.total AS total_esperado,
    COALESCE(SUM(dp.subtotal), 0) AS total_calculado,
    (p.total - COALESCE(SUM(dp.subtotal), 0)) AS cambio_final
FROM 
    clientes c
    LEFT JOIN pedidos p ON p.id_cliente = c.id_cliente
    LEFT JOIN detalles_pedido dp ON dp.id_pedido = p.id_pedido
    LEFT JOIN productos pr ON dp.id_producto = pr.id_producto
GROUP BY 
    c.id_cliente,
    p.fecha_pedido,
    pr.nombre,
    pr.descripcion,
    dp.cantidad,
    dp.sin_ingrediente,
    dp.refresco,
    dp.comer_aqui,
    p.total
";

// Ejecutar la consulta
$resultado = mysqli_query($conexion, $query);

// Verificar si la consulta fue exitosa
if ($resultado) {
?>
                <?php
                $i = 1;
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>"; // Corrige aquí el código PHP
                    echo "<td>" . htmlspecialchars($fila['cliente_nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['cliente_telefono']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['cliente_direccion']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['fecha_pedido']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['producto_nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['producto_descripcion']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['cantidad']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['sin_ingrediente']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['refresco']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['comida_aqui']) . "</td>";
                    echo "<td>" . htmlspecialchars(number_format($fila['total_esperado'], 2)) . "</td>";
                    echo "<td>" . htmlspecialchars(number_format($fila['total_calculado'], 2)) . "</td>";
                    echo "<td>" . htmlspecialchars(number_format($fila['cambio_final'], 2)) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
<?php
} else {
    echo "Error en la consulta: " . mysqli_error($conexion);
}

// Cerrar la conexión
mysqli_close($conexion);
?>


</body>
</html>