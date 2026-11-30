
<?php
mysqli_report(MYSQLI_REPORT_OFF);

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

if ($conexion->connect_error) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Error al conectar con la base de datos."
    ]);
    exit;
}

$conexion->set_charset("utf8mb4");

$sql = "SELECT
    ng.id,
    ng.id_detalle,
    ng.id_premio,
    pj.nombre_premio,
    ng.fecha_sorteo
FROM numero_ganador AS ng
INNER JOIN premios_juego AS pj
    ON ng.id_premio = pj.id
ORDER BY ng.id DESC";

$resultado = $conexion->query($sql);

if ($resultado) {
    $ganadores = [];

    while ($fila = $resultado->fetch_assoc()) {
        $ganadores[] = $fila;
    }

    echo json_encode([
        "success" => true,
        "ganadores" => $ganadores
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudieron consultar los ganadores."
    ]);
}

$conexion->close();
?>
