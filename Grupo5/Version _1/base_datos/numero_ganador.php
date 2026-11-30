<?php

// 1. Conexión a MySQL
header("Content-Type: application/json; charset=UTF-8");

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

// 2. Comprobar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 3. Configurar caracteres
$conexion->set_charset("utf8mb4");

// 4. Crear la tabla numero_ganador
$sql = "CREATE TABLE IF NOT EXISTS numero_ganador (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    id_detalle INT UNSIGNED NOT NULL UNIQUE,

    id_premio INT UNSIGNED NOT NULL,

    fecha_sorteo DATE NOT NULL,

    CONSTRAINT fk_numero_ganador_detalle
        FOREIGN KEY (id_detalle)
        REFERENCES jugada_detalle(id_detalle),

    CONSTRAINT fk_numero_ganador_premio
        FOREIGN KEY (id_premio)
        REFERENCES premios_juego(id)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci";

// 5. Ejecutar la consulta
if ($conexion->query($sql)) {

    echo "La tabla numero_ganador se creó correctamente.";

} else {

    echo "Error al crear la tabla: " . $conexion->error;

}

// 6. Cerrar conexión
$conexion->close();

?>