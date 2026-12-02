
<?php

/**
 * ==========================================================
 * VISTA DEL REPORTE GENERAL Y ESTADÍSTICAS
 * Sistema Banca Loca
 * ==========================================================
 */

$desde = $desde ?? date('Y-m-01');
$hasta = $hasta ?? date('Y-m-d');

$ventas = $resumen['ventas'] ?? [];
$premios = $resumen['premios'] ?? [];
$pagos = $resumen['pagos'] ?? [];

$error = $error ?? '';

/**
 * FORMATO DE DINERO
 */
function generalDinero($valor): string
{
    return 'RD$ ' . number_format((float)$valor, 2);
}

/**
 * ==========================================================
 * CÁLCULOS ESTADÍSTICOS
 * ==========================================================
 */

// VENTAS Y TICKETS

$totalTickets = (int)($ventas['total_tickets'] ?? 0);

$ticketsActivos = (int)($ventas['tickets_activos'] ?? 0);

$ticketsAnulados = (int)($ventas['tickets_anulados'] ?? 0);

$porcentajeActivos = $totalTickets > 0
    ? round(($ticketsActivos / $totalTickets) * 100, 1)
    : 0;

$porcentajeAnulados = $totalTickets > 0
    ? round(($ticketsAnulados / $totalTickets) * 100, 1)
    : 0;

// MONTOS DE VENTAS

$ventasValidas = (float)($ventas['ventas_validas'] ?? 0);

$ventasAnuladas = (float)($ventas['ventas_anuladas'] ?? 0);

$totalVentas = $ventasValidas + $ventasAnuladas;

$porcentajeVentasValidas = $totalVentas > 0
    ? round(($ventasValidas / $totalVentas) * 100, 1)
    : 0;

$porcentajeVentasAnuladas = $totalVentas > 0
    ? round(($ventasAnuladas / $totalVentas) * 100, 1)
    : 0;

// PREMIOS

$totalPremios = (int)($premios['total_premios'] ?? 0);

$premiosGanadores = (int)($premios['premios_ganadores'] ?? 0);

$premiosPagados = (int)($premios['premios_pagados'] ?? 0);

// PAGOS

$totalPagos = (int)($pagos['total_pagos'] ?? 0);

$pagosRealizados = (int)($pagos['pagos_realizados'] ?? 0);

$pagosPendientes = (int)($pagos['pagos_pendientes'] ?? 0);

$porcentajePagados = $totalPagos > 0
    ? round(($pagosRealizados / $totalPagos) * 100, 1)
    : 0;

$porcentajePendientes = $totalPagos > 0
    ? round(($pagosPendientes / $totalPagos) * 100, 1)
    : 0;

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Estadísticas Generales | Banca Loca</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/banca_loca/reportes.css?v=4">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="/banca_loca/general.css?v=1">

    <style>

        .estadistica-card {
            border: none;
            border-radius: 14px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .estadistica-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(0,0,0,.08);
        }

        .estadistica-card .card-body {
            position: relative;
            padding: 24px;
        }

        .general-title {
            color: #6c757d;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .general-value {
            font-size: 25px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .general-icon {
            position: absolute;
            right: 20px;
            top: 24px;
            font-size: 30px;
            opacity: .16;
        }

        .grafico-card {
            border: none;
            border-radius: 14px;
        }

        .grafico-contenedor {
            position: relative;
            height: 300px;
            width: 100%;
        }

        .seccion-titulo {
            font-weight: 750;
            margin-bottom: 18px;
        }

        .estadistica-porcentaje {
            font-size: 14px;
            font-weight: 700;
        }

        @media print {

            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                break-inside: avoid;
            }

            .grafico-contenedor {
                height: 230px;
            }

            .container-fluid {
                padding: 0 !important;
            }

        }

    </style>

</head>

<body>

<div class="container-fluid py-4">

    <!-- ==================================================
         ENCABEZADO
    =================================================== -->

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                <i class="bi bi-bar-chart-line text-success"></i>

                Estadísticas Generales

            </h3>

            <p class="text-muted mb-0">

                Análisis estadístico de las operaciones del Consorcio de Bancas 

            </p>

        </div>

        <div class="d-flex gap-2 no-print">

            <a href="/banca_loca/reportes.php"
               class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left"></i>

                Volver a reportes

            </a>

            <button onclick="window.print()"
                    class="btn btn-success">

                <i class="bi bi-printer"></i>

                Imprimir

            </button>

        </div>

    </div>


    <!-- ==================================================
         MENSAJE DE ERROR
    =================================================== -->

    <?php if ($error !== ''): ?>

        <div class="alert alert-danger">

            <i class="bi bi-exclamation-triangle"></i>

            <?= htmlspecialchars($error) ?>

        </div>

    <?php endif; ?>


    <!-- ==================================================
         FILTROS
    =================================================== -->

    <div class="card shadow-sm border-0 mb-4 no-print">

        <div class="card-body">

            <form method="GET"
                  action="/banca_loca/reporte_general.php">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Fecha desde

                        </label>

                        <input type="date"
                               name="desde"
                               class="form-control"
                               value="<?= htmlspecialchars($desde) ?>"
                               max="<?= date('Y-m-d') ?>"
                               required>

                    </div>

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Fecha hasta

                        </label>

                        <input type="date"
                               name="hasta"
                               class="form-control"
                               value="<?= htmlspecialchars($hasta) ?>"
                               max="<?= date('Y-m-d') ?>"
                               required>

                    </div>

                    <div class="col-md-4">

                        <button type="submit"
                                class="btn btn-success w-100">

                            <i class="bi bi-search"></i>

                            Consultar estadísticas

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    <!-- ==================================================
         RESUMEN DE VENTAS
    =================================================== -->

    <h5 class="seccion-titulo">

        <i class="bi bi-cash-stack text-success"></i>

        Resumen de ventas

    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Ventas válidas
                    </div>

                    <div class="general-value text-success">

                        <?= generalDinero($ventasValidas) ?>

                    </div>

                    <i class="bi bi-cash-stack general-icon text-success"></i>

                    <small class="text-success">

                        <?= $porcentajeVentasValidas ?>% del total

                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Ventas anuladas
                    </div>

                    <div class="general-value text-danger">

                        <?= generalDinero($ventasAnuladas) ?>

                    </div>

                    <i class="bi bi-cash general-icon text-danger"></i>

                    <small class="text-danger">

                        <?= $porcentajeVentasAnuladas ?>% del total

                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Tickets activos
                    </div>

                    <div class="general-value text-primary">

                        <?= number_format($ticketsActivos) ?>

                    </div>

                    <i class="bi bi-receipt general-icon text-primary"></i>

                    <small class="text-primary">

                        <?= $porcentajeActivos ?>% del total

                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Tickets anulados
                    </div>

                    <div class="general-value text-danger">

                        <?= number_format($ticketsAnulados) ?>

                    </div>

                    <i class="bi bi-receipt-cutoff general-icon text-danger"></i>

                    <small class="text-danger">

                        <?= $porcentajeAnulados ?>% del total

                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         RESUMEN DE PREMIOS
    =================================================== -->

    <h5 class="seccion-titulo">

        <i class="bi bi-trophy text-warning"></i>

        Resumen de premios

    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Total de premios registrados
                    </div>

                    <div class="general-value text-primary">

                        <?= number_format($totalPremios) ?>

                    </div>

                    <i class="bi bi-award general-icon text-primary"></i>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Premios ganadores
                    </div>

                    <div class="general-value text-warning">

                        <?= number_format($premiosGanadores) ?>

                    </div>

                    <i class="bi bi-trophy general-icon text-warning"></i>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Premios pagados
                    </div>

                    <div class="general-value text-success">

                        <?= number_format($premiosPagados) ?>

                    </div>

                    <i class="bi bi-check-circle general-icon text-success"></i>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Premios pendientes estimados
                    </div>

                    <div class="general-value text-danger">

                        <?= generalDinero($premios['monto_pendiente_estimado'] ?? 0) ?>

                    </div>

                    <i class="bi bi-hourglass-split general-icon text-danger"></i>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         RESUMEN DE PAGOS
    =================================================== -->

    <h5 class="seccion-titulo">

        <i class="bi bi-wallet2 text-success"></i>

        Resumen de pagos

    </h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Total de pagos
                    </div>

                    <div class="general-value text-primary">

                        <?= number_format($totalPagos) ?>

                    </div>

                    <i class="bi bi-wallet general-icon text-primary"></i>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Pagos realizados
                    </div>

                    <div class="general-value text-success">

                        <?= number_format($pagosRealizados) ?>

                    </div>

                    <i class="bi bi-check-circle general-icon text-success"></i>

                    <small class="text-success">

                        <?= $porcentajePagados ?>% del total

                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Monto pagado
                    </div>

                    <div class="general-value text-success">

                        <?= generalDinero($pagos['monto_pagado'] ?? 0) ?>

                    </div>

                    <i class="bi bi-cash-coin general-icon text-success"></i>

                </div>

            </div>

        </div>

        <div class="col-md-6 col-xl-3">

            <div class="card estadistica-card shadow-sm h-100">

                <div class="card-body">

                    <div class="general-title">
                        Pagos pendientes
                    </div>

                    <div class="general-value text-danger">

                        <?= generalDinero($pagos['monto_pendiente'] ?? 0) ?>

                    </div>

                    <i class="bi bi-clock-history general-icon text-danger"></i>

                    <small class="text-danger">

                        <?= $porcentajePendientes ?>% del total

                    </small>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         ANÁLISIS ESTADÍSTICO Y GRÁFICOS
    =================================================== -->

    <h5 class="seccion-titulo mt-5">

        <i class="bi bi-graph-up-arrow text-success"></i>

        Análisis estadístico

    </h5>

    <div class="row g-4 mb-4">

        <!-- GRÁFICO DE VENTAS -->

        <div class="col-lg-6">

            <div class="card grafico-card shadow-sm h-100">

                <div class="card-body">

                    <h6 class="fw-bold mb-3">

                        Distribución de ventas

                    </h6>

                    <div class="grafico-contenedor">

                        <canvas id="graficoVentas"></canvas>

                    </div>

                </div>

            </div>

        </div>


        <!-- GRÁFICO DE PREMIOS -->

        <div class="col-lg-6">

            <div class="card grafico-card shadow-sm h-100">

                <div class="card-body">

                    <h6 class="fw-bold mb-3">

                        Comparación de premios

                    </h6>

                    <div class="grafico-contenedor">

                        <canvas id="graficoPremios"></canvas>

                    </div>

                </div>

            </div>

        </div>


        <!-- GRÁFICO DE PAGOS -->

        <div class="col-lg-6">

            <div class="card grafico-card shadow-sm h-100">

                <div class="card-body">

                    <h6 class="fw-bold mb-3">

                        Estado de los pagos

                    </h6>

                    <div class="grafico-contenedor">

                        <canvas id="graficoPagos"></canvas>

                    </div>

                </div>

            </div>

        </div>


        <!-- ESTADÍSTICAS DE TICKETS -->

        <div class="col-lg-6">

            <div class="card grafico-card shadow-sm h-100">

                <div class="card-body">

                    <h6 class="fw-bold mb-4">

                        Estado de los tickets

                    </h6>

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span>Tickets activos</span>

                            <strong><?= $porcentajeActivos ?>%</strong>

                        </div>

                        <div class="progress" style="height:12px">

                            <div class="progress-bar bg-success"
                                 role="progressbar"
                                 style="width:<?= $porcentajeActivos ?>%"
                                 aria-valuenow="<?= $porcentajeActivos ?>"
                                 aria-valuemin="0"
                                 aria-valuemax="100">

                            </div>

                        </div>

                    </div>

                    <div class="mb-4">

                        <div class="d-flex justify-content-between mb-2">

                            <span>Tickets anulados</span>

                            <strong><?= $porcentajeAnulados ?>%</strong>

                        </div>

                        <div class="progress" style="height:12px">

                            <div class="progress-bar bg-danger"
                                 role="progressbar"
                                 style="width:<?= $porcentajeAnulados ?>%"
                                 aria-valuenow="<?= $porcentajeAnulados ?>"
                                 aria-valuemin="0"
                                 aria-valuemax="100">

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">

                        <span>Total de tickets</span>

                        <strong><?= number_format($totalTickets) ?></strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>Tickets activos</span>

                        <strong class="text-success">

                            <?= number_format($ticketsActivos) ?>

                        </strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span>Tickets anulados</span>

                        <strong class="text-danger">

                            <?= number_format($ticketsAnulados) ?>

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         INFORMACIÓN DEL PERÍODO
    =================================================== -->

    <div class="card shadow-sm border-0 mt-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">

                <i class="bi bi-calendar-range"></i>

                Período consultado

            </h5>

            <div class="row">

                <div class="col-md-6">

                    <strong>Desde:</strong>

                    <?= htmlspecialchars($desde) ?>

                </div>

                <div class="col-md-6">

                    <strong>Hasta:</strong>

                    <?= htmlspecialchars($hasta) ?>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         PIE DE PÁGINA
    =================================================== -->

    <div class="text-center text-muted mt-4">

        <small>

            Consorcio de Bancas | Estadísticas Generales

        </small>

    </div>

</div>


<!-- ======================================================
     LIBRERÍAS
====================================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<!-- ======================================================
     GRÁFICOS ESTADÍSTICOS
====================================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    // DISTRIBUCIÓN DE VENTAS

    new Chart(document.getElementById('graficoVentas'), {

        type: 'doughnut',

        data: {

            labels: [
                'Ventas válidas',
                'Ventas anuladas'
            ],

            datasets: [{

                data: [
                    <?= json_encode($ventasValidas) ?>,
                    <?= json_encode($ventasAnuladas) ?>
                ],

                backgroundColor: [
                    '#198754',
                    '#dc3545'
                ],

                borderWidth: 0

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: 'bottom'

                }

            }

        }

    });


    // COMPARACIÓN DE PREMIOS

    new Chart(document.getElementById('graficoPremios'), {

        type: 'bar',

        data: {

            labels: [
                'Ganadores',
                'Pagados'
            ],

            datasets: [{

                label: 'Cantidad de premios',

                data: [
                    <?= json_encode($premiosGanadores) ?>,
                    <?= json_encode($premiosPagados) ?>
                ],

                backgroundColor: [
                    '#ffc107',
                    '#198754'
                ],

                borderRadius: 8

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    display: false

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0

                    }

                }

            }

        }

    });


    // ESTADO DE LOS PAGOS

    new Chart(document.getElementById('graficoPagos'), {

        type: 'doughnut',

        data: {

            labels: [
                'Pagos realizados',
                'Pagos pendientes'
            ],

            datasets: [{

                data: [
                    <?= json_encode($pagosRealizados) ?>,
                    <?= json_encode($pagosPendientes) ?>
                ],

                backgroundColor: [
                    '#198754',
                    '#fd7e14'
                ],

                borderWidth: 0

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: 'bottom'

                }

            }

        }

    });

});

</script>

</body>

</html>
