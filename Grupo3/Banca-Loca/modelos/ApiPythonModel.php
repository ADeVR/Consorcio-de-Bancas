
<?php

class ApiPythonModel
{
    private $baseUrl = 'http://127.0.0.1:8000';
    private $ultimoError = null;

    // ==========================================
    // MÉTODO CENTRAL DE COMUNICACIÓN CON FASTAPI
    // ==========================================

    private function consultar($endpoint)
    {
        $this->ultimoError = null;

        $endpoint = '/' . ltrim($endpoint, '/');

        $url = rtrim($this->baseUrl, '/') . $endpoint;

        $curl = curl_init();

        if ($curl === false) {
            $this->ultimoError = 'No se pudo inicializar cURL.';
            return null;
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);

        $respuesta = curl_exec($curl);

        $errorCurl = curl_error($curl);
        $codigoHTTP = (int) curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );

        curl_close($curl);

        // Error de comunicación.
        if ($respuesta === false) {
            $this->ultimoError = 'Error de conexión con FastAPI: '
                . $errorCurl;

            return null;
        }

        // Validar respuesta HTTP.
        if ($codigoHTTP < 200 || $codigoHTTP >= 300) {
            $this->ultimoError = 'FastAPI respondió con HTTP '
                . $codigoHTTP . ': ' . $respuesta;

            return null;
        }

        // Decodificar JSON.
        $datos = json_decode($respuesta, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->ultimoError = 'Error al interpretar JSON: '
                . json_last_error_msg();

            return null;
        }

        if (!is_array($datos)) {
            $this->ultimoError = 'La respuesta de FastAPI no es válida.';
            return null;
        }

        return $datos;
    }

    // ==========================================
    // OBTENER ÚLTIMO ERROR
    // ==========================================

    public function obtenerUltimoError()
    {
        return $this->ultimoError;
    }

    // ==========================================
    // ESTADO Y CONEXIONES
    // ==========================================

    public function obtenerEstado()
    {
        return $this->consultar('/api/estado');
    }

    public function comprobarBaseDatos()
    {
        return $this->consultar('/api/db-status');
    }

    // ==========================================
    // LOTERÍAS, SORTEOS Y JUEGOS
    // ==========================================

    public function obtenerLoterias()
    {
        return $this->consultar('/api/loterias');
    }

    public function obtenerSorteos()
    {
        return $this->consultar('/api/sorteos');
    }

    public function obtenerJuegos()
    {
        return $this->consultar('/api/juegos');
    }

    // ==========================================
    // TICKETS Y JUGADAS
    // ==========================================

    public function obtenerTickets()
    {
        return $this->consultar('/api/tickets');
    }

    public function obtenerJugadas()
    {
        return $this->consultar('/api/jugadas');
    }

    // ==========================================
    // PREMIOS Y PAGOS
    // ==========================================

    public function obtenerPremios()
    {
        return $this->consultar('/api/premios');
    }

    public function obtenerPagos()
    {
        return $this->consultar('/api/pagos');
    }

    public function obtenerVistaPagos()
    {
        return $this->consultar('/api/vista-pagos');
    }

    // ==========================================
    // VENTAS
    // ==========================================

    public function obtenerVentas(
        $desde,
        $hasta,
        $usuario = 0,
        $loteria = 0,
        $sorteo = 0
    ) {
        $parametros = http_build_query([
            'desde' => $desde,
            'hasta' => $hasta,
            'usuario' => $usuario,
            'loteria' => $loteria,
            'sorteo' => $sorteo
        ]);

        return $this->consultar('/api/ventas?' . $parametros);
    }

    // ==========================================
    // USUARIOS Y PERMISOS
    // ==========================================

    public function obtenerUsuarios()
    {
        return $this->consultar('/api/usuarios');
    }

    public function obtenerPermisos()
    {
        return $this->consultar('/api/permisos');
    }

    // ==========================================
    // NÚMEROS GANADORES Y BLOQUEADOS
    // ==========================================

    public function obtenerNumerosGanadores()
    {
        return $this->consultar('/api/numeros-ganadores');
    }

    public function obtenerNumerosBloqueados()
    {
        return $this->consultar('/api/numeros-bloqueados');
    }

    // ==========================================
    // SOLICITUDES DE ANULACIÓN
    // ==========================================

    public function obtenerSolicitudesAnulacion()
    {
        return $this->consultar('/api/solicitudes-anulacion');
    }

    // ==========================================
    // DÍAS DE SORTEO
    // ==========================================

    public function obtenerSorteoDias()
    {
        return $this->consultar('/api/sorteo-dias');
    }
}
