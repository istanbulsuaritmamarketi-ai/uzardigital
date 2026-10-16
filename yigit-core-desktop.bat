@echo off
title Yigit Core Kokpit
cd /d C:\yigit-core
powershell.exe -ExecutionPolicy Bypass -NoProfile -File "C:\yigit-core\launch-core.ps1"
exit /b 0
