@echo off
title Smart Diet AI Server
echo Starting Smart Diet AI...
echo using PHP at C:\xampp\php\php.exe

rem Start PHP Server in a new minimized window
start /min "" "C:\xampp\php\php.exe" -S localhost:8000 -t public

rem Wait for server to start
timeout /t 2 >nul

rem Open Browser
start http://localhost:8000

echo.
echo Application is running!
echo Do not close this window, or the server will stop.
echo.
pause
taskkill /IM php.exe /F
