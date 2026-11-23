## Install

Start at root directory project

```shell
docker compose -f ./docker/docker-compose.local.yml up -d
docker compose -f ./docker/docker-compose.local.yml up -d --build
docker-compose -f ./docker/docker-compose.local.yml build --no-cache
```

Backend sẽ chạy ở `http://localhost:2005` (nginx → php-fpm).
MongoDB ở `mongodb://admin:secretpassword@localhost:27017` (replica set `rs0`).

## Run Test

```shell
docker compose -f ./docker/docker-compose.local.yml exec pnj-be-app php artisan test
```

## Storage link

```shell
docker exec -it pnj-be-app php artisan storage:link
```

## Cài Claude Plugin
```shell
npm install -g @anthropic-ai/claude-code
claude # đăng nhập lần đầu, nhập API key
chmod +x ./docker/boost-mcp.sh

claude mcp add -s local -t stdio laravel-boost ./docker/boost-mcp.sh
```
