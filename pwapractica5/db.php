<?php

$host = "sql311.infinityfree.com";      // Host del servidor MySQL
$user = "if0_40362834";                 // Usuario MySQL que te dio InfinityFree
$pass = "RHDp3ZkuUVhdWjr";              // Contraseña MySQL
$db   = "if0_40362834_gestion_tareas";  // Nombre de la base de datos

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}
?>
