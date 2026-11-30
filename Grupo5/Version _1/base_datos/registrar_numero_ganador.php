
<?php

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
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_detalle = $_POST["id_detalle"];
    $id_premio = $_POST["id_premio"];
    $fecha_sorteo = $_POST["fecha_sorteo"];

    // Consulta preparada para insertar el ganador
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
        $mensaje = "¡Registro de ganador guardado correctamente!";
    } else {
        $mensaje = "Error al registrar: " . $stmt->error;
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar número ganador</title>
</head>
<body>

    <h2>Registrar jugada ganadora</h2>

    <p><?php echo htmlspecialchars($mensaje); ?></p>

    <form method="POST">

        <label>ID del detalle:</label><br>
        <input type="number" name="id_detalle" min="1" required>
        <br><br>

        <label>ID del premio:</label><br>
        <input type="number" name="id_premio" min="1" required>
        <br><br>

        <label>Fecha del sorteo:</label><br>
        <input type="date" name="fecha_sorteo" required>
        <br><br>

        <button type="submit">Registrar ganador</button>

    </form>

</body>
</html>

<?php
$conexion->close();
?>
