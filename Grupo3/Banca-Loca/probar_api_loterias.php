
<?php

require_once __DIR__ . '/modelos/ApiPythonModel.php';

$api = new ApiPythonModel();

$resultado = $api->obtenerLoterias();

echo '<h2>Prueba de conexión PHP + Python</h2>';

if ($resultado !== null) {

    echo '<h3 style="color:green;">Conexión exitosa</h3>';

    echo '<pre>';
    print_r($resultado);
    echo '</pre>';

} else {

    echo '<h3 style="color:red;">Error al consultar las loterías</h3>';

    echo '<pre>';
    echo htmlspecialchars($api->obtenerUltimoError());
    echo '</pre>';
}
