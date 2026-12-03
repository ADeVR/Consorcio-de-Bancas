
@echo off
title Consorcio de Bancas - Analizador ADO

color 0A

echo ==========================================
echo       CONSORCIO DE BANCAS
echo       ANALIZADOR DE SEGURIDAD ADO
echo ==========================================
echo.

:: Obtener la carpeta donde esta este BAT.
cd /d "%~dp0"

:: Comprobar que existe el analizador.
if not exist "demostracion_ado.vbs" (
    echo ERROR: No se encontro demostracion_ado.vbs
    echo.
    pause
    exit /b 1
)

:: Ejecutar el analizador con Windows Script Host.
echo Ejecutando analisis de auditoria...
echo.

cscript //nologo "demostracion_ado.vbs"

echo.
echo ==========================================
echo       PROCESO FINALIZADO
echo ==========================================
echo.
echo El informe esta en:
echo %~dp0informe_seguridad.txt
echo.

:: Abrir automaticamente el informe.
if exist "informe_seguridad.txt" (
    start "" notepad.exe "informe_seguridad.txt"
)

pause
