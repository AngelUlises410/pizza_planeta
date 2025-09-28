<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/menu.css">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/master.css">
    <title>Tabla Empleados</title>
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

        img {
            display: block;
            margin: auto;
            max-width: 120px;
            max-height: 180px;
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <div class="menu">
            <div class="logo">
                <a href="#">Tabla Empleados</a>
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

    <div class="container">
        <h1 align="center">Tabla con Fotos de empleado</h1>
        <a class="btn btn-primary" name="id" href="./empleados.php">Agregar Más</a>

        <table class="table table-light table-bordered border-primary">
            <thead class="table-dark">
                <tr>
                    <td>ID</td>
                    <td>Nombre</td>
                    <td>Pais</td>
                    <td>Edad</td>
                    <td>Correo</td>
                    <td>Matricula</td>
                    <td>Fecha</td>
                    <td>Imagen</td>
                    <td>Editar</td>
                    <td>Eliminar</td>
                </tr>
            </thead>

            <tbody>
                <?php
                include $_SERVER['DOCUMENT_ROOT'] . '/Pizza_planeta/db/db.php';

                if (!$conexion) {
                    die("Conexión fallida: " . mysqli_connect_error());
                }

                $peticion = "SELECT * FROM imagenes";
                $resultado = mysqli_query($conexion, $peticion);

                if ($resultado) {
                    $i = 1;
                    while ($fila = mysqli_fetch_array($resultado)) {
                        // CORREGIDA LA RUTA
                        $rutaImagen = "/Pizza_planeta/assets/images/" . htmlspecialchars(basename($fila['url']));
                ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($fila['pais']); ?></td>
                        <td><?php echo htmlspecialchars($fila['edad']); ?></td>
                        <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                        <td><?php echo htmlspecialchars($fila['matricula']); ?></td>
                        <td><?php echo htmlspecialchars($fila['fecha']); ?></td>
                        <td>
                            <?php if (!empty($fila['url'])): ?>
                                <img src="<?php echo $rutaImagen; ?>" alt="Imagen de <?php echo htmlspecialchars($fila['nombre']); ?>">
                            <?php else: ?>
                                Sin imagen
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn btn-success" href="actualizar_empleado.php?id=<?php echo $fila['id']; ?>">Editar</a>
                        </td>
                        <td>
                            <a class="btn btn-danger" href="eliminar_empleado.php?id=<?php echo $fila['id']; ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                    echo "Error al obtener los datos: " . mysqli_error($conexion);
                }

                mysqli_close($conexion);
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
