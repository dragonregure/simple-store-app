# Simple Store

## Setup

Run the app with Docker:

```bash
docker compose up -d --build
```

Run database migrations:

```bash
docker compose exec backend php artisan migrate
```

Open the app:

- App: http://localhost:8000
- Swagger: http://localhost:8000/api/documentation
- phpMyAdmin: http://localhost:8080

## Feature

- Swagger API documentation
- Xdebug
