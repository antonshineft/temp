#!/bin/bash
# Запуск макетов в Linux: ./start-linux.sh, затем откройте http://localhost:8765/
cd "$(dirname "$0")"
PORT=8765
( sleep 1; xdg-open "http://localhost:$PORT/" >/dev/null 2>&1 ) &
if command -v python3 >/dev/null 2>&1; then exec python3 -m http.server $PORT
elif command -v npx >/dev/null 2>&1; then exec npx --yes serve -l $PORT .
else echo "Нужен Python 3 или Node.js."; fi
