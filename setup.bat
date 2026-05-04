@echo off
cd /d "%~dp0"
echo Running database setup...
php setup.php
pause
