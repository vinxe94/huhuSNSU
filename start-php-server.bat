@echo off
echo ========================================
echo Starting PHP Built-in Server
echo ========================================
echo.
echo This will start a PHP server on http://localhost:8080
echo Make sure MySQL is also running (via XAMPP/WAMP)
echo.
echo Press Ctrl+C to stop the server
echo ========================================
echo.

cd /d "%~dp0"
php -S localhost:8080 -t .

