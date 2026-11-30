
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
        "mensaje" => "Error de conexión con la base de datos."
    ]);
    exit;
}

$conexion->set_charset("utf8mb4");

$id_detalle = filter_input(INPUT_POST, "id_detalle", FILTER_VALIDATE_INT);
$id_premio = filter_input(INPUT_POST, "id_premio", FILTER_VALIDATE_INT);
$fecha_sorteo = $_POST["fecha_sorteo"] ?? "";

$fecha = DateTime::createFromFormat("!Y-m-d", $fecha_sorteo);

if (
    !$id_detalle || $id_detalle < 1 ||
    !$id_premio || $id_premio < 1 ||
    !$fecha || $fecha->format("Y-m-d") !== $fecha_sorteo
) {
    echo json_encode([
        "success" => false,
        "mensaje" => "Debes introducir identificadores y fecha válidos."
    ]);
    exit;
}

$sql = "INSERT INTO numero_ganador
        (id_detalle, id_premio, fecha_sorteo)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "iis",
    $id_detalle,
    $id_premio,
    $fecha_sorteo
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "mensaje" => "Ganador registrado correctamente."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "mensaje" => "No se pudo registrar el ganador. Verifica que los identificadores existan y que la jugada no esté registrada."
    ]);
}

$stmt->close();
$conexion->close();

?>
