<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    
    <title>Historial</title>
    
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
                <a href="#">Historial</a>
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
                <th>Dp Cantidad</th>
                <th>Producto Nombre</th>
                <th>Producto Precio</th>
                <th>Producto Descripción</th>
            </tr>
        </thead>
        <tbody>
    <?php
    include "../db/db.php";

    $peticion = "
    SELECT 
        c.id_cliente, 
        c.nombre AS cliente_nombre, 
        c.telefono AS telefono, 
        c.direccion AS cliente_direccion, 
        GROUP_CONCAT(p.fecha_pedido) AS fechas_pedidos, 
        SUM(dp.cantidad) AS total_cantidad, 
        GROUP_CONCAT(DISTINCT pr.nombre) AS productos_nombres, 
        GROUP_CONCAT(DISTINCT pr.precio) AS productos_precios, 
        GROUP_CONCAT(DISTINCT pr.descripcion) AS productos_descripciones
    FROM 
        clientes c
        LEFT JOIN pedidos p ON p.id_cliente = c.id_cliente
        LEFT JOIN detalles_pedido dp ON dp.id_pedido = p.id_pedido
        LEFT JOIN productos pr ON dp.id_producto = pr.id_producto
    GROUP BY 
        c.id_cliente, c.nombre, c.telefono, c.direccion
    ";

    $resultado = mysqli_query($conexion, $peticion);

    if ($resultado) {
        $i = 1;
        while ($fila = mysqli_fetch_array($resultado)) {
            $cliente_nombre = $fila['cliente_nombre'] ?? '';
            $cliente_telefono = $fila['telefono'] ?? '';
            $cliente_direccion = $fila['cliente_direccion'] ?? '';
            $fechas_pedidos = $fila['fechas_pedidos'] ?? '';
            $total_cantidad = $fila['total_cantidad'] ?? '';
            $productos_nombres = $fila['productos_nombres'] ?? '';
            $productos_precios = $fila['productos_precios'] ?? '';
            $productos_descripciones = $fila['productos_descripciones'] ?? '';
    ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($cliente_nombre); ?></td>
            <td><?php echo htmlspecialchars($cliente_telefono); ?></td>
            <td><?php echo htmlspecialchars($cliente_direccion); ?></td>
            <td><?php echo htmlspecialchars($fechas_pedidos); ?></td>
            <td><?php echo htmlspecialchars($total_cantidad); ?></td>
            <td><?php echo htmlspecialchars($productos_nombres); ?></td>
            <td><?php echo htmlspecialchars($productos_precios); ?></td>
            <td><?php echo htmlspecialchars($productos_descripciones); ?></td>
        </tr>
    <?php 
        }
    } else {
        echo "Error en la consulta: " . mysqli_error($conexion);
    }
    ?>
</tbody>


    
</body>
</html>