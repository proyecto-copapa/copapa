<?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$base = "copapa";
$puerto = 3307;

$conexion = new mysqli($servidor, $usuario, $clave, $base, $puerto) 
    or die("Error al conectar la base de datos: " . mysqli_connect_error());

mysqli_set_charset($conexion, "utf8");
?>