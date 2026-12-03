
Option Explicit

' ============================================================
' CONSORCIO DE BANCAS
' ANALIZADOR DE SEGURIDAD Y AUDITORIA CON ADO
' ============================================================

' Constantes de ADO
Const adVarWChar = 202
Const adUseClient = 3

' Objetos principales
Dim fso, archivo, flujo, registros
Dim rutaScript, carpetaSeguridad, rutaAuditoria, rutaInforme
Dim contenido, lineas, linea
Dim i

' Contadores
Dim totalRegistros
Dim totalAccesos
Dim sesionesExitosas
Dim sesionesFallidas
Dim usuariosAdmin
Dim usuariosAgente

' Variables para leer cada registro
Dim fecha, evento, estado, metodo
Dim pagina, ruta, usuarioId, usuario
Dim usuarioIntentado, rol, codigoHttp

' ============================================================
' 1. PREPARAR LAS RUTAS
' ============================================================

Set fso = CreateObject("Scripting.FileSystemObject")

' Obtener la carpeta donde esta guardado este archivo.
rutaScript = fso.GetParentFolderName(WScript.ScriptFullName)

carpetaSeguridad = rutaScript

rutaAuditoria = carpetaSeguridad & "\datos\auditoria.jsonl"
rutaInforme = carpetaSeguridad & "\informe_seguridad.txt"

' Comprobar que existe el archivo de auditoria.
If Not fso.FileExists(rutaAuditoria) Then

    WScript.Echo "ERROR: No se encontro auditoria.jsonl"
    WScript.Echo rutaAuditoria

    WScript.Quit 1

End If

' ============================================================
' 2. LEER EL ARCHIVO JSONL CON ADODB.STREAM
' ============================================================

Set flujo = CreateObject("ADODB.Stream")

flujo.Type = 2
flujo.Charset = "utf-8"
flujo.Open

flujo.LoadFromFile rutaAuditoria

contenido = flujo.ReadText

flujo.Close
Set flujo = Nothing

' Separar los registros por lineas.
lineas = Split(contenido, vbLf)

' ============================================================
' 3. CREAR UN RECORDSET DE ADO
' ============================================================

Set registros = CreateObject("ADODB.Recordset")

registros.CursorLocation = adUseClient

' Definir las columnas.
registros.Fields.Append "fecha", adVarWChar, 50
registros.Fields.Append "evento", adVarWChar, 60
registros.Fields.Append "estado", adVarWChar, 40
registros.Fields.Append "metodo", adVarWChar, 15
registros.Fields.Append "pagina", adVarWChar, 150
registros.Fields.Append "ruta", adVarWChar, 500
registros.Fields.Append "usuario_id", adVarWChar, 30
registros.Fields.Append "usuario", adVarWChar, 100
registros.Fields.Append "usuario_intentado", adVarWChar, 100
registros.Fields.Append "rol", adVarWChar, 30
registros.Fields.Append "codigo_http", adVarWChar, 15

' Abrir el conjunto de registros en memoria.
registros.Open

' ============================================================
' 4. CARGAR LOS DATOS DEL ARCHIVO JSONL
' ============================================================

totalRegistros = 0
totalAccesos = 0
sesionesExitosas = 0
sesionesFallidas = 0
usuariosAdmin = 0
usuariosAgente = 0

For i = 0 To UBound(lineas)

    linea = Trim(lineas(i))

    If linea <> "" Then

        ' Obtener los campos del JSON.
        fecha = ObtenerCampo(linea, "fecha")
        evento = ObtenerCampo(linea, "evento")
        estado = ObtenerCampo(linea, "estado")
        metodo = ObtenerCampo(linea, "metodo")
        pagina = ObtenerCampo(linea, "pagina")
        ruta = ObtenerCampo(linea, "ruta")
        usuarioId = ObtenerCampo(linea, "usuario_id")
        usuario = ObtenerCampo(linea, "usuario")
        usuarioIntentado = ObtenerCampo(linea, "usuario_intentado")
        rol = ObtenerCampo(linea, "rol")
        codigoHttp = ObtenerCampo(linea, "codigo_http")

        ' Agregar el registro al Recordset.
        registros.AddNew

        registros("fecha") = fecha
        registros("evento") = evento
        registros("estado") = estado
        registros("metodo") = metodo
        registros("pagina") = pagina
        registros("ruta") = ruta
        registros("usuario_id") = usuarioId
        registros("usuario") = usuario
        registros("usuario_intentado") = usuarioIntentado
        registros("rol") = rol
        registros("codigo_http") = codigoHttp

        registros.Update

        totalRegistros = totalRegistros + 1

        ' Clasificar los eventos.
        If UCase(evento) = "ACCESO_PAGINA" Then
            totalAccesos = totalAccesos + 1
        End If

        If UCase(evento) = "INICIO_SESION" Then

            If UCase(estado) = "EXITOSO" Then

                sesionesExitosas = sesionesExitosas + 1

            ElseIf UCase(estado) = "FALLIDO" _
                Or UCase(estado) = "FALLIDA" _
                Or UCase(estado) = "RECHAZADO" _
                Or UCase(estado) = "ERROR" Then

                sesionesFallidas = sesionesFallidas + 1

            End If

        End If

        ' Contabilizar los roles de los registros autenticados.
        If UCase(rol) = "ADMIN" Then
            usuariosAdmin = usuariosAdmin + 1
        ElseIf UCase(rol) = "AGENTE" Then
            usuariosAgente = usuariosAgente + 1
        End If

    End If

Next

' ============================================================
' 5. GENERAR EL INFORME DE SEGURIDAD
' ============================================================

Set archivo = fso.CreateTextFile(rutaInforme, True, True)

archivo.WriteLine "=================================================="
archivo.WriteLine "       CONSORCIO DE BANCAS"
archivo.WriteLine "       INFORME DE SEGURIDAD Y AUDITORIA"
archivo.WriteLine "=================================================="

archivo.WriteLine ""
archivo.WriteLine "Fecha de generacion: " & Now
archivo.WriteLine ""

archivo.WriteLine "RESUMEN GENERAL"
archivo.WriteLine "--------------------------------------------------"

archivo.WriteLine "Registros analizados: " & totalRegistros
archivo.WriteLine "Accesos a paginas: " & totalAccesos
archivo.WriteLine "Inicios de sesion exitosos: " & sesionesExitosas
archivo.WriteLine "Inicios de sesion fallidos: " & sesionesFallidas

archivo.WriteLine ""
archivo.WriteLine "ACTIVIDAD POR ROL"
archivo.WriteLine "--------------------------------------------------"

archivo.WriteLine "Registros con rol administrador: " & usuariosAdmin
archivo.WriteLine "Registros con rol agente: " & usuariosAgente

archivo.WriteLine ""
archivo.WriteLine "REVISION DE SEGURIDAD"
archivo.WriteLine "--------------------------------------------------"

If sesionesFallidas = 0 Then

    archivo.WriteLine "No se encontraron inicios de sesion fallidos."

Else

    archivo.WriteLine "Se encontraron " & sesionesFallidas & _
        " intentos de inicio de sesion fallidos."

End If

If sesionesFallidas >= 5 Then

    archivo.WriteLine "ADVERTENCIA: Se recomienda revisar los intentos fallidos."

Else

    archivo.WriteLine "No se alcanzo el umbral de 5 intentos fallidos."

End If

archivo.WriteLine ""
archivo.WriteLine "DETALLE DE LOS EVENTOS"
archivo.WriteLine "--------------------------------------------------"

If registros.RecordCount > 0 Then

    registros.MoveFirst

    Do Until registros.EOF

        archivo.WriteLine "Fecha: " & registros("fecha")
        archivo.WriteLine "Evento: " & registros("evento")
        archivo.WriteLine "Estado: " & registros("estado")
        archivo.WriteLine "Pagina: " & registros("pagina")
        archivo.WriteLine "Usuario: " & registros("usuario")
        archivo.WriteLine "Usuario intentado: " & registros("usuario_intentado")
        archivo.WriteLine "Rol: " & registros("rol")
        archivo.WriteLine "Codigo HTTP: " & registros("codigo_http")
        archivo.WriteLine "------------------------------------------"

        registros.MoveNext

    Loop

End If

archivo.WriteLine ""
archivo.WriteLine "FIN DEL INFORME"

archivo.Close

' ============================================================
' 6. MOSTRAR RESULTADO EN CONSOLA
' ============================================================

WScript.Echo "=========================================="
WScript.Echo " ANALIZADOR DE SEGURIDAD - ADO"
WScript.Echo "=========================================="

WScript.Echo "Registros analizados: " & totalRegistros
WScript.Echo "Accesos a paginas: " & totalAccesos
WScript.Echo "Sesiones exitosas: " & sesionesExitosas
WScript.Echo "Sesiones fallidas: " & sesionesFallidas

WScript.Echo " "
WScript.Echo "Informe generado correctamente:"
WScript.Echo rutaInforme

WScript.Echo "=========================================="

' Liberar objetos.
registros.Close

Set registros = Nothing
Set archivo = Nothing
Set fso = Nothing

' ============================================================
' FUNCION PARA EXTRAER CAMPOS DEL JSON
' ============================================================

Function ObtenerCampo(texto, nombre)

    Dim expresion, coincidencias
    Dim valor

    Set expresion = CreateObject("VBScript.RegExp")

    expresion.Global = False
    expresion.IgnoreCase = True

    expresion.Pattern = """" & nombre & """" & _
        "\s*:\s*(""([^""]*)""|([^,}]+))"

    Set coincidencias = expresion.Execute(texto)

    valor = ""

    If coincidencias.Count > 0 Then

        If coincidencias(0).SubMatches(1) <> "" Then

            valor = coincidencias(0).SubMatches(1)

        Else

            valor = Trim(coincidencias(0).SubMatches(2))

            If LCase(valor) = "null" Then
                valor = ""
            End If

        End If

    End If

    ObtenerCampo = valor

    Set coincidencias = Nothing
    Set expresion = Nothing

End Function
