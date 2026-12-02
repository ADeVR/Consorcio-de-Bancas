
<?php

$totalLoterias = $totalLoterias ?? 0;
$totalSorteos = $totalSorteos ?? 0;
$totalJuegos = $totalJuegos ?? 0;

$apiDisponible = $apiDisponible ?? false;
$baseDatosDisponible = $baseDatosDisponible ?? false;

$errorLoterias = $errorLoterias ?? null;
$errorSorteos = $errorSorteos ?? null;
$errorJuegos = $errorJuegos ?? null;

$ventasTotales = $ventasTotales ?? 0;
$pagosRealizados = $pagosRealizados ?? 0;
$cantidadPagosRealizados = $cantidadPagosRealizados ?? 0;

$desdeEstadisticas = $desdeEstadisticas ?? date('Y-m-01');
$hastaEstadisticas = $hastaEstadisticas ?? date('Y-m-d');

$errorEstadisticasVentas = $errorEstadisticasVentas ?? false;
$errorEstadisticasPagos = $errorEstadisticasPagos ?? false;

$nombreUsuario = $_SESSION['usuario'] ?? 'Administrador';

$maxEstadistica = max(
    (float) $ventasTotales,
    (float) $pagosRealizados,
    1
);

$porcentajeVentas = min(
    100,
    max(0, ($ventasTotales / $maxEstadistica) * 100)
);

$porcentajePagos = min(
    100,
    max(0, ($pagosRealizados / $maxEstadistica) * 100)
);

$reportes = [
    [
        'nombre' => 'Reporte General',
        'descripcion' => 'Resumen completo de las operaciones del negocio.',
        'icono' => 'bi-grid-1x2-fill',
        'url' => 'reporte_general.php'
    ],
    [
        'nombre' => 'Reporte de Ventas',
        'descripcion' => 'Consulta las ventas y el rendimiento comercial.',
        'icono' => 'bi-graph-up-arrow',
        'url' => 'reporte_ventas.php'
    ],
    [
        'nombre' => 'Reporte de Tickets',
        'descripcion' => 'Consulta tickets registrados, activos y anulados.',
        'icono' => 'bi-ticket-perforated-fill',
        'url' => 'reporte_tickets.php'
    ],
    [
        'nombre' => 'Reporte de Sorteos',
        'descripcion' => 'Consulta los sorteos y sus operaciones.',
        'icono' => 'bi-calendar-event-fill',
        'url' => 'reporte_sorteos.php'
    ],
    [
        'nombre' => 'Reporte de Premios',
        'descripcion' => 'Consulta premios generados y resultados.',
        'icono' => 'bi-trophy-fill',
        'url' => 'reporte_premios.php'
    ],
    [
        'nombre' => 'Reporte de Pagos',
        'descripcion' => 'Consulta pagos realizados y pendientes.',
        'icono' => 'bi-cash-stack',
        'url' => 'reporte_pagos.php'
    ]
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Banca Loca | Panel de Administración</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="/banca_loca/vistas/dashboard.css?v=3"
    >

    <style>
        .bl-estadisticas {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .bl-estadistica-card {
            background: #ffffff;
            border: 1px solid #e5ece8;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .04);
        }

        .bl-estadistica-titulo {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .bl-estadistica-valor {
            color: #05422d;
            font-size: 27px;
            font-weight: 750;
            margin-top: 10px;
        }

        .bl-estadistica-detalle {
            color: #84918b;
            font-size: 12px;
            margin-top: 5px;
        }

        .bl-grafico {
            background: #ffffff;
            border: 1px solid #e5ece8;
            border-radius: 14px;
            padding: 24px;
            margin-top: 20px;
        }

        .bl-grafico-titulo {
            color: #05422d;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .bl-barra-grupo {
            margin-bottom: 23px;
        }

        .bl-barra-encabezado {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .bl-barra-fondo {
            width: 100%;
            height: 13px;
            background: #edf2ef;
            border-radius: 20px;
            overflow: hidden;
        }

        .bl-barra {
            height: 100%;
            border-radius: 20px;
            animation: bl-crecer 1.2s ease-out forwards;
        }

        .bl-barra-ventas {
            background: #087443;
        }

        .bl-barra-pagos {
            background: #16a085;
        }

        @keyframes bl-crecer {
            from {
                width: 0;
            }
        }

        .bl-estadistica-error {
            color: #b42318;
            font-size: 12px;
            margin-top: 8px;
        }

        .bl-periodo {
            color: #64748b;
            font-size: 12px;
            margin-top: 15px;
        }

        @media (max-width: 700px) {
            .bl-estadisticas {
                grid-template-columns: 1fr;
            }

            .bl-estadistica-valor {
                font-size: 23px;
            }

            .bl-barra-encabezado {
                flex-wrap: wrap;
            }
        }
    </style>

</head>

<body class="dashboard-body">

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                <i class="bi bi-hexagon-fill"></i>
            </div>

            <div>
                <h5>Consorcio de Bancas</h5>
                <small>GESTIÓN EMPRESARIAL</small>
            </div>

        </div>

        <nav class="menu">

            <div class="menu-title">PRINCIPAL</div>

            <a href="python_dashboard.php" class="active">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <a href="loterias_python.php">
                <i class="bi bi-ticket-perforated"></i>
                Loterías
            </a>

            <a href="sorteos_python.php">
                <i class="bi bi-calendar-event"></i>
                Sorteos
            </a>

            <a href="juegos_python.php">
                <i class="bi bi-controller"></i>
                Juegos
            </a>

           

            <div class="menu-title">REPORTES</div>

            <a href="reporte_general.php">
                <i class="bi bi-grid"></i>
                Reporte general
            </a>

            <a href="reporte_ventas.php">
                <i class="bi bi-graph-up-arrow"></i>
                Ventas
            </a>

            <a href="reporte_tickets.php">
                <i class="bi bi-receipt"></i>
                Tickets
            </a>

            <a href="reporte_sorteos.php">
                <i class="bi bi-calendar-check"></i>
                Reporte sorteos
            </a>

            <a href="reporte_premios.php">
                <i class="bi bi-trophy"></i>
                Premios
            </a>

            <a href="reporte_pagos.php">
                <i class="bi bi-cash-stack"></i>
                Pagos
            </a>

            <div class="menu-title">SISTEMA</div>

            <a href="#estado-sistema">
                <i class="bi bi-hdd-network"></i>
                Estado del sistema
            </a>

            <a href="#estadisticas">
                <i class="bi bi-bar-chart-line"></i>
                Estadísticas
            </a>

        </nav>

        <div class="sidebar-footer">

            <i class="bi bi-shield-check"></i>
            Sistema empresarial

            <br>

            PHP MVC + Python + MySQL

        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h5>Panel de administración</h5>
                <small>Centro de control empresarial</small>
            </div>

            <div class="topbar-actions">

                <a
                    href="/Consorcio-de-Bancas-Git/Seguridad/php/inicio.php"
                    class="btn btn-success back-button"
                >
                    <i class="bi bi-arrow-left-circle me-2"></i>
                    Volver al Panel de Administrador
                </a>

                <div class="user-chip">

                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <strong>
                            <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        <br>

                        <small>Administrador</small>
                    </div>

                </div>

            </div>

        </header>

        <!-- BIENVENIDA -->
        <section class="welcome">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <span class="welcome-label">
                        <i class="bi bi-shield-check me-1"></i>
                        PANEL DE CONTROL
                    </span>

                    <h1>Bienvenido a Consorcio de Bancas</h1>

                    <p>
                        Administra tus operaciones, consulta reportes
                        y supervisa el rendimiento de tu negocio
                        desde un solo lugar.
                    </p>

                    <span class="system-badge">
                        <i class="bi bi-circle-fill"></i>
                        Plataforma de administración
                    </span>

                </div>

                <div class="col-md-4">

                    <div class="welcome-icon">
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>

                </div>

            </div>

        </section>

        <!-- INDICADORES -->
        <div class="section-heading">

            <div>
                <h5>Resumen del sistema</h5>
                <small>Información consultada desde FastAPI</small>
            </div>

        </div>

        <section class="kpi-grid">

            <div class="kpi">

                <div class="kpi-icon">
                    <i class="bi bi-ticket-perforated-fill"></i>
                </div>

                <small>Loterías registradas</small>

                <h3><?= number_format((int) $totalLoterias) ?></h3>

                <small>Registros consultados</small>

            </div>

            <div class="kpi">

                <div class="kpi-icon">
                    <i class="bi bi-calendar-event-fill"></i>
                </div>

                <small>Sorteos registrados</small>

                <h3><?= number_format((int) $totalSorteos) ?></h3>

                <small>Registros consultados</small>

            </div>

            <div class="kpi">

                <div class="kpi-icon">
                    <i class="bi bi-controller"></i>
                </div>

                <small>Juegos registrados</small>

                <h3><?= number_format((int) $totalJuegos) ?></h3>

                <small>Registros consultados</small>

            </div>

            <div class="kpi">

                <div class="kpi-icon">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>

                <small>API Python</small>

                <h3 class="kpi-status">
                    <?= $apiDisponible ? 'Conectada' : 'Desconectada' ?>
                </h3>

                <small>Servicio FastAPI</small>

            </div>

            <div class="kpi">

                <div class="kpi-icon">
                    <i class="bi bi-database-fill"></i>
                </div>

                <small>Base de datos</small>

                <h3 class="kpi-status">
                    <?= $baseDatosDisponible ? 'Conectada' : 'Desconectada' ?>
                </h3>

                <small>Servidor MySQL</small>

            </div>

        </section>

        <!-- CENTRO DE REPORTES -->
        <div class="section-heading">

            <div>
                <h5>Centro de reportes</h5>
                <small>Consulta y administra la información del negocio</small>
            </div>

            <span class="report-count">
                <?= count($reportes) ?> reportes
            </span>

        </div>

        <section class="reports-grid">

            <?php foreach ($reportes as $reporte): ?>

                <a
                    href="<?= htmlspecialchars($reporte['url'], ENT_QUOTES, 'UTF-8') ?>"
                    class="report-card"
                >

                    <div class="report-top">

                        <div class="report-icon">
                            <i class="bi <?= htmlspecialchars($reporte['icono'], ENT_QUOTES, 'UTF-8') ?>"></i>
                        </div>

                        <i class="bi bi-arrow-up-right report-arrow"></i>

                    </div>

                    <h6>
                        <?= htmlspecialchars($reporte['nombre'], ENT_QUOTES, 'UTF-8') ?>
                    </h6>

                    <p>
                        <?= htmlspecialchars($reporte['descripcion'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <span class="report-link">
                        Abrir reporte
                        <i class="bi bi-arrow-right"></i>
                    </span>

                </a>

            <?php endforeach; ?>

        </section>

        <!-- ESTADÍSTICAS Y ESTADO DEL SISTEMA -->
        <div class="section-heading" id="estadisticas">

            <div>
                <h5>Centro de estadísticas</h5>
                <small>Indicadores financieros consultados desde FastAPI y MySQL</small>
            </div>

        </div>

        <section class="row g-4">

            <!-- ESTADÍSTICAS -->
            <div class="col-lg-7">

                <div class="panel">

                    <div class="panel-heading">

                        <h6>
                            <i class="bi bi-bar-chart-line me-2"></i>
                            Rendimiento financiero
                        </h6>

                    </div>

                    <div class="panel-body">

                        <div class="bl-estadisticas">

                            <div class="bl-estadistica-card">

                                <div class="bl-estadistica-titulo">
                                    <i class="bi bi-graph-up-arrow"></i>
                                    Ventas válidas
                                </div>

                                <div class="bl-estadistica-valor">
                                    RD$ <?= number_format((float) $ventasTotales, 2) ?>
                                </div>

                                <div class="bl-estadistica-detalle">
                                    Ventas válidas del período
                                </div>

                                <?php if ($errorEstadisticasVentas): ?>
                                    <div class="bl-estadistica-error">
                                        No fue posible consultar las ventas.
                                    </div>
                                <?php endif; ?>

                            </div>

                            <div class="bl-estadistica-card">

                                <div class="bl-estadistica-titulo">
                                    <i class="bi bi-cash-coin"></i>
                                    Pagos realizados
                                </div>

                                <div class="bl-estadistica-valor">
                                    RD$ <?= number_format((float) $pagosRealizados, 2) ?>
                                </div>

                                <div class="bl-estadistica-detalle">
                                    <?= number_format((int) $cantidadPagosRealizados) ?>
                                    pagos confirmados
                                </div>

                                <?php if ($errorEstadisticasPagos): ?>
                                    <div class="bl-estadistica-error">
                                        No fue posible consultar los pagos.
                                    </div>
                                <?php endif; ?>

                            </div>

                        </div>

                        <!-- GRÁFICO COMPARATIVO -->
                        <div class="bl-grafico">

                            <div class="bl-grafico-titulo">
                                <i class="bi bi-bar-chart-line"></i>
                                Comparativo de ventas y pagos
                            </div>

                            <div class="bl-barra-grupo">

                                <div class="bl-barra-encabezado">

                                    <span>Ventas válidas</span>

                                    <span>
                                        RD$ <?= number_format((float) $ventasTotales, 2) ?>
                                    </span>

                                </div>

                                <div class="bl-barra-fondo">

                                    <div
                                        class="bl-barra bl-barra-ventas"
                                        style="width: <?= round($porcentajeVentas, 2) ?>%;"
                                    ></div>

                                </div>

                            </div>

                            <div class="bl-barra-grupo">

                                <div class="bl-barra-encabezado">

                                    <span>Pagos realizados</span>

                                    <span>
                                        RD$ <?= number_format((float) $pagosRealizados, 2) ?>
                                    </span>

                                </div>

                                <div class="bl-barra-fondo">

                                    <div
                                        class="bl-barra bl-barra-pagos"
                                        style="width: <?= round($porcentajePagos, 2) ?>%;"
                                    ></div>

                                </div>

                            </div>

                            <div class="bl-periodo">

                                <i class="bi bi-calendar3 me-1"></i>

                                Período:
                                <?= date('d/m/Y', strtotime($desdeEstadisticas)) ?>
                                al
                                <?= date('d/m/Y', strtotime($hastaEstadisticas)) ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ESTADO DEL SISTEMA -->
            <div class="col-lg-5" id="estado-sistema">

                <div class="panel">

                    <div class="panel-heading">

                        <h6>
                            <i class="bi bi-activity me-2"></i>
                            Estado de los servicios
                        </h6>

                    </div>

                    <div class="panel-body">

                        <div class="service">

                            <span class="service-name">
                                <i class="bi bi-lightning-charge me-2"></i>
                                FastAPI
                            </span>

                            <span class="status <?= $apiDisponible ? 'ok' : 'error' ?>">

                                <i class="bi <?= $apiDisponible ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?>"></i>

                                <?= $apiDisponible ? 'Conectada' : 'Desconectada' ?>

                            </span>

                        </div>

                        <div class="service">

                            <span class="service-name">
                                <i class="bi bi-database me-2"></i>
                                MySQL
                            </span>

                            <span class="status <?= $baseDatosDisponible ? 'ok' : 'error' ?>">

                                <i class="bi <?= $baseDatosDisponible ? 'bi-check-circle-fill' : 'bi-x-circle-fill' ?>"></i>

                                <?= $baseDatosDisponible ? 'Conectada' : 'Desconectada' ?>

                            </span>

                        </div>

                        <div class="service">

                            <span class="service-name">
                                <i class="bi bi-code-slash me-2"></i>
                                PHP MVC
                            </span>

                            <span class="status ok">
                                <i class="bi bi-check-circle-fill"></i>
                                Activo
                            </span>

                        </div>

                        <div class="service">

                            <span class="service-name">
                                <i class="bi bi-calendar3 me-2"></i>
                                Fecha de consulta
                            </span>

                            <span class="status date-status">
                                <?= date('d/m/Y H:i') ?>
                            </span>

                        </div>

                        <?php if (!$apiDisponible || !$baseDatosDisponible): ?>

                            <div class="alert alert-warning mt-3 mb-0">

                                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                                Uno o más servicios no están disponibles.

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </section>

        <!-- AVISOS DE CONSULTAS -->
        <?php if (
            $errorLoterias !== null ||
            $errorSorteos !== null ||
            $errorJuegos !== null ||
            $errorEstadisticasVentas ||
            $errorEstadisticasPagos
        ): ?>

            <div class="alert alert-warning mt-4">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                Algunas consultas no pudieron completarse.
                Revisa FastAPI y los detalles de las respuestas.

            </div>

        <?php endif; ?>

        <!-- FOOTER -->
        <footer class="footer">

            Banca Loca Enterprise © <?= date('Y') ?>

            <br>

            Plataforma empresarial de administración y análisis

        </footer>

    </main>

</div>

</body>
</html>
