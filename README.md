# Farmacia y Consultorio Vida — Prototipo

Prototipo web desarrollado con Laravel para validar los módulos principales del sistema de farmacia.

## Módulos incluidos

### Acceso

- Inicio y cierre de sesión.
- Control de sesión por inactividad.
- Roles de dueño, vendedor y médico.
- Administración de usuarios y cambio de contraseña.

### Inventario

- Catálogo de productos con SKU y código de barras.
- Categorías de productos.
- Lotes con fecha de vencimiento y cálculo de stock.
- Alertas de stock crítico y próximos vencimientos.
- Kardex de entradas y salidas.
- Proveedor como catálogo de apoyo para el alta de productos (sin CRUD propio).

### Ventas

- Punto de venta con búsqueda de productos.
- Descuento de lotes con método FEFO (primero en vencer, primero en salir).
- Registro de ventas, detalles y movimientos de kardex.
- Historial y comprobante de venta.
- Cancelación de ventas por parte del dueño, con devolución de stock.
- Receta mínima para productos que la requieren: folio, indicaciones, fecha, estado y venta asociada.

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

## Receta de demostración

El seed incluye la receta `REC-DEMO-0001` para probar la venta de productos que requieren receta.

## Alcance

Este repositorio contiene únicamente el prototipo. No incluye citas, consultas, expedientes clínicos, pedidos a proveedores, CRUD de proveedores ni reportes.
