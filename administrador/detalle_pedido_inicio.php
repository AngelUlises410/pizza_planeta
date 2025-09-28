<?php
include "../db/db.php";

// Verificar si la conexión es exitosa
if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Obtener lista de pedidos
$query_pedidos = "SELECT id_pedido FROM pedidos";
$resultado_pedidos = mysqli_query($conexion, $query_pedidos);
if (!$resultado_pedidos) {
    die("Error al obtener pedidos: " . mysqli_error($conexion));
}
$lista_pedidos = mysqli_fetch_all($resultado_pedidos, MYSQLI_ASSOC);

// Obtener lista de productos
$query_productos = "SELECT id_producto, nombre FROM productos";
$resultado_productos = mysqli_query($conexion, $query_productos);
if (!$resultado_productos) {
    die("Error al obtener productos: " . mysqli_error($conexion));
}
$lista_productos = mysqli_fetch_all($resultado_productos, MYSQLI_ASSOC);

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
                <a href="#">Detalle pedido</a>
            </div>
            <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            <ul class="menu-items">
                <li><a href="empleados.php">Empleados</a></li>
                <li><a href="./mostrador.php">Mostrador</a></li>
                <li><a href="cliente_inicio.php">Clientes</a></li>
                <li><a href="inicio.php">Detalle pedidos</a></li>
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
                    <div class="card-header">Formulario Detalle pedido</div>
                    <div class="card-body">
                        <form action="insertar_detalle_pedido.php" method="POST">
                            <div class="form-group">
                                <label>ID Pedido:</label>
                                <select class="form-control" name="id_pedido" required>
                                    <option value="">--Seleccione un Pedido--</option>
                                    <?php foreach ($lista_pedidos as $pedido) { ?>
                                        <option value="<?php echo htmlspecialchars($pedido['id_pedido']); ?>">
                                            <?php echo htmlspecialchars($pedido['id_pedido']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="id_producto">ID Producto:</label>
                                <select id="id_producto" name="id_producto" class="form-control" required>
                                    <option value="" disabled selected>Seleccione un producto</option>
                                    <?php foreach ($lista_productos as $producto) { ?>
                                        <option value="<?php echo htmlspecialchars($producto['id_producto']); ?>">
                                            <?php echo htmlspecialchars($producto['nombre']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Cantidad de productos:</label>
                                <input type="number" class="form-control" name="cantidad" placeholder="Cantidad" required>
                            </div>

                            <div class="form-group">
                                <label>Sin Ingrediente tal:</label>
                                <input type="text" class="form-control" name="sin_ingrediente" placeholder="Escribe el ingrediente que el cliente no requiere" required>
                            </div>

                            <div class="form-group">
                                <label>Refrescos:</label>
                                <select name="refresco" class="form-control">
                                    <option value="jarrito">Jarrito</option>
                                    <option value="coca cola">Coca Cola</option>
                                    <option value="pepsi">Pepsi</option>
                                    <option value="fanta">Fanta</option>
                                    <option value="sprite">Sprite</option>
                                    <option value="no refresco">No refresco</option>
                                </select>
                            </div>

                            <br>
                            <div class="form-group">
                                <label>Comer aquí:</label>
                                <select name="comer_aqui" class="form-control">
                                    <option value="si">Sí</option>
                                    <option value="no">No</option>
                                    <option value="llevar">Llevar</option>
                                </select>
                            </div>

                            <br>
                            <div class="form-group">
                                <label>Sub total a pagar:</label>
                                <select name="subtotal" class="form-control" required>
                                    <option value="100">100</option>
                                    <option value="150">150</option>
                                    <option value="120">120</option>
                                    <option value="170">170</option>
                                    <option value="200">200</option>
                                    <option value="160">160</option>
                                </select>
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
