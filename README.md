# Farmacia y Consultorio Vida — Prototipo

Prototipo web local desarrollado con Laravel para validar los módulos de acceso, inventario y ventas.

## Acceso rápido

Al terminar la instalación, abre:

```text
http://localhost:8080
```

Usa cualquiera de estas cuentas de demostración:

| Usuario | Contraseña | Rol |
|---|---|---|
| `dueno` | `dueno1234` | Dueño |
| `vendedor` | `vendedor1234` | Vendedor |
| `medico` | `medico1234` | Médico |

Estas cuentas las crea `DatabaseSeeder` al ejecutar `php artisan migrate --seed --force`. La pantalla de login también muestra esta tabla cuando `APP_ENV=local`.

Receta de demostración para productos que la requieren: `REC-DEMO-0001`.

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
- Bash (Git Bash, WSL o Linux/macOS) para ejecutar `setup.sh`.

En Windows se recomienda Git Bash o WSL con Docker Desktop. El repositorio fija finales de línea LF para los scripts y `setup.sh` desactiva la conversión de rutas de Git Bash.

## Instalación reproducible

### Opción recomendada: script

Desde la raíz del repositorio:

```bash
git clone https://github.com/eduardo-adame/farmacia-vida-prototipo.git
cd farmacia-vida-prototipo
chmod +x setup.sh
./setup.sh
```

El script:

1. Crea `src/.env` desde `src/.env.example` si no existe.
2. Construye y levanta MySQL, PHP y Nginx.
3. Espera a que MySQL esté sano antes de continuar.
4. Instala las dependencias PHP respetando `composer.lock`.
5. Genera `APP_KEY` solo si está vacía.
6. Ejecuta migraciones y seeders.
7. Instala dependencias Node con `npm ci` y compila los assets.
8. Muestra las credenciales de acceso al finalizar.

Para reinstalar desde cero y recrear la base de datos:

```bash
./setup.sh --fresh
```

> `--fresh` elimina contenedores y volúmenes del proyecto, incluida la base de datos local.

El script es idempotente: si `src/.env` ya existe conserva la `APP_KEY`, y el seeder no duplica usuarios ni productos.

### Opción manual

```bash
cp src/.env.example src/.env
docker compose up -d --build mysql php nginx

docker compose exec -T php sh -c "cd /var/www/html && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader"
docker compose exec -T php sh -c "cd /var/www/html && php artisan key:generate"
docker compose up -d --force-recreate php nginx
docker compose exec -T php sh -c "cd /var/www/html && php artisan migrate --seed --force"

docker compose run --rm --no-deps -T node sh -c "cd /var/www/html && npm ci && npm run build"
docker compose up -d node

docker compose exec -T php sh -c "cd /var/www/html && php artisan optimize:clear"
```

Abrir `http://localhost:8080`.

## Reinstalación limpia

Si ya existe un volumen de MySQL de una instalación anterior y quieres partir de cero:

```bash
docker compose down -v --remove-orphans
./setup.sh
```

Si el puerto `8080` está ocupado, cámbialo en `docker-compose.yml` y ajusta `APP_URL` en `src/.env`.

## Verificación rápida

Después de instalar, deben existir estos usuarios:

```bash
docker compose exec -T mysql mysql -ufarmacia_user -pfarmacia_pass farmacia_vida \
  -e "SELECT username, rol, estado FROM usuario ORDER BY id;"
```

Y el login debe aceptar `dueno` / `dueno1234`.

## Seguridad

Las credenciales de demostración son públicas a propósito para este prototipo local. Para un entorno real:

- Cambiar las contraseñas de los usuarios.
- No ejecutar el seeder de demostración en producción.
- Usar `APP_ENV=production`, lo que también oculta la tabla de credenciales de la pantalla de login.
- Configurar `APP_KEY` y credenciales de base de datos propias.

## Alcance

Este repositorio contiene únicamente el prototipo. No incluye citas, consultas, expedientes clínicos, pedidos a proveedores, CRUD de proveedores ni reportes.
