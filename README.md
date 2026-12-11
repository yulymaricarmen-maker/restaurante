# Restaurante La Familia

Sistema web de gestión para restaurante desarrollado con **Laravel 12** y **MySQL / MariaDB**.

## Funcionalidades principales

- **Autenticación y roles**: inicio de sesión con usuarios activos (`administrador`, `cajero`, `mozo`).
- **Productos e Inventario**: catálogo de platos/productos, precios, estado activo/inactivo y control de stock.
- **Pedidos**: registro de pedidos de clientes, seguimiento de estados (`Pendiente`, `Preparando`, `Entregado`, `Cancelado`), descuento automático de stock y generación de venta al entregar.
- **Ventas**: registro directo de ventas con validación y descuento atómico de stock.
- **Usuarios**: gestión de cuentas, roles y activación/desactivación.
- **Reportes**: resumen de ventas, pedidos por estado y alertas de productos con stock bajo.

---

## Requisitos previos

- **PHP** >= 8.2 (con extensiones `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer**
- **MySQL 8.0+** o **MariaDB 10.4+** (por ejemplo, XAMPP, Laragon o MySQL Server)
- **Git**

---

## Instalación después de clonar

1. **Clonar el repositorio y entrar a la carpeta del proyecto:**

   ```bash
   git clone <URL_DEL_REPOSITORIO>
   cd restaurante_la_familia
   ```

2. **Instalar dependencias de PHP:**

   ```bash
   composer install
   ```

3. **Crear el archivo de entorno `.env`:**

   En Linux/macOS/Git Bash:
   ```bash
   cp .env.example .env
   ```

   En Windows (PowerShell):
   ```powershell
   Copy-Item .env.example .env
   ```

4. **Generar la clave de aplicación:**

   ```bash
   php artisan key:generate
   ```

---

## Configuración de la Base de Datos (MySQL)

Edita las variables de conexión en tu archivo `.env` según tu servidor MySQL/MariaDB local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurante_la_familia
DB_USERNAME=root
DB_PASSWORD=
```

> **Nota para XAMPP:** Si tu MySQL en XAMPP corre en el puerto `3307`, cambia `DB_PORT=3307`. Si tu usuario `root` tiene contraseña, indícala en `DB_PASSWORD`.

### Crear la base de datos vacía

Desde phpMyAdmin, MySQL Workbench o terminal SQL ejecuta:

```sql
CREATE DATABASE restaurante_la_familia
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Luego elige **una** de las dos opciones siguientes para cargar las tablas y datos iniciales:

---

### Opción 1: Migraciones y Seeder de Laravel (Recomendada)

Ejecuta las migraciones junto con los datos iniciales (`DatabaseSeeder`):

```bash
php artisan migrate --seed
```

Esto creará todas las tablas (`users`, `productos`, `pedidos`, `ventas`, `sessions`, `cache`, `jobs`, etc.) y generará:
- **Usuario administrador inicial:**
  - Correo: `admin@lafamilia.com`
  - Contraseña: `admin1234`
- **Producto de ejemplo:** `POLLO FRITO`

> Cambia la contraseña del administrador desde el módulo **Usuarios** después de iniciar sesión.

---

### Opción 2: Importar el archivo `.sql` incluido

El repositorio incluye un respaldo completo de estructura y datos en [`database/sql/restaurante_la_familia.sql`](database/sql/restaurante_la_familia.sql).

- **Desde phpMyAdmin:**
  1. Selecciona la base de datos `restaurante_la_familia`.
  2. Ve a la pestaña **Importar**.
  3. Selecciona `database/sql/restaurante_la_familia.sql` y pulsa **Importar / Continuar**.

- **Desde la terminal:**
  ```bash
  mysql -h 127.0.0.1 -P 3306 -u root -p restaurante_la_familia < database/sql/restaurante_la_familia.sql
  ```
  *(En XAMPP sin contraseña y puerto `3307`: `mysql -h 127.0.0.1 -P 3307 -u root restaurante_la_familia < database/sql/restaurante_la_familia.sql`)*

---

## Ejecutar el proyecto

Inicia el servidor local de Laravel:

```bash
php artisan serve
```

Abre en tu navegador: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Estructura de la base de datos

| Tabla | Descripción |
| :--- | :--- |
| `users` | Usuarios del sistema (`rol`, `activo`, credenciales). |
| `productos` | Catálogo del restaurante (`nombre`, `categoria`, `precio`, `stock`, `estado`). |
| `pedidos` | Pedidos por cliente vinculados a `productos` y `users`. |
| `ventas` | Ventas directas o generadas automáticamente al entregar un `pedido`. |
| `sessions` / `cache` / `jobs` | Tablas internas de Laravel para sesiones, caché y colas. |
