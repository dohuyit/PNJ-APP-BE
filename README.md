# PNJ Backend

Backend API cho hệ thống PNJ: quản trị (admin V1) + public landing. Xây dựng trên **Laravel 12 (PHP 8.3)** với **MongoDB** làm database chính.

## Stack

- PHP 8.3 + Laravel 12
- MongoDB (replica set `rs0`) qua `mongodb/laravel-mongodb`
- Laravel Sanctum (auth), Firebase JWT, Google API Client
- PhpSpreadsheet (export), Sentry (monitoring)
- Docker Compose cho môi trường local (nginx + php-fpm + mongo)

## Cấu trúc thư mục

```
pnj-be/
├── docker/                    # Compose, Dockerfile, nginx/php conf, mongo-keyfile
│   ├── docker-compose.local.yml
│   └── readme.md              # Chi tiết lệnh docker
├── docs/                      # Tài liệu bổ sung
└── src/                       # Mã nguồn Laravel
    ├── app/
    │   ├── Http/Controllers/
    │   │   ├── V1/            # API quản trị (auth, user, role, setting, commerce…)
    │   │   └── Landing/       # API public (blog, catalog, misc, order, page)
    │   ├── Services/V1/       # Business logic theo domain (Commerce, File, Role, Setting)
    │   ├── Services/Landing/  # Business logic cho landing
    │   ├── Models/            # Eloquent + MongoDB models
    │   ├── Repositories/
    │   ├── Domain/Aggregate/  # Aggregate root cho các domain
    │   ├── Helpers/           # Helper chung (Response, Log, Signature, Mongo…)
    │   └── Transformer/
    ├── routes/
    │   ├── api.php            # Route admin V1
    │   └── api_landing.php    # Route landing public
    ├── config/, database/, resources/, storage/, tests/
    └── .env.example
```

## Yêu cầu

- Docker + Docker Compose
- Network ngoài tên `pnj_network` (tạo 1 lần):
  ```shell
  docker network create pnj_network
  ```

## Chạy local

Từ thư mục gốc của dự án:

```shell
# Copy env
cp src/.env.example src/.env

# Khởi động stack
docker compose -f ./docker/docker-compose.local.yml up -d --build

# Cài dependency
docker exec -it pnj-be-app composer install

# Generate key
docker exec -it pnj-be-app php artisan key:generate

# Link storage
docker exec -it pnj-be-app php artisan storage:link
```

Sau khi lên:

- Backend: `http://localhost:2005`
- MongoDB: `mongodb://admin:secretpassword@localhost:27017` (replica set `rs0`)

## Lệnh thường dùng

```shell
# Vào container app
docker exec -it pnj-be-app bash

# Artisan
docker exec -it pnj-be-app php artisan <command>

# Chạy test
docker compose -f ./docker/docker-compose.local.yml exec pnj-be-app php artisan test

# Xem log realtime
docker exec -it pnj-be-app php artisan pail

# Format code
docker exec -it pnj-be-app ./vendor/bin/pint
```

## API

- Prefix: `/api/`
- Admin V1 (yêu cầu `auth:sanctum` + permission): `routes/api.php`
- Public landing: `routes/api_landing.php`

Auth cơ bản:

```
POST /api/auth/login
POST /api/auth/logout    (Bearer token)
GET  /api/auth/me        (Bearer token)
```

## Claude Code (tùy chọn)

Xem `docker/readme.md` để cài plugin `laravel-boost` qua MCP.

## Ghi chú

- Mã nguồn Laravel nằm trong `src/` (không phải root).
- Dữ liệu Mongo persist ở `../../docker_data/mongodb` (ngoài repo).
- Code style nội bộ: `src/pnj-style.md`.
