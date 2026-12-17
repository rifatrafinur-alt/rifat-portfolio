@echo off
cd /d "%~dp0"
where php >nul 2>nul
if errorlevel 1 (
  echo PHP not found. Install XAMPP and copy this folder into C:\xampp\htdocs, see README.
  pause
  exit /b
)
start "" http://localhost:8000
php -S localhost:8000
