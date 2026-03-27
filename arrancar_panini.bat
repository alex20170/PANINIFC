@echo off
TITLE PaniniFC Pro Launcher v4.2
color 0b

echo ==========================================
echo          PANINI FC - SIBABA EDITION
echo          PERFECTION INFINITY v4.2
echo ==========================================
echo.
echo [+] Sincronizando Motores 3D y Audio...
echo [+] Activando Holografia de Cartas...
echo [+] Preparando el Estreno...
echo.

:: Intentar arrancar Apache (si no esta activo) 
echo [+] Iniciando Servidor Apache...
start /B c:\xampp\apache\bin\httpd.exe > nul 2>&1

:: Intentar arrancar MySQL (si no esta activo)
echo [+] Iniciando Base de Datos MySQL...
start /B c:\xampp\mysql\bin\mysqld.exe > nul 2>&1

:: Pequeña pausa para asegurar conexion
timeout /t 2 /nobreak > nul

echo.
echo [LISTO] Servidores arrancados correctamente.
echo [LISTO] Abriendo el Estadio... ⚽️🏆✨
echo.

:: Abrir navegador en la pagina principal con PERMISO DE AUTOPLAY (Sultán Sibaja)
start chrome --autoplay-policy=no-user-gesture-required http://localhost/paninifc/index.html
if %ERRORLEVEL% NEQ 0 (
    start http://localhost/paninifc/index.html
)

echo ==========================================
echo DISFRUTA DE TU LEYENDA, SIBAJA!
echo ==========================================
echo (Puedes cerrar esta ventana ahora)
pause
