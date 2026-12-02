
from fastapi import FastAPI, HTTPException
from database import get_connection
from datetime import date

app = FastAPI(
    title="Banca Loca API",
    description="API para la integración de tecnologías en Banca Loca",
    version="1.0.0"
)


@app.get("/")
def inicio():
    return {
        "mensaje": "Bienvenido a la API de Banca Loca",
        "estado": "Funcionando correctamente",
        "tecnologia": "Python y FastAPI"
    }


@app.get("/api/estado")
def estado():
    return {
        "sistema": "Banca Loca",
        "api": "Activa",
        "version": "1.0.0"
    }


@app.get("/api/db-status")
def estado_base_datos():
    conexion = None

    try:
        conexion = get_connection()

        return {
            "sistema": "Banca Loca",
            "base_de_datos": "Conectada",
            "estado": "Correcto"
        }

    except Exception:
        return {
            "sistema": "Banca Loca",
            "base_de_datos": "Desconectada",
            "estado": "Error de conexión"
        }

    finally:
        if conexion is not None and conexion.is_connected():
            conexion.close()


# CONSULTAR LOTERIAS
@app.get("/api/loterias")
def consultar_loterias():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()

        cursor = conexion.cursor(dictionary=True)

        cursor.execute(
            "SELECT * FROM loterias ORDER BY nombre"
        )

        loterias = cursor.fetchall()

        return {
            "total": len(loterias),
            "loterias": loterias
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar las loterías"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

@app.get("/api/sorteos")
def consultar_sorteos():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                s.*,
                l.nombre AS nombre_loteria
            FROM sorteos s
            LEFT JOIN loterias l
                ON s.loteria_id = l.id
            ORDER BY s.nombre
        """)

        sorteos = cursor.fetchall()

        return {
            "total": len(sorteos),
            "sorteos": sorteos
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los sorteos"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

@app.get("/api/juegos")
def consultar_juegos():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                j.*,
                s.nombre AS nombre_sorteo,
                l.nombre AS nombre_loteria
            FROM juegos j
            LEFT JOIN sorteos s
                ON j.sorteo_id = s.id
            LEFT JOIN loterias l
                ON s.loteria_id = l.id
            ORDER BY j.sorteo_id
        """)

        juegos = cursor.fetchall()

        return {
            "total": len(juegos),
            "juegos": juegos
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los juegos"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

@app.get("/api/tickets")
def consultar_tickets():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                t.*,
                u.usuario AS nombre_usuario
            FROM ticket t
            LEFT JOIN usuarios u
                ON t.id_usuario = u.id
            ORDER BY t.fecha_hora DESC
        """)

        tickets = cursor.fetchall()

        return {
            "total": len(tickets),
            "tickets": tickets
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los tickets"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

@app.get("/api/jugadas")
def consultar_jugadas():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                jd.*,
                t.codigo_ticket,
                l.nombre AS nombre_loteria,
                s.nombre AS nombre_sorteo
            FROM jugada_detalle jd
            LEFT JOIN ticket t
                ON jd.id_ticket = t.id_ticket
            LEFT JOIN loterias l
                ON jd.id_loteria = l.id
            LEFT JOIN sorteos s
                ON jd.id_sorteo = s.id
            ORDER BY jd.id_detalle DESC
        """)

        jugadas = cursor.fetchall()

        return {
            "total": len(jugadas),
            "jugadas": jugadas
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar las jugadas"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

@app.get("/api/premios")
def consultar_premios():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                p.*,
                j.modalidad,
                s.nombre AS nombre_sorteo,
                l.nombre AS nombre_loteria
            FROM premios_juego p
            LEFT JOIN juegos j
                ON p.juego_id = j.id
            LEFT JOIN sorteos s
                ON j.sorteo_id = s.id
            LEFT JOIN loterias l
                ON s.loteria_id = l.id
            ORDER BY p.juego_id
        """)

        premios = cursor.fetchall()

        return {
            "total": len(premios),
            "premios": premios
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los premios"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

@app.get("/api/pagos")
def consultar_pagos():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT *
            FROM pagos
            ORDER BY numero_boleto DESC
        """)

        pagos = cursor.fetchall()

        return {
            "total": len(pagos),
            "pagos": pagos
        }

    except Exception:
        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los pagos"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

# CONSULTAR USUARIOS
@app.get("/api/usuarios")
def consultar_usuarios():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                id,
                usuario,
                rol,
                activo,
                fecha_creacion
            FROM usuarios
            ORDER BY id DESC
        """)

        usuarios = cursor.fetchall()

        return {
            "total": len(usuarios),
            "usuarios": usuarios
        }

    except Exception as e:
        print("ERROR AL CONSULTAR USUARIOS:", e)

        raise HTTPException(
            status_code=500,
            detail=f"Error al consultar usuarios: {str(e)}"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

# CONSULTAR PERMISOS DE USUARIOS
@app.get("/api/permisos")
def consultar_permisos():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                up.id,
                up.usuario_id,
                u.usuario AS nombre_usuario,
                u.rol,
                up.modulo,
                up.fecha_asignacion
            FROM usuario_permisos up
            INNER JOIN usuarios u
                ON up.usuario_id = u.id
            ORDER BY up.id DESC
        """)

        permisos = cursor.fetchall()

        return {
            "total": len(permisos),
            "permisos": permisos
        }

    except Exception as e:
        print("ERROR AL CONSULTAR PERMISOS:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los permisos"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

# CONSULTAR NUMEROS GANADORES
@app.get("/api/numeros-ganadores")
def consultar_numeros_ganadores():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                id,
                id_detalle,
                id_premio,
                fecha_sorteo
            FROM numero_ganador
            ORDER BY fecha_sorteo DESC, id DESC
        """)

        numeros_ganadores = cursor.fetchall()

        return {
            "total": len(numeros_ganadores),
            "numeros_ganadores": numeros_ganadores
        }

    except Exception as e:
        print("ERROR AL CONSULTAR NUMEROS GANADORES:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los números ganadores"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

# CONSULTAR NUMEROS BLOQUEADOS
@app.get("/api/numeros-bloqueados")
def consultar_numeros_bloqueados():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                nb.id_bloqueo,
                nb.id_loteria,
                l.nombre AS nombre_loteria,
                nb.id_tipo,
                nb.numeros,
                nb.fecha
            FROM numero_bloqueado nb
            LEFT JOIN loterias l
                ON nb.id_loteria = l.id
            ORDER BY nb.fecha DESC, nb.id_bloqueo DESC
        """)

        numeros_bloqueados = cursor.fetchall()

        return {
            "total": len(numeros_bloqueados),
            "numeros_bloqueados": numeros_bloqueados
        }

    except Exception as e:
        print("ERROR AL CONSULTAR NUMEROS BLOQUEADOS:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los números bloqueados"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

# CONSULTAR SOLICITUDES DE ANULACION
@app.get("/api/solicitudes-anulacion")
def consultar_solicitudes_anulacion():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                sa.id_solicitud,
                sa.id_ticket,
                t.codigo_ticket,
                sa.id_usuario_solicita,
                us.usuario AS usuario_solicita,
                sa.motivo,
                sa.fecha_hora,
                sa.id_usuario_revisa,
                ur.usuario AS usuario_revisa,
                sa.estado
            FROM solicitud_anulacion sa
            LEFT JOIN ticket t
                ON sa.id_ticket = t.id_ticket
            LEFT JOIN usuarios us
                ON sa.id_usuario_solicita = us.id
            LEFT JOIN usuarios ur
                ON sa.id_usuario_revisa = ur.id
            ORDER BY sa.fecha_hora DESC
        """)

        solicitudes = cursor.fetchall()

        return {
            "total": len(solicitudes),
            "solicitudes": solicitudes
        }

    except Exception as e:
        print("ERROR AL CONSULTAR SOLICITUDES:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar las solicitudes de anulación"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

            # CONSULTAR DIAS DE SORTEOS
@app.get("/api/sorteo-dias")
def consultar_sorteo_dias():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                sd.id,
                sd.sorteo_id,
                s.nombre AS nombre_sorteo,
                sd.dia
            FROM sorteo_dias sd
            LEFT JOIN sorteos s
                ON sd.sorteo_id = s.id
            ORDER BY sd.sorteo_id, sd.id
        """)

        dias = cursor.fetchall()

        return {
            "total": len(dias),
            "sorteo_dias": dias
        }

    except Exception as e:
        print("ERROR AL CONSULTAR DIAS DE SORTEOS:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar los días de sorteos"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

            # CONSULTAR VISTA DE PAGOS
@app.get("/api/vista-pagos")
def consultar_vista_pagos():

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        cursor.execute("""
            SELECT
                id,
                numero_boleto,
                premio,
                tipo_pago,
                cuenta_destino,
                estado,
                fecha_pago,
                hora_pago,
                cajero
            FROM vista_pagos
            ORDER BY id DESC
        """)

        pagos = cursor.fetchall()

        for pago in pagos:
            if pago["fecha_pago"] is not None:
                pago["fecha_pago"] = pago["fecha_pago"].isoformat()

            if pago["hora_pago"] is not None:
             pago["hora_pago"] = str(pago["hora_pago"])

        return {
            "total": len(pagos),
            "pagos": pagos
        }

    except Exception as e:
        print("ERROR AL CONSULTAR VISTA DE PAGOS:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar la vista de pagos"
        )

    finally:
        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()

# ==========================================================
# CONSULTAR REPORTE DE VENTAS
# Basado en la consulta original de VentasModel.php
# ==========================================================

@app.get("/api/ventas")
def consultar_ventas(
    desde: str = None,
    hasta: str = None,
    usuario: int = 0,
    loteria: int = 0,
    sorteo: int = 0
):

    conexion = None
    cursor = None

    try:
        conexion = get_connection()
        cursor = conexion.cursor(dictionary=True)

        # FECHAS POR DEFECTO
        hoy = date.today()

        if desde is None:
            desde = hoy.replace(day=1).isoformat()

        if hasta is None:
            hasta = hoy.isoformat()

        # ==================================================
        # 1. FILTROS DEL RESUMEN
        # ==================================================

        condiciones_resumen = [
            "t.fecha_hora >= %s",
            "t.fecha_hora < DATE_ADD(%s, INTERVAL 1 DAY)"
        ]

        parametros_resumen = [
            desde + " 00:00:00",
            hasta + " 00:00:00"
        ]

        if usuario > 0:
            condiciones_resumen.append(
                "t.id_usuario = %s"
            )
            parametros_resumen.append(usuario)

        if loteria > 0 or sorteo > 0:

            filtros_jugada = []

            if loteria > 0:
                filtros_jugada.append(
                    "jd_filtro.id_loteria = %s"
                )
                parametros_resumen.append(loteria)

            if sorteo > 0:
                filtros_jugada.append(
                    "jd_filtro.id_sorteo = %s"
                )
                parametros_resumen.append(sorteo)

            condiciones_resumen.append("""
                EXISTS (
                    SELECT 1
                    FROM jugada_detalle jd_filtro
                    WHERE jd_filtro.id_ticket = t.id_ticket
                    AND """ + " AND ".join(filtros_jugada) + """
                )
            """)

        where_resumen = " AND ".join(condiciones_resumen)

        # ==================================================
        # 2. RESUMEN GENERAL
        # ==================================================

        sql_resumen = f"""
            SELECT

                COUNT(*) AS total_tickets,

                COALESCE(SUM(
                    CASE
                        WHEN t.estado = 'activo' THEN 1
                        ELSE 0
                    END
                ), 0) AS tickets_activos,

                COALESCE(SUM(
                    CASE
                        WHEN t.estado = 'anulado' THEN 1
                        ELSE 0
                    END
                ), 0) AS tickets_anulados,

                COALESCE(SUM(
                    CASE
                        WHEN t.estado = 'activo' THEN t.total
                        ELSE 0
                    END
                ), 0) AS ventas_validas,

                COALESCE(SUM(
                    CASE
                        WHEN t.estado = 'anulado' THEN t.total
                        ELSE 0
                    END
                ), 0) AS ventas_anuladas

            FROM ticket t

            WHERE {where_resumen}
        """

        cursor.execute(
            sql_resumen,
            tuple(parametros_resumen)
        )

        resumen = cursor.fetchone() or {}

        # ==================================================
        # 3. FILTROS DEL DETALLE
        # ==================================================

        condiciones_detalle = [
            "t.fecha_hora >= %s",
            "t.fecha_hora < DATE_ADD(%s, INTERVAL 1 DAY)"
        ]

        parametros_detalle = [
            desde + " 00:00:00",
            hasta + " 00:00:00"
        ]

        if usuario > 0:
            condiciones_detalle.append(
                "t.id_usuario = %s"
            )
            parametros_detalle.append(usuario)

        if loteria > 0:
            condiciones_detalle.append(
                "jd.id_loteria = %s"
            )
            parametros_detalle.append(loteria)

        if sorteo > 0:
            condiciones_detalle.append(
                "jd.id_sorteo = %s"
            )
            parametros_detalle.append(sorteo)

        where_detalle = " AND ".join(condiciones_detalle)

        # ==================================================
        # 4. DETALLE DE VENTAS
        # ==================================================

        sql_ventas = f"""
            SELECT

                t.id_ticket,
                t.codigo_ticket,
                t.fecha_hora,

                u.usuario,

                l.nombre AS loteria,

                s.nombre AS sorteo,

                j.modalidad,

                jd.numeros,
                jd.monto,

                t.total AS total_ticket,

                t.estado AS estado_ticket,

                jd.estado AS estado_jugada

            FROM ticket t

            INNER JOIN usuarios u
                ON t.id_usuario = u.id

            INNER JOIN jugada_detalle jd
                ON t.id_ticket = jd.id_ticket

            INNER JOIN loterias l
                ON jd.id_loteria = l.id

            INNER JOIN sorteos s
                ON jd.id_sorteo = s.id

            INNER JOIN juegos j
                ON jd.id_tipo = j.id
                AND j.sorteo_id = jd.id_sorteo

            WHERE {where_detalle}

            ORDER BY
                t.fecha_hora DESC,
                t.id_ticket DESC,
                jd.id_detalle DESC
        """

        cursor.execute(
            sql_ventas,
            tuple(parametros_detalle)
        )

        ventas = cursor.fetchall()

        # ==================================================
        # 5. LISTAS PARA LOS FILTROS
        # ==================================================

        cursor.execute("""
            SELECT id, usuario
            FROM usuarios
            ORDER BY usuario ASC
        """)

        usuarios = cursor.fetchall()

        cursor.execute("""
            SELECT id, nombre
            FROM loterias
            ORDER BY nombre ASC
        """)

        loterias = cursor.fetchall()

        cursor.execute("""
            SELECT id, nombre
            FROM sorteos
            ORDER BY nombre ASC
        """)

        sorteos = cursor.fetchall()

        # ==================================================
        # 6. RESPUESTA JSON
        # ==================================================

        return {
            "filtros": {
                "desde": desde,
                "hasta": hasta,
                "usuario": usuario,
                "loteria": loteria,
                "sorteo": sorteo
            },

            "resumen": resumen,

            "total": len(ventas),

            "ventas": ventas,

            "usuarios": usuarios,

            "loterias": loterias,

            "sorteos": sorteos
        }

    except Exception as e:

        print("ERROR AL CONSULTAR VENTAS:", e)

        raise HTTPException(
            status_code=500,
            detail="No fue posible consultar el reporte de ventas"
        )

    finally:

        if cursor is not None:
            cursor.close()

        if conexion is not None:
            conexion.close()
