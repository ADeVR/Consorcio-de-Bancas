function validarCampos() {
  const primera = document.getElementById("primera").value;
  const segunda = document.getElementById("segunda").value;
  const tercera = document.getElementById("tercera").value;

  if (primera === "" || segunda === "" || tercera === "") {
    alert("Debe ingresar los tres números ganadores.");
    return false;
  }

  return true;
}

document
  .getElementById("validarResultado")
  .addEventListener("click", function () {
    if (!validarCampos()) {
      return;
    }

    const confirmarPrimera = document.getElementById("confirmarPrimera").value;
    const confirmarSegunda = document.getElementById("confirmarSegunda").value;
    const confirmarTercera = document.getElementById("confirmarTercera").value;

    const primera = document.getElementById("primera").value;
    const segunda = document.getElementById("segunda").value;
    const tercera = document.getElementById("tercera").value;

    if (
      confirmarPrimera === "" ||
      confirmarSegunda === "" ||
      confirmarTercera === ""
    ) {
      alert("Debe confirmar los tres números ganadores.");
      return;
    }

    if (
      primera !== confirmarPrimera ||
      segunda !== confirmarSegunda ||
      tercera !== confirmarTercera
    ) {
      alert("Los números ingresados y confirmados no coinciden.");
      return;
    }

    const automaticaPrimera =
      document.getElementById("automaticaPrimera").value;

    const automaticaSegunda =
      document.getElementById("automaticaSegunda").value;

    const automaticaTercera =
      document.getElementById("automaticaTercera").value;

    if (
      automaticaPrimera === "--" ||
      automaticaSegunda === "--" ||
      automaticaTercera === "--"
    ) {
      alert("Debe cargar primero el resultado automático.");
      return;
    }

    const primeraManual = Number(primera);
    const segundaManual = Number(segunda);
    const terceraManual = Number(tercera);

    const primeraAutomatica = Number(automaticaPrimera);
    const segundaAutomatica = Number(automaticaSegunda);
    const terceraAutomatica = Number(automaticaTercera);

    if (
      primera === automaticaPrimera &&
      segunda === automaticaSegunda &&
      tercera === automaticaTercera
    ) {
      //document.getElementById("estadoResultado").textContent = "Validado";

      cambiarEstado("Validado");

      $("#formularioGanador").show();

      bloquearResultado();

      document.getElementById("usuarioResultado").textContent =
        "usuario de prueba";

      document.getElementById("fechaResultado").textContent =
        new Date().toLocaleString();

      buscarGanadores();
      //alert("El resultado fue validado correctamente.");
    } else {
      //document.getElementById("estadoResultado").textContent = "En revisión";

      cambiarEstado("En revisión");

      $("#formularioGanador").hide();

      alert("Los resultados no coinciden. El resultado queda en revisión.");
    }
  });

$("#cargarResultado").click(function () {
  $.ajax({
    url: "/numero_ganador/Prueba_Resultado/Resultado.xml",
    dataType: "xml",
    success: function (xml) {
      const primera = $(xml).find("primera").text();
      const segunda = $(xml).find("segunda").text();
      const tercera = $(xml).find("tercera").text();

      $("#automaticaPrimera").val(primera);
      $("#automaticaSegunda").val(segunda);
      $("#automaticaTercera").val(tercera);

      alert("Resultado automático cargado correctamente.");
    },

    error: function () {
      alert("No se pudo cargar el resultado automático.");
    },
  });
});

function buscarGanadores() {
  const estado = document.getElementById("estadoResultado").textContent.trim();

  if (estado !== "Validado") {
    alert("El resultado debe estar validado antes de buscar los ganadores.");
    return;
  }
  const primera = document.getElementById("primera").value;
  const segunda = document.getElementById("segunda").value;
  const tercera = document.getElementById("tercera").value;

  $.ajax({
    url: "/Version _1/Prueba_Resultado/Jugada.xml",
    dataType: "xml",

    success: function (xml) {
      $("#tablaGanadores").empty();

      $(xml)
        .find("jugada")
        .each(function () {
          const codigoTicket = $(this).find("codigoTicket").text();

          const modalidad = $(this).find("modalidad").text();

          const numero = $(this).find("numero").text();

          const posicion = $(this).find("posicion").text();

          let ganador = false;

          if (posicion === "Primera" && numero === primera) {
            ganador = true;
          }

          if (posicion === "Segunda" && numero === segunda) {
            ganador = true;
          }

          if (posicion === "Tercera" && numero === tercera) {
            ganador = true;
          }

          if (ganador) {
            const fila = `
                        <tr>
                            <td>${codigoTicket}</td>
                            <td>${modalidad}</td>
                            <td>${posicion}</td>
                            <td>${numero}</td>
                        </tr>
                    `;

            $("#tablaGanadores").append(fila);
          }
        });
    },

    error: function () {
      alert("No se pudieron cargar las jugadas.");
    },
  });
}

function cambiarEstado(estado) {
  const elementoEstado = document.getElementById("estadoResultado");

  elementoEstado.textContent = estado;

  elementoEstado.classList.remove(
    "text-bg-secondary",
    "text-bg-success",
    "text-bg-warning",
  );

  if (estado === "Validado") {
    elementoEstado.classList.add("text-bg-success");
  } else if (estado === "En revisión") {
    elementoEstado.classList.add("text-bg-warning");
  } else {
    elementoEstado.classList.add("text-bg-secondary");
  }
}

function bloquearResultado() {
  document.getElementById("primera").disabled = true;
  document.getElementById("segunda").disabled = true;
  document.getElementById("tercera").disabled = true;

  document.getElementById("confirmarPrimera").disabled = true;
  document.getElementById("confirmarSegunda").disabled = true;
  document.getElementById("confirmarTercera").disabled = true;
}

$("#formRegistrarGanador").submit(function (e) {
  e.preventDefault();

  const estado = $("#estadoResultado").text().trim();

  if (estado !== "Validado") {
    $("#mensajeRegistro").text(
      "Primero debes validar los resultados del sorteo.",
    );
    return;
  }

  $.ajax({
    url: "http://localhost:8080/numero_ganador/base_datos/registrar_ganador.php",
    type: "POST",
    dataType: "json",

    data: {
      id_detalle: $("#id_detalle").val(),
      id_premio: $("#id_premio").val(),
      fecha_sorteo: $("#fecha_sorteo").val(),
    },

    success: function (respuesta) {
      console.log("Respuesta PHP:", respuesta);

      $("#mensajeRegistro").text(respuesta.mensaje);

      if (respuesta.success) {
        $("#formRegistrarGanador")[0].reset();

        // Actualizar la tabla de ganadores
        cargarGanadoresBD();
      }
    },

    error: function (xhr, estado, error) {
      console.error("Estado:", estado);
      console.error("Error:", error);
      console.error("Respuesta del servidor:", xhr.responseText);

      $("#mensajeRegistro").text(
        "No se pudo procesar la solicitud. Revisa la consola.",
      );
    },
  });
});

function cargarGanadoresBD() {
  $.ajax({
    url: "http://localhost:8080/numero_ganador/base_datos/consultar_ganadores.php",
    type: "GET",
    dataType: "json",

    success: function (respuesta) {
      const tabla = $("#tablaGanadoresBD");
      tabla.empty();

    
      let filas = "";

      if (respuesta.ganadores.length > 0) {
        respuesta.ganadores.forEach(function (ganador) {
          filas += `
            <tr>
                <td>${ganador.id}</td>
                <td>${ganador.id_detalle}</td>
                <td>${ganador.id_premio}</td>
                <td>${ganador.nombre_premio}</td>
                <td>${ganador.fecha_sorteo}</td>
            </tr>
        `;
        });
      } else {
        filas = `
        <tr>
            <td colspan="5">No hay ganadores registrados.</td>
        </tr>
    `;
      }

      $("#tablaGanadoresBD").html(filas);

      /*if (respuesta.success) {
        if (respuesta.ganadores.length === 0) {
          tabla.append(
            $("<tr>").append(
              $("<td>", {
                colspan: 4,
                text: "No hay ganadores registrados.",
              }),
            ),
          );
          return;
        }

        respuesta.ganadores.forEach(function (ganador) {
          const fila = $("<tr>");

          fila.append($("<td>").text(ganador.id));
          fila.append($("<td>").text(ganador.id_detalle));
          fila.append($("<td>").text(ganador.id_premio));
          fila.append($("<td>").text(ganador.fecha_sorteo));

          tabla.append(fila);
        });
      } else {
        tabla.append(
          $("<tr>").append(
            $("<td>", {
              colspan: 4,
              text: respuesta.mensaje,
            }),
          ),
        );
      }*/
    },

    error: function (xhr, estado, error) {
      console.error("Error al consultar ganadores:", error);
      console.error("Respuesta del servidor:", xhr.responseText);

      $("#tablaGanadoresBD").html(
        '<tr><td colspan="4">Error al cargar los ganadores.</td></tr>',
      );
    },
  });
}

$(document).ready(function () {
  cargarGanadoresBD();
});

/*$("#formRegistrarGanador").submit(function (e) {

    e.preventDefault();

    $.ajax({
        url: "registrar_ganador.php",
        type: "POST",
        dataType: "json",

        data: {
            id_detalle: $("#id_detalle").val(),
            id_premio: $("#id_premio").val(),
            fecha_sorteo: $("#fecha_sorteo").val()
        },

        success: function (respuesta) {

            $("#mensajeRegistro").text(respuesta.mensaje);

            if (respuesta.success) {
                $("#formRegistrarGanador")[0].reset();
            }

        },

        error: function () {
            $("#mensajeRegistro").text(
                "Error al comunicarse con el servidor."
            );
        }

    });

});*/
