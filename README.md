# Work Tracker

A modern, Laravel-based **single-user personal work tracker** to help you monitor daily work, track progress, and analyze productivity.

> **No authentication required** — open and use immediately.

---

## Features

- **Daily Work Targets** - Set your target work hours for each day
- **Start/Pause Timer** - Track time with the ability to pause for breaks
- **Real-time Progress** - Live countdown and progress bar updates
- **Detailed Time Logs** - View all your work sessions with break durations
- **Statistics & Analytics** - Track your performance over 30 days
- **Flexible Targets** - Update daily goals even after starting
- **Persistent Data** - All data survives computer shutdowns
- **Timezone Support** - Accurate time tracking in your local timezone

---

## Tech Stack

- **Backend:** Laravel 12.x
- **Frontend:** Blade Templates, Tailwind CSS, Vite
- **Database:** MySQL 8.4
- **Architecture:** Component-based Blade structure
- **Containerization:** Docker, Docker Compose

---

## Installation (Docker) — Recommended

### Prerequisites

- Docker Desktop / Docker Engine + Docker Compose

### Quick Start

```bash
# 1. Clone the repository
git clone https://github.com/PedroJrSolatorio/work-tracker.git
cd work-tracker

# 2. Build and start all services (first time)
docker compose up --build -d

# Start services without rebuilding (subsequent runs)
docker compose up -d

# 3. Run database migrations
docker compose exec app php artisan migrate

# 4. Open in browser
# App:      http://localhost:8080
# Vite HMR: http://localhost:5173
```

### Docker Service Ports

| Service | Internal Port | External Port | Description                          |
| ------- | ------------- | ------------- | ------------------------------------ |
| `nginx` | 80            | 8080          | Web server / entry point             |
| `app`   | 9000          | —             | PHP-FPM (internal only, not exposed) |
| `node`  | 5173          | 5173          | Vite dev server (HMR)                |
| `db`    | 3306          | 3306          | MySQL database                       |

### Useful Docker Commands

```bash
# View logs
docker compose logs -f app        # Laravel application logs
docker compose logs -f node       # Vite/frontend build logs
docker compose logs -f db         # MySQL logs

# Run Artisan commands
docker compose exec app php artisan migrate:fresh
docker compose exec app php artisan queue:listen --tries=1
docker compose exec app php artisan test

# Frontend asset build (production)
docker compose exec node pnpm run build

# Access container shells
docker compose exec app bash      # Laravel container
docker compose exec db mysql -u root -p  # MySQL shell

# Stop services
docker compose down               # Stop containers
docker compose down -v            # Stop + remove volumes (full reset)

# Rebuild after dependency changes
docker compose up --build -d
```

---

## Installation (Local Development)

> Use this method if you prefer running PHP, MySQL, and Node directly on your machine without Docker.

1. Clone the repository:

    ```bash
    git clone https://github.com/PedroJrSolatorio/work-tracker.git
    cd work-tracker
    ```

2. Install PHP dependencies:

    ```bash
    composer install
    ```

3. Install front-end dependencies:

    ```bash
    pnpm install
    pnpm run dev
    ```

4. Copy `.env.example` to `.env` and configure your environment:

    ```bash
    cp .env.example .env
    ```

    Update the database credentials:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=work_tracker
    DB_USERNAME=root
    DB_PASSWORD=your_password
    ```

5. Generate the application key:

    ```bash
    php artisan key:generate
    ```

6. Run migrations:

    ```bash
    php artisan migrate
    ```

7. Start the development server:

    ```bash
    php artisan serve
    ```

8. Open your browser at `http://127.0.0.1:8000`.

> **No authentication required** — open and use immediately.

---

## Environment Variables

Key variables (set in `docker-compose.yml` for Docker, `.env` for local):

| Variable           | Docker Default          | Description                            |
| ------------------ | ----------------------- | -------------------------------------- |
| `APP_ENV`          | `local`                 | Application environment                |
| `APP_DEBUG`        | `true`                  | Enable debug mode                      |
| `APP_URL`          | `http://localhost:8080` | Application URL                        |
| `DB_HOST`          | `db`                    | Database host (service name in Docker) |
| `DB_DATABASE`      | `work_tracker`          | Database name                          |
| `DB_USERNAME`      | `root`                  | Database user                          |
| `DB_PASSWORD`      | `worktracker`           | Database password                      |
| `SESSION_DRIVER`   | `database`              | Session storage                        |
| `QUEUE_CONNECTION` | `database`              | Queue driver                           |

---

## Project Structure

```
work-tracker/
├── app/                    # Laravel application code
├── bootstrap/              # Framework bootstrap files
├── config/                 # Configuration files
├── database/               # Migrations, factories, seeders
├── docker/                 # Docker entrypoint & configs
├── public/                 # Public assets & entry point
├── resources/              # Views, CSS, JS (Vite)
├── routes/                 # Route definitions
├── storage/                # Logs, cache, sessions
├── tests/                  # Pest tests
├── Dockerfile              # Multi-stage Docker build
├── docker-compose.yml      # Service orchestration
├── composer.json           # PHP dependencies
├── package.json            # Node dependencies
└── vite.config.js          # Vite configuration
```
