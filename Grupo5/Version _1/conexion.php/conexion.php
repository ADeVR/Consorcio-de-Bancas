
<?php

$host = "77.37.35.71";
$usuario = "u318940728_aderson";
$password = "1i4qKGvSGFM*";
$base_datos = "u318940728_aderson";

$conexion = new mysqli(
    $host,
    $usuario,
    $password,
    $base_datos
);

if ($conexion->connect_error) {
    error_log("Error de conexión MySQL: " . $conexion->connect_error);
    die("No se pudo conectar con la base de datos.");
}

$conexion->set_charset("utf8mb4");

?>
