#!/bin/sh
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

docker compose up --build -d

echo
echo "Running setup inside the app container..."
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan migrate

echo
echo "Work Tracker is ready!"
echo "  App:   http://localhost:8080"
echo "  Vite:  http://localhost:5173"
echo
echo "Logs: docker compose logs -f app  (Ctrl+C to stop tailing)"
echo "Stop: docker compose down"