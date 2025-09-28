<?php
include "../db/db.php";

// Verificar si la conexión es exitosa
if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Obtener lista de clientes
$query_clientes = "SELECT id_cliente, nombre FROM clientes";
$resultado_clientes = mysqli_query($conexion, $query_clientes);
if (!$resultado_clientes) {
    die("Error al obtener clientes: " . mysqli_error($conexion));
}

$lista_clientes = mysqli_fetch_all($resultado_clientes, MYSQLI_ASSOC);

// Cerrar la conexión
mysqli_close($conexion);
?>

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
                <a href="#">Pedidos</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="./mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Clientes</a></li>
                <li><a href="detalle_pedido_inicio.php">Detalle pedidos</a></li>
                <li><a href="inicio_pedidos.php">Pedidos</a></li>
                <li><a href="inicio_productos.php">Producto</a></li>
                <li><a href="historial_pedidos.php">Historial pedidos</a></li>
                <li><a href="historial_ventas.php">Historial ventas</a></li>
                <li><a href="./cerrar.php">Cerrar sesión</a></li>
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
        <div class="row">
            <div class="col-md-4">
            </div>

            <div class="col-md-4">
                <br><br><br>
                <div class="card">
                    <div class="card-header">Formulario Pedidos</div>
                    <div class="card-body">
                        <div role="alert">
                        </div>

                        <form action="insertar_pedidos.php" method="POST">
                            <div class="form-group">
                                <label for="id_cliente">ID cliente:</label>
                                <select id="id_cliente" name="id_cliente" class="form-control" required>
                                    <option value="" disabled selected>Seleccione un Cliente</option>
                                    <?php
                                    if (!empty($lista_clientes)) {
                                        foreach ($lista_clientes as $cliente) {
                                            echo "<option value='" . $cliente['id_cliente'] . "'>" . $cliente['nombre'] . "</option>";
                                        }
                                    } else {
                                        echo "<option value='' disabled>Error al cargar los clientes</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label>Fecha Pedido:</label>
                                <input type="date" class="form-control" name="fecha_pedido" required>
                            </div>

                            <div class="form-group">
                                <label>Total a pagar (efectivo):</label>
                                <input type="number" class="form-control" name="total" placeholder="Total" step="0.01" required>
                            </div>

                            <br>
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
