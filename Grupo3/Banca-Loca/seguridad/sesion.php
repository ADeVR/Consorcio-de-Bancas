
<?php

// Iniciar la sesión central de Consorcio de Bancas.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('PHPSESSID');
    session_start();
}

// Dirección real del login central.
$rutaSeguridad = "/Consorcio-de-Bancas-Git/Seguridad/php";

// Verificar que exista una sesión autenticada.
if (empty($_SESSION["usuario_id"])) {
    header("Location: " . $rutaSeguridad . "/login.php");
    exit;
}

// Validar el rol del usuario.
$rol = $_SESSION["rol"] ?? "";

if (!in_array($rol, ["admin", "agente"], true)) {

    $_SESSION = [];
    session_destroy();

    header("Location: " . $rutaSeguridad . "/login.php");
    exit;
}

// Recuperar los datos de la sesión central.
$usuarioId = $_SESSION["usuario_id"];
$usuario = $_SESSION["usuario"] ?? "";
$tokenCsrf = $_SESSION["token_csrf"] ?? "";

