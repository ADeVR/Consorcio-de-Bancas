
<?php

require_once __DIR__ . '/modelos/ApiPythonModel.php';

$api = new ApiPythonModel();

$loterias = $api->obtenerLoterias();

echo '<h2>Prueba de conexión PHP + Python</h2>';

if ($loterias !== null) {
    echo '<h3>Conexión exitosa</h3>';
    echo '<pre>';
    print_r($loterias);
    echo '</pre>';
} else {
    echo '<h3>Error de conexión</h3>';
    echo htmlspecialchars($api->obtenerUltimoError());
}
