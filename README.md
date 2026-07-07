# Simple Store

API-only Laravel app for products and orders.

## Development QoL
This project using:
- Docker for easier setup
- XDebug for easier debugging
- PHPStan and PHPCS to maintain and improve code quality
- Simple GitHub CI to maintain code quality on push or PR

## Setup

Start the app:

```bash
docker compose up -d --build
```

Run migrations and seed demo data:

```bash
docker compose exec backend php artisan migrate --seed
```

Open:

- API: http://localhost:8000
- Health: http://localhost:8000/api/health
- Swagger: http://localhost:8000/api/documentation
- phpMyAdmin: http://localhost:8080

## Demo User

Seeded login:

- Email: `test@example.com`
- Password: `password`

Get a bearer token:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'
```

Use the returned `access_token` with protected API routes.

## Order Race Test

Run the concurrent order test from Docker:

```bash
docker compose exec backend php artisan api:test-order-race --url=http://nginx
```

Or from the host:

```bash
php artisan api:test-order-race --url=http://localhost:8000
```

## Hidden Item Game

List probable item coordinates for the command-line grid game:

```bash
php artisan game:hidden-item
```

Check a specific north, east, south path:

```bash
php artisan game:hidden-item --north=1 --east=2 --south=1
```

## Checks

```bash
composer test
composer analyse
composer lint
```

Regenerate Swagger docs after API annotation changes:

```bash
docker compose exec backend php artisan l5-swagger:generate
```
