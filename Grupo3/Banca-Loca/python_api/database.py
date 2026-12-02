
import os
from pathlib import Path

import mysql.connector
from dotenv import load_dotenv

# Cargar el archivo .env ubicado en la raíz del proyecto
BASE_DIR = Path(__file__).resolve().parent.parent
ENV_PATH = BASE_DIR / ".env"

load_dotenv(ENV_PATH, override=True)

def get_connection():

    required_vars = [
        "DB_HOST",
        "DB_USER",
        "DB_PASSWORD",
        "DB_NAME",
        "DB_PORT"
    ]

    for variable in required_vars:
        if not os.getenv(variable):
            raise RuntimeError(
                f"La variable {variable} no está configurada en .env"
            )

    conexion = mysql.connector.connect(
        host=os.getenv("DB_HOST"),
        user=os.getenv("DB_USER"),
        password=os.getenv("DB_PASSWORD"),
        database=os.getenv("DB_NAME"),
        port=int(os.getenv("DB_PORT"))
    )

    return conexion
