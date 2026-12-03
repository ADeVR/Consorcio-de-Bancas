/*
  PEGAR al FINAL de js/script.js
  (usa jQuery, que ya está cargado en tu HTML)
*/

// ---------- 1. Datos de cada tipo de servidor ----------
const CLAVE_SERVIDOR = "bancaServidor";

const SERVIDORES = {
    apache: { nombre: "Apache",           tecnologia: "PHP", extension: ".php" },
    iis:    { nombre: "IIS (Windows)",    tecnologia: "ASP", extension: ".asp" },
    nginx:  { nombre: "Nginx",            tecnologia: "Nginx", extension: ".php" }
};

// ---------- 2. Leer y guardar la configuración ----------
function obtenerServidor() {
    try {
        const guardado = localStorage.getItem(CLAVE_SERVIDOR);
        return guardado ? JSON.parse(guardado) : null;
    } catch (e) {
        return null;
    }
}

function guardarServidor(tipo, url) {
    const config = {
        tipo: tipo,
        url: url.replace(/\/+$/, ""),   // quita "/" al final
        extension: SERVIDORES[tipo].extension
    };
    localStorage.setItem(CLAVE_SERVIDOR, JSON.stringify(config));
    return config;
}

// ---------- 3. Función para que OTROS módulos la usen ----------
// Ejemplo: rutaBackend("login")  ->  "http://localhost/banca/login.php"
function rutaBackend(nombreArchivo) {
    const config = obtenerServidor();
    if (!config) return nombreArchivo;
    return config.url + "/" + nombreArchivo + config.extension;
}

// ---------- 4. Validación ----------
function validarServidor(tipo, url) {
    if (!tipo) return "Elige un tipo de servidor.";
    if (!/^https?:\/\/.+/i.test(url)) {
        return "La dirección debe empezar con http:// o https://";
    }
    return "";
}

// ---------- 5. Mostrar estado en pantalla ----------
function mostrarEstadoServidor() {
    const config = obtenerServidor();
    const $estado = $("#estadoServidor");

    if (!config) {
        $estado.attr("class", "alert alert-secondary mt-3 mb-0 py-2")
               .text("Aún no has configurado un servidor.");
        return;
    }

    const info = SERVIDORES[config.tipo];
    $estado.attr("class", "alert alert-success mt-3 mb-0 py-2")
           .text("Servidor activo: " + info.nombre + " (" + info.tecnologia +
                 ") en " + config.url);
}

function cargarServidorEnFormulario() {
    const config = obtenerServidor();
    if (!config) return;
    $("input[name='tipoServidor'][value='" + config.tipo + "']").prop("checked", true);
    $("#urlServidor").val(config.url);
}

// ---------- 6. Eventos ----------
$(function () {

    cargarServidorEnFormulario();
    mostrarEstadoServidor();

    // Guardar
    $("#btnGuardarServidor").on("click", function () {
        const tipo = $("input[name='tipoServidor']:checked").val();
        const url  = $("#urlServidor").val().trim();
        const error = validarServidor(tipo, url);

        $("#errorServidor").text(error);
        if (error) return;

        guardarServidor(tipo, url);
        mostrarEstadoServidor();
    });

    // Probar conexión
    $("#btnProbarServidor").on("click", function () {
        const url = $("#urlServidor").val().trim();
        const error = validarServidor("apache", url); // solo valida la URL
        $("#errorServidor").text(error);
        if (error) return;

        $("#estadoServidor")
            .attr("class", "alert alert-info mt-3 mb-0 py-2")
            .text("Probando conexión...");

        // no-cors: solo confirma si el servidor responde
        fetch(url, { mode: "no-cors" })
            .then(function () {
                $("#estadoServidor")
                    .attr("class", "alert alert-success mt-3 mb-0 py-2")
                    .text("El servidor respondió correctamente.");
            })
            .catch(function () {
                $("#estadoServidor")
                    .attr("class", "alert alert-danger mt-3 mb-0 py-2")
                    .text("No se pudo conectar. Revisa que el servidor esté encendido y la dirección sea correcta.");
            });
    });
});

/*
  ---------- 7. Para el botón "Exportar configuración" ----------
  Dentro de tu función que arma el JSON, agrega esta línea al objeto:

      servidor: obtenerServidor(),
*/