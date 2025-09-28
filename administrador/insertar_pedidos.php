<?php
include"../db/db.php";
$peticion = "INSERT INTO pedidos VALUES(NULL,'".$_POST['id_cliente']."','".$_POST['fecha_pedido']."','".$_POST['total']."')";
$resultado = mysqli_query($conexion, $peticion);
header("location:inicio_pedidos.php?mensaje=4");
?>