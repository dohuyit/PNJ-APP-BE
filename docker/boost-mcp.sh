#!/bin/bash
# pnj-be boost-mcp
docker compose -f "$(dirname "$0")/docker-compose.local.yml" exec -T pnj-be-app php artisan boost:mcp
