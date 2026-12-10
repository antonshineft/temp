@echo off
rem Запуск макетов в Windows: двойной щелчок. Чтобы остановить, закройте это окно.
cd /d "%~dp0"
set PORT=8765
start "" "http://localhost:%PORT%/"
where py >nul 2>nul && (py -3 -m http.server %PORT% & goto :eof)
where python >nul 2>nul && (python -m http.server %PORT% & goto :eof)
where npx >nul 2>nul && (npx --yes serve -l %PORT% . & goto :eof)
echo Need Python 3 (python.org) or Node.js (nodejs.org).
pause
