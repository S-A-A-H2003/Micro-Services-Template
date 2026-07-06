# Running the project

## Requirements
- Docker + Docker Compose

## First time setup

```bash
docker compose up -d --build
```

After the build finishes, set up each service:

```bash
docker compose exec client-service php artisan migrate
docker compose exec client-service composer require vladimir-yuldashev/laravel-queue-rabbitmq
docker compose exec client-service composer require php-amqplib/php-amqplib

docker compose exec authentication-service php artisan migrate
docker compose exec authentication-service composer require vladimir-yuldashev/laravel-queue-rabbitmq
docker compose exec authentication-service composer require php-amqplib/php-amqplib
```

## .env for client service

```bash
QUEUE_CONNECTION=sync
RABBITMQ_HOST=rabbitmq
RABBITMQ_PORT=5672
RABBITMQ_USER=guest
RABBITMQ_PASSWORD=guest

DB_CONNECTION=mysql
DB_HOST=client-db
DB_PORT=3306
DB_DATABASE=client_db
DB_USERNAME=root
DB_PASSWORD=root

AUTHENTICATION_SERVICE_URL=http://authentication-service
```

## .env for authentication service

```bash
QUEUE_CONNECTION=sync
RABBITMQ_HOST=rabbitmq
RABBITMQ_PORT=5672
RABBITMQ_USER=guest
RABBITMQ_PASSWORD=guest

DB_CONNECTION=mysql
DB_HOST=authentication-db
DB_PORT=3306
DB_DATABASE=authentication_db
DB_USERNAME=root
DB_PASSWORD=root

CLIENT_SERVICE_URL=http://client-service
```

## Normal startup (after first time)

```bash
docker compose up -d
```

## Stop everything

```bash
docker compose down
```

## Rebuild after changing a Dockerfile

```bash
docker compose up -d --build
```

## URLs

| Service | URL |
|---|---|
| API Gateway | http://localhost:8000 |
| Client Service | http://localhost:8001 |
| Authentication Service | http://localhost:8002 |
| RabbitMQ Management | http://localhost:15672 (guest/guest) |

## Useful commands

Check status of all services:
```bash
docker compose ps
```

Follow logs for a specific service:
```bash
docker compose logs -f client-service
```

Enter a service (bash):
```bash
docker compose exec client-service bash
```

Check status of processes inside a service (php-fpm, nginx, queue-worker...):
```bash
docker compose exec client-service supervisorctl status
```

Restart a single service:
```bash
docker compose restart client-service
```

Run an artisan command on a specific service:
```bash
docker compose exec client-service php artisan <command>
```

## Reset everything (including databases) and start fresh

```bash
docker compose down -v
docker compose up -d --build
```