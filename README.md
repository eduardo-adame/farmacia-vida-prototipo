# Farmacia y Consultorio Vida — Prototipo

Prototipo web desarrollado con Laravel para validar los módulos principales del sistema de farmacia.

## Versión actual

Esta primera versión incluye únicamente el módulo de **acceso**:

- Inicio y cierre de sesión.
- Control de sesión por inactividad.
- Roles de dueño, vendedor y médico.
- Administración de usuarios.
- Cambio de contraseña.

Las versiones posteriores agregan inventario y ventas.

## Requisitos

- Docker y Docker Compose.
- Git.

## Instalación

1. Crear el archivo de entorno:

   ```bash
   cp src/.env.example src/.env
   ```

2. Levantar los contenedores:

   ```bash
   docker compose up -d --build
   ```

3. Instalar dependencias y preparar la aplicación:

   ```bash
   docker exec -it farmacia_php bash -c "cd /var/www/html && composer install"
   docker exec -it farmacia_php bash -c "cd /var/www/html && php artisan key:generate"
   docker exec -it farmacia_php bash -c "cd /var/www/html && php artisan migrate --seed --force"
   docker exec -it farmacia_node sh -c "cd /var/www/html && npm install && npm run build"
   ```

4. Abrir:

   ```text
   http://localhost:8080
   ```

## Usuarios de prueba

| Usuario | Contraseña | Rol |
|---|---|---|
| `dueno` | `dueno1234` | Dueño |
| `vendedor` | `vendedor1234` | Vendedor |
| `medico` | `medico1234` | Médico |

## Estructura

- `src/`: aplicación Laravel.
- `mysql/`: script de base de datos.
- `nginx/`: configuración del servidor web.
- `php/`: imagen de PHP.
- `docker-compose.yml`: entorno local.
- `setup.sh`: instalación automatizada.

## Alcance

Este repositorio contiene únicamente el prototipo. No incluye citas, consultas, expedientes clínicos, pedidos a proveedores, CRUD de proveedores ni reportes.
