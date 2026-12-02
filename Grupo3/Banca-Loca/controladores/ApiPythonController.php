
<?php

// Protección de sesión centralizada de Consorcio de Bancas.
require_once __DIR__ . '/../seguridad/sesion.php';

// Modelo de comunicación con FastAPI.
require_once __DIR__ . '/../modelos/ApiPythonModel.php';

class ApiPythonController
{
    private $apiPython;

    public function __construct()
    {
        $this->apiPython = new ApiPythonModel();
    }

    // Mostrar loterías.
    public function loterias()
    {
        $resultado = $this->apiPython->obtenerLoterias();

        $loterias = [];
        $total = 0;
        $error = null;

        if ($resultado !== null) {
            $loterias = $resultado['loterias'] ?? [];
            $total = $resultado['total'] ?? count($loterias);
        } else {
            $error = $this->apiPython->obtenerUltimoError();
        }

        require __DIR__ . '/../vistas/loterias_api.php';
    }

    // Mostrar sorteos.
    public function sorteos()
    {
        $resultado = $this->apiPython->obtenerSorteos();

        $sorteos = [];
        $total = 0;
        $error = null;

        if ($resultado !== null) {
            $sorteos = $resultado['sorteos'] ?? [];
            $total = $resultado['total'] ?? count($sorteos);
        } else {
            $error = $this->apiPython->obtenerUltimoError();
        }

        require __DIR__ . '/../vistas/sorteos_api.php';
    }

    // Mostrar juegos.
    public function juegos()
    {
        $resultado = $this->apiPython->obtenerJuegos();

        $juegos = [];
        $total = 0;
        $error = null;

        if ($resultado !== null) {
            $juegos = $resultado['juegos'] ?? [];
            $total = $resultado['total'] ?? count($juegos);
        } else {
            $error = $this->apiPython->obtenerUltimoError();
        }

        require __DIR__ . '/../vistas/juegos_api.php';
    }

    // Dashboard de integración Python.
    public function dashboard()
    {
        // ==========================================
        // LOTERÍAS
        // ==========================================

        $resultadoLoterias = $this->apiPython->obtenerLoterias();

        $totalLoterias = is_array($resultadoLoterias)
            ? ($resultadoLoterias['total']
                ?? count($resultadoLoterias['loterias'] ?? []))
            : 0;

        $errorLoterias = $resultadoLoterias === null
            ? $this->apiPython->obtenerUltimoError()
            : null;

        // ==========================================
        // SORTEOS
        // ==========================================

        $resultadoSorteos = $this->apiPython->obtenerSorteos();

        $totalSorteos = is_array($resultadoSorteos)
            ? ($resultadoSorteos['total']
                ?? count($resultadoSorteos['sorteos'] ?? []))
            : 0;

        $errorSorteos = $resultadoSorteos === null
            ? $this->apiPython->obtenerUltimoError()
            : null;

        // ==========================================
        // JUEGOS
        // ==========================================

        $resultadoJuegos = $this->apiPython->obtenerJuegos();

        $totalJuegos = is_array($resultadoJuegos)
            ? ($resultadoJuegos['total']
                ?? count($resultadoJuegos['juegos'] ?? []))
            : 0;

        $errorJuegos = $resultadoJuegos === null
            ? $this->apiPython->obtenerUltimoError()
            : null;

        // ==========================================
        // ESTADO DE FASTAPI
        // ==========================================

        $estadoApi = $this->apiPython->obtenerEstado();

        $errorApi = $estadoApi === null
            ? $this->apiPython->obtenerUltimoError()
            : null;

        // ==========================================
        // ESTADO DE MYSQL
        // ==========================================

        $estadoBD = $this->apiPython->comprobarBaseDatos();

        $errorBD = $estadoBD === null
            ? $this->apiPython->obtenerUltimoError()
            : null;

        $apiDisponible = $estadoApi !== null;
        $baseDatosDisponible = $estadoBD !== null;

        // ==========================================
        // CENTRO DE ESTADÍSTICAS
        // ==========================================

        $desdeEstadisticas = date('Y-m-01');
        $hastaEstadisticas = date('Y-m-d');

        $ventasTotales = 0.0;
        $pagosRealizados = 0.0;
        $cantidadPagosRealizados = 0;

        $errorEstadisticasVentas = false;
        $errorEstadisticasPagos = false;

        $mensajeErrorVentas = null;
        $mensajeErrorPagos = null;

        // VENTAS VÁLIDAS DEL MES.

        $resultadoVentas = $this->apiPython->obtenerVentas(
            $desdeEstadisticas,
            $hastaEstadisticas
        );

        if (
            is_array($resultadoVentas) &&
            isset($resultadoVentas['resumen']) &&
            is_array($resultadoVentas['resumen']) &&
            isset($resultadoVentas['resumen']['ventas_validas']) &&
            is_numeric($resultadoVentas['resumen']['ventas_validas'])
        ) {
            $ventasTotales = (float)
                $resultadoVentas['resumen']['ventas_validas'];
        } else {
            $errorEstadisticasVentas = true;

            $mensajeErrorVentas = $resultadoVentas === null
                ? $this->apiPython->obtenerUltimoError()
                : 'La respuesta no contiene el resumen de ventas válidas.';
        }

        // PAGOS EFECTIVAMENTE REALIZADOS.

        $resultadoPagos = $this->apiPython->obtenerVistaPagos();

        if (
            is_array($resultadoPagos) &&
            isset($resultadoPagos['pagos']) &&
            is_array($resultadoPagos['pagos'])
        ) {
            foreach ($resultadoPagos['pagos'] as $pago) {

                if (!is_array($pago)) {
                    continue;
                }

                $estadoPago = strtolower(
                    trim((string) ($pago['estado'] ?? ''))
                );

                $fechaPago = substr(
                    trim((string) ($pago['fecha_pago'] ?? '')),
                    0,
                    10
                );

                $montoPago = $pago['premio'] ?? 0;

                if (
                    $estadoPago === 'pagado' &&
                    $fechaPago !== '' &&
                    $fechaPago >= $desdeEstadisticas &&
                    $fechaPago <= $hastaEstadisticas &&
                    is_numeric($montoPago)
                ) {
                    $pagosRealizados += (float) $montoPago;
                    $cantidadPagosRealizados++;
                }
            }
        } else {
            $errorEstadisticasPagos = true;

            $mensajeErrorPagos = $resultadoPagos === null
                ? $this->apiPython->obtenerUltimoError()
                : 'La respuesta no contiene una lista válida de pagos.';
        }

        // ==========================================
        // CARGAR VISTA
        // ==========================================

        require __DIR__ . '/../vistas/dashboard_python.php';
    }
}
