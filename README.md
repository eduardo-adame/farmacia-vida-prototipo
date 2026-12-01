# Farmacia y Consultorio Vida — Prototipo

Prototipo web desarrollado con Laravel para validar los módulos principales del sistema de farmacia.

## Versión actual

Esta versión incluye los módulos de **acceso** e **inventario**:

- Inicio y cierre de sesión.
- Control de sesión por inactividad.
- Roles de dueño, vendedor y médico.
- Administración de usuarios y cambio de contraseña.
- Catálogo de productos con SKU y código de barras.
- Categorías de productos.
- Lotes con fecha de vencimiento y cálculo de stock.
- Alertas de stock crítico y próximos vencimientos.
- Kardex de entradas y salidas.
- Proveedor como catálogo de apoyo para el alta de productos (sin CRUD propio).

La versión posterior agrega el módulo de ventas.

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

## Alcance

Este repositorio contiene únicamente el prototipo. No incluye citas, consultas, expedientes clínicos, pedidos a proveedores, CRUD de proveedores ni reportes.
