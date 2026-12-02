
<?php

require_once __DIR__ . '/modelos/ApiPythonModel.php';

$api = new ApiPythonModel();

$resultado = $api->obtenerEstado();

echo "<h1>Integración PHP + Python</h1>";

if ($resultado !== null) {

    echo "<h2>Conexión exitosa</h2>";

    echo "<pre>";
    print_r($resultado);
    echo "</pre>";

} else {

    echo "<h2>Error de comunicación</h2>";

    echo $api->obtenerUltimoError();
}
