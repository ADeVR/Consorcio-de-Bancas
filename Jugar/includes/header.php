<?php require_once __DIR__ . '/auth.php'; ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugar | Consorcio de Bancas</title>

    <!-- 1) Bootstrap y sus íconos (los mismos que usa el Panel) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- 2) Estilo global del proyecto -->
    <link rel="stylesheet" href="../estilosglobal.css">

    <!-- 3) Estilo del Panel principal (Seguridad): da el mismo look verde -->
    <link rel="stylesheet" href="<?= htmlspecialchars($baseWeb) ?>/Seguridad/css/estilos.css">

    <!-- 4) Ajustes propios del módulo 4 -->
    <link rel="stylesheet" href="estilos.css">
</head>

<!-- dashboard-body: la misma clase que usa el Panel para el fondo y las tarjetas -->
<body class="dashboard-body">

<main class="container py-4 py-lg-5">

    <!-- Encabezado igual al del Panel: logo CB a la izquierda, botones a la derecha -->
    <header class="d-flex justify-content-between align-items-center gap-3 mb-5">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-mark m-0">CB</div>
            <div>
                <div class="fw-bold text-dark">Consorcio de Bancas</div>
                <div class="small text-secondary">Módulo 4 · Jugar</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-light border" href="<?= htmlspecialchars($rutaSeguridad) ?>/inicio.php">
                <i class="bi bi-grid"></i>
                <span class="d-none d-sm-inline">Panel</span>
            </a>
            <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($rutaSeguridad) ?>/cerrar_sesion.php">
                <i class="bi bi-box-arrow-right"></i>
                <span class="d-none d-sm-inline">Cerrar sesión</span>
            </a>
        </div>
    </header>