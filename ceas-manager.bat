@echo off
setlocal EnableDelayedExpansion
title CEAS TABASCO - Gestor
color 0b

:: Verifica que el script se este ejecutando en la misma carpeta del proyecto
cd /d "%~dp0"

:: Llama al script de PowerShell bypassando las politicas de ejecucion
powershell -NoProfile -ExecutionPolicy Bypass -WindowStyle Normal -File "ceas-manager.ps1"

exit /b %errorlevel%
