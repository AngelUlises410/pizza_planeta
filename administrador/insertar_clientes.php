<?php
include "../db/db.php";
$peticion = "INSERT INTO clientes VALUES(NULL, '".$_POST['nombre']."', '".$_POST['telefono']."', '".$_POST['direccion']."')";
$resultado = mysqli_query($conexion, $peticion);
header("location:cliente_inicio.php?mensaje=4");
?>