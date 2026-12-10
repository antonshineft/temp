#!/bin/bash
# Запуск макетов на Mac: двойной щелчок. Откроется браузер; чтобы остановить, закройте это окно.
cd "$(dirname "$0")"
PORT=8765
( sleep 1; open "http://localhost:$PORT/" ) &
if command -v python3 >/dev/null 2>&1; then exec python3 -m http.server $PORT
elif command -v npx >/dev/null 2>&1; then exec npx --yes serve -l $PORT .
else echo "Нужен Python 3 (python.org) или Node.js (nodejs.org)."; read -r; fi
