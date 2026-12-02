
<?php

/**
 * ==========================================================
 * CONTROLADOR DE VENTAS
 * Integración con FastAPI
 * ==========================================================
 */

// Cargar el modelo de comunicación con FastAPI.
require_once dirname(__DIR__) . '/modelos/ApiPythonModel.php';


class VentasController
{
    private ApiPythonModel $apiPython;

    public function __construct()
    {
        $this->apiPython = new ApiPythonModel();
    }

    /**
     * Validar formato de fecha.
     */
    private function validarFecha($fecha): bool
    {
        if (!is_string($fecha)) {
            return false;
        }

        $formato = DateTime::createFromFormat('!Y-m-d', $fecha);

        return $formato !== false
            && $formato->format('Y-m-d') === $fecha;
    }

    /**
     * Validar identificadores numéricos.
     */
    private function validarId($valor): int
    {
        if (!is_scalar($valor)) {
            return 0;
        }

        $id = filter_var($valor, FILTER_VALIDATE_INT);

        return ($id !== false && $id > 0) ? $id : 0;
    }

    /**
     * ======================================================
     * MOSTRAR REPORTE DE VENTAS
     * ======================================================
     */
    public function index(mysqli $conexion): void
    {
        // --------------------------------------------------
        // 1. INICIALIZAR VARIABLES
        // --------------------------------------------------

        $resumen = [
            'total_tickets' => 0,
            'tickets_activos' => 0,
            'tickets_anulados' => 0,
            'ventas_validas' => 0,
            'ventas_anuladas' => 0
        ];

        $ventas = [];
        $usuarios = [];
        $loterias = [];
        $sorteos = [];

        $error = '';

        // --------------------------------------------------
        // 2. VALORES INICIALES DE LOS FILTROS
        // --------------------------------------------------

        $desde = '2026-10-01';
        $hasta = date('Y-m-d');

        $usuario = 0;
        $loteria = 0;
        $sorteo = 0;

        // --------------------------------------------------
        // 3. RECIBIR FECHAS
        // --------------------------------------------------

        $fechaDesde = $_GET['desde'] ?? $desde;
        $fechaHasta = $_GET['hasta'] ?? $hasta;

        if ($this->validarFecha($fechaDesde)) {
            $desde = $fechaDesde;
        }

        if (
            $this->validarFecha($fechaHasta)
            && $fechaHasta >= $desde
        ) {
            $hasta = $fechaHasta;
        }

        // --------------------------------------------------
        // 4. RECIBIR IDENTIFICADORES
        // --------------------------------------------------

        $usuario = $this->validarId(
            $_GET['usuario'] ?? 0
        );

        $loteria = $this->validarId(
            $_GET['loteria'] ?? 0
        );

        $sorteo = $this->validarId(
            $_GET['sorteo'] ?? 0
        );

        // --------------------------------------------------
        // 5. PREPARAR FILTROS
        // --------------------------------------------------

        $filtros = [
            'desde' => $desde,
            'hasta' => $hasta,
            'usuario' => $usuario,
            'loteria' => $loteria,
            'sorteo' => $sorteo
        ];

        // --------------------------------------------------
        // 6. CONSULTAR REPORTE DESDE FASTAPI
        // --------------------------------------------------

        try {

            $resultado = $this->apiPython->obtenerVentas(
                $desde,
                $hasta,
                $usuario,
                $loteria,
                $sorteo
            );

            if ($resultado === null) {

                $error = 'No fue posible consultar el reporte de ventas. '
                       . $this->apiPython->obtenerUltimoError();

            } else {

                // Resumen de ventas.
                if (isset($resultado['resumen']) && is_array($resultado['resumen'])) {

                    $resumen = array_merge(
                        $resumen,
                        $resultado['resumen']
                    );
                }

                // Detalle de tickets y jugadas.
                $ventas = $resultado['ventas'] ?? [];

                // Listado de usuarios.
                $usuarios = $resultado['usuarios'] ?? [];

                // Listado de loterías.
                $loterias = $resultado['loterias'] ?? [];

                // Listado de sorteos.
                $sorteos = $resultado['sorteos'] ?? [];

                // Comprobar que los resultados sean arreglos.
                $ventas = is_array($ventas) ? $ventas : [];
                $usuarios = is_array($usuarios) ? $usuarios : [];
                $loterias = is_array($loterias) ? $loterias : [];
                $sorteos = is_array($sorteos) ? $sorteos : [];
            }

        } catch (Throwable $e) {

            error_log(
                'Error en VentasController: ' . $e->getMessage()
            );

            $error = 'No fue posible cargar el reporte de ventas. '
                   . 'Verifica la conexión con FastAPI.';
        }

        // --------------------------------------------------
        // 7. CARGAR LA VISTA
        // --------------------------------------------------

        $vista = dirname(__DIR__) . '/vistas/ventas.php';

        if (!file_exists($vista)) {

            http_response_code(500);

            exit('Error: no se encontró la vista vistas/ventas.php.');
        }

        // Enviar las variables a la vista.
        require $vista;
    }
}
