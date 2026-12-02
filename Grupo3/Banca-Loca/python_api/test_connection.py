
from database import get_connection

try:
    conexion = get_connection()

    if conexion.is_connected():
        print("CONEXIÓN EXITOSA CON MYSQL")
        print("Base de datos:", conexion.database)

    conexion.close()

except Exception as error:
    print("ERROR DE CONEXIÓN:")
    print(error)
