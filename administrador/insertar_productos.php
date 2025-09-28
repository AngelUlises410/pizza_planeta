<?php
include "../db/db.php";
$peticion = "INSERT INTO productos VALUES(NULL, '".$_POST['nombre']."', '".$_POST['precio']."', '".$_POST['descripcion']."')";
$resultado = mysqli_query($conexion, $peticion);
header("location:inicio_productos.php?mensaje=4");
?>