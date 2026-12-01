#!/usr/bin/env bash
set -euo pipefail

# Git Bash en Windows puede convertir rutas como /var/www/html.
export MSYS_NO_PATHCONV=1

cd "$(dirname "$0")"

FRESH=false
case "${1:-}" in
    "")
        ;;
    --fresh)
        FRESH=true
        ;;
    *)
        echo "Uso: ./setup.sh [--fresh]" >&2
        exit 1
        ;;
esac

echo "═══════════════════════════════════════════════════"
echo "  Farmacia y Consultorio Vida — Configuración inicial"
echo "═══════════════════════════════════════════════════"
echo

if ! command -v docker >/dev/null 2>&1; then
    echo "ERROR: Docker no está instalado o no está en el PATH." >&2
    exit 1
fi

if ! docker compose version >/dev/null 2>&1; then
    echo "ERROR: Docker Compose no está disponible." >&2
    exit 1
fi

wait_for_php() {
    echo "⏳ Esperando a PHP..."
    for attempt in $(seq 1 30); do
        if docker compose exec -T php true >/dev/null 2>&1; then
            echo "✅ PHP está listo."
            return 0
        fi

        if [ "$attempt" -eq 30 ]; then
            echo "ERROR: el contenedor PHP no está disponible." >&2
            docker compose logs php >&2
            return 1
        fi

        sleep 2
    done
}

if [ "$FRESH" = true ]; then
    echo "🧹 Eliminando contenedores y volúmenes anteriores..."
    docker compose down -v --remove-orphans
fi

# 1. Crear .env si no existe
if [ ! -f ./src/.env ]; then
    echo "📄 Creando archivo .env desde .env.example..."
    cp ./src/.env.example ./src/.env
fi

# 2. Levantar primero los servicios necesarios para preparar la aplicación
echo "🐳 Construyendo y levantando MySQL, PHP y Nginx..."
docker compose up -d --build mysql php nginx

# 3. Esperar a que MySQL esté saludable
echo "⏳ Esperando a que MySQL esté listo..."
for attempt in $(seq 1 90); do
    mysql_id="$(docker compose ps -q mysql 2>/dev/null || true)"
    status="missing"

    if [ -n "$mysql_id" ]; then
        status="$(docker inspect -f '{{if .State.Health}}{{.State.Health.Status}}{{else}}unknown{{end}}' "$mysql_id" 2>/dev/null || true)"
    fi

    if [ "$status" = "healthy" ]; then
        echo "✅ MySQL está listo."
        break
    fi

    if [ "$attempt" -eq 90 ]; then
        echo "ERROR: MySQL no llegó al estado healthy." >&2
        docker compose logs mysql >&2
        exit 1
    fi

    sleep 2
done

# 4. Esperar a que el contenedor PHP acepte comandos
wait_for_php

# 5. Dependencias PHP
echo "📦 Instalando dependencias PHP..."
docker compose exec -T php sh -c "
    cd /var/www/html &&
    composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader
"

# 6. APP_KEY solo si está vacía
if grep -q '^APP_KEY=$' ./src/.env; then
    echo "🔑 Generando APP_KEY..."
    docker compose exec -T php sh -c "cd /var/www/html && php artisan key:generate --force"

    # El contenedor recibió APP_KEY vacía al crearse; hay que recrearlo
    # para que Docker Compose vuelva a leer src/.env.
    echo "🔄 Recargando PHP y Nginx con la nueva APP_KEY..."
    docker compose up -d --force-recreate php nginx
    wait_for_php
else
    echo "🔑 APP_KEY ya está configurada; se conserva."
fi

# 7. Permisos
echo "🔐 Configurando permisos..."
docker compose exec -T php sh -c "
    chmod -R 775 storage bootstrap/cache &&
    chown -R www-data:www-data storage bootstrap/cache
"

# 8. Migraciones + seeders
echo "🗄️ Ejecutando migraciones y seeders..."
docker compose exec -T php sh -c "cd /var/www/html && php artisan migrate --seed --force"

# 9. Dependencias Node y build reproducible
echo "📦 Instalando dependencias Node con npm ci y compilando assets..."
docker compose stop node >/dev/null 2>&1 || true
docker compose run --rm --no-deps -T node sh -c "
    cd /var/www/html &&
    npm ci &&
    npm run build
"

# 10. Levantar servidor de desarrollo Node
echo "🎨 Levantando servidor de desarrollo Node..."
docker compose up -d node

# 11. Limpiar caché
echo "🧹 Limpiando caché..."
docker compose exec -T php sh -c "cd /var/www/html && php artisan optimize:clear"

echo
echo "═══════════════════════════════════════════════════"
echo "  ✅ Instalación completada"
echo "═══════════════════════════════════════════════════"
echo
echo "  🌐 Acceso: http://localhost:8080"
echo
echo "  Credenciales de demostración:"
echo "  ┌────────────┬───────────────┬──────────┐"
echo "  │ Usuario    │ Contraseña    │ Rol      │"
echo "  ├────────────┼───────────────┼──────────┤"
echo "  │ dueno      │ dueno1234     │ Dueño    │"
echo "  │ vendedor   │ vendedor1234  │ Vendedor │"
echo "  │ medico     │ medico1234    │ Médico   │"
echo "  └────────────┴───────────────┴──────────┘"
echo
echo "  Receta de demostración: REC-DEMO-0001"
echo
echo "  Para reinstalar desde cero: ./setup.sh --fresh"
echo "═══════════════════════════════════════════════════"
