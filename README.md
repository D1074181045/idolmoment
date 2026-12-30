<p align="center">
  <a href="https://idolmoment.sakural.me/" target="_blank">
    <img src="https://ik.imagekit.io/7bjbvrubevy/logo.svg" width="400" alt="Idol Moment logo">
  </a>
</p>

<p align="center">
  <a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Idol Moment

Laravel 8 + Vue 2 project.

## Runtime Versions

The current Docker setup in this repository uses:

```bash
PHP      8.3
Composer 2.x
Node.js  8.17.0
MySQL    8.0
```

## Quick Start (Docker Compose)

This is the recommended way to run the project locally.

### 1) Prepare

```bash
git clone https://github.com/D1074181045/idolmoment.git
cd idolmoment
cp .env.example .env
```

`docker-compose.yml` already injects the DB settings for the `app` service, so `.env` is mainly for app-level config and optional integrations.

### 2) Build and start services

```bash
docker compose up -d --build
```

### 3) Run database migration/seed

```bash
docker compose exec app php artisan migrate --seed
```

### 4) Open the app


```text
http://localhost:10800
```

## Docker Compose Notes

- `entrypoint.sh` auto-generates `APP_KEY` and `JWT_SECRET` when needed.
- Frontend assets are built at container startup with `NPM_BUILD_SCRIPT` (`prod` by default, supports `dev`).
- Persistent data:
  - `mysql_data` for MySQL
  - `app_storage` for Laravel `storage/`

## Common Docker Commands

```bash
# Start services
docker compose up -d

# Rebuild app image
docker compose build app

# Stop services
docker compose down

# Stop and remove volumes (reset DB/storage)
docker compose down -v
```

## Local Development (Without Docker)

If you want to run directly on your machine:

### 1) Install dependencies

```bash
composer install
npm install
```

### 2) Configure environment

```bash
cp .env.example .env
# edit .env for local DB and other settings
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
```

### 3) Run app and assets

```bash
php artisan serve
npm run dev
```

Open `http://127.0.0.1:8000` by default.

## Asset Build Commands

```bash
# Development build
npm run dev

# Production build
npm run prod
```

## Use WebSocket (Laravel-echo-server + Redis)

- Add the following to **.env**
  ```bash
  BROADCAST_DRIVER=redis
  CACHE_DRIVER=file
  QUEUE_CONNECTION=redis
  SESSION_DRIVER=file
  SESSION_LIFETIME=120

  REDIS_PREFIX=laravel_database_
  REDIS_HOST=idolmoment-redis
  REDIS_PASSWORD=
  REDIS_PORT=6379
  ```

- Modify the **authHost** in **laravel-echo-server.json** to your own domain