# City Farmac

Catálogo web de farmacia, perfumería y cuidado personal desarrollado con **Laravel 12**, **MySQL** y **Tailwind CSS 4** (vía Vite). Incluye un sitio público para navegar productos y un panel de administración para gestionar categorías, marcas, productos y comentarios.

## Funcionalidades

### Sitio público
- **Inicio**: muestra hasta 6 productos al azar entre los mejor ranqueados (top 10) y los destacados.
- **Catálogo** (`/productos`): filtros por categoría / subcategoría y por marca, y ordenamiento por destacados, ranking o alfabético (A-Z / Z-A).
- **Detalle de producto**: imagen, marca, modelo, descripción, ranking promedio y comentarios aprobados.
- **Contacto**: formulario con validación (el envío es simulado, no manda mails reales).

### Panel de administración (`/admin`)
- ABM de **categorías** con dos niveles (categoría principal y subcategorías).
- ABM de **marcas**.
- ABM de **productos** con subida de imagen y marca de "destacado".
- **Moderación de comentarios**: aprobar / desaprobar, con filtro por estado y por producto.
- Activar / inactivar categorías, marcas y productos (no se eliminan registros).

> Un producto solo es visible en el sitio público si está activo **y** su marca, su subcategoría y la categoría principal también están activas.

> **Nota:** el panel de administración no tiene login, es accesible directamente desde `/admin`.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js 20 o superior (incluye npm)
- MySQL o MariaDB

Si usás **Laragon** (recomendado en Windows), ya trae todo lo anterior. Solo asegurate de tener MySQL iniciado.

## Instalación

### 1. Descargar el proyecto

Cloná el repositorio o descargá el ZIP y descomprimilo. Con Laragon, lo ideal es dejarlo dentro de `C:\laragon\www\`.

```bash
git clone <URL-DEL-REPOSITORIO> city-farmac
cd city-farmac
```

### 2. Instalar dependencias

```bash
composer install
npm install
```

### 3. Configurar el entorno

Copiá el archivo de ejemplo y generá la clave de la aplicación:

```bash
# Windows (Laragon)
copy .env.example .env

# Linux / macOS
cp .env.example .env

php artisan key:generate
```

Abrí el archivo `.env` y verificá estas variables (los valores por defecto sirven para Laragon):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prod_web_segundo_parcial
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```

> Es importante que `SESSION_DRIVER` y `CACHE_STORE` sean `file`. Con `database` la aplicación necesitaría tablas extra que este proyecto no crea.

### 4. Crear la base de datos

La base de datos tiene que existir antes de migrar. Podés crearla desde HeidiSQL / phpMyAdmin con el nombre que figura en `DB_DATABASE`, o desde la terminal:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS prod_web_segundo_parcial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 5. Migrar y cargar los datos de prueba

```bash
php artisan migrate:fresh --seed
```

Esto crea las tablas y carga:

| Datos | Cantidad |
|---|---|
| Categorías principales | 3 (Farmacia, Perfumería, Cuidado Personal) |
| Subcategorías | 6 |
| Marcas | 5 |
| Productos | 20 (3 inactivos) |
| Comentarios | 30 (20 aprobados y 10 pendientes) |

> No ejecutes `php artisan db:seed` varias veces sobre la misma base: duplica los registros. Para volver a empezar de cero usá siempre `php artisan migrate:fresh --seed`.

### 6. Enlazar el almacenamiento de imágenes

Las imágenes que se suben desde el panel se guardan en `storage/app/public`. Para que se puedan ver desde el navegador:

```bash
php artisan storage:link
```

> En Windows, si da error de permisos, abrí la terminal como administrador y volvé a ejecutarlo.

Las imágenes de los productos de prueba y el logo se leen desde `public/img/`, por lo que esa carpeta debe estar presente (`logo.jpg`, `producto1.jpg` ... `producto6.jpg` y `producto7a20.jpg`).

### 7. Compilar los estilos

El proyecto usa Vite, así que es necesario compilar los assets antes de abrir el sitio. Elegí una opción:

```bash
# Opción A: compilación única (la más simple)
npm run build

# Opción B: modo desarrollo con recarga automática (dejar la terminal abierta)
npm run dev
```

## Ejecución

### Con Laragon

1. Iniciá **Apache** y **MySQL** desde Laragon (botón *Iniciar todo*).
2. Abrí el sitio en `http://nombre-de-la-carpeta.test` (Laragon crea el virtual host automáticamente). Por ejemplo, si la carpeta se llama `city-farmac`: `http://city-farmac.test`.

### Con el servidor de Laravel

```bash
php artisan serve
```

El sitio queda disponible en `http://localhost:8000`.

## Rutas principales

| Ruta | Descripción |
|---|---|
| `/` | Inicio con productos destacados |
| `/productos` | Catálogo con filtros y orden |
| `/productos/{id}` | Detalle de un producto |
| `/contacto` | Formulario de contacto |
| `/admin` | Panel de administración |
| `/admin/productos` | Gestión de productos |
| `/admin/categorias` | Gestión de categorías y subcategorías |
| `/admin/marcas` | Gestión de marcas |
| `/admin/comentarios` | Moderación de comentarios |

## Estructura del proyecto

```
app/
├── Http/Controllers/
│   ├── Admin/              # Controladores del panel (categorías, marcas, productos, comentarios)
│   ├── HomeController.php
│   ├── ProductoController.php
│   └── ContactoController.php
└── Models/                 # Categoria, Marca, Producto, Comentario
database/
├── migrations/             # categorias, marcas, productos, comentarios
└── seeders/                # Datos de prueba
resources/
├── css/app.css             # Estilos (Tailwind 4 + CSS propio)
└── views/
    ├── admin/              # Vistas del panel
    ├── public/             # Vistas del sitio público
    └── components/         # Layouts y componentes (alert, rating, product-card)
routes/web.php
```

## Solución de problemas

| Problema | Solución |
|---|---|
| `Vite manifest not found` | Falta compilar los assets. Ejecutá `npm install` y luego `npm run build` (o `npm run dev`). |
| `No application encryption key has been generated` | Ejecutá `php artisan key:generate`. |
| `SQLSTATE[HY000] [1049] Unknown database` | La base de datos no existe. Crearla como se indica en el paso 4. |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL no está iniciado. Iniciarlo desde Laragon. |
| `Access denied for user 'root'` | Revisá `DB_USERNAME` y `DB_PASSWORD` en el `.env`. |
| Las imágenes subidas no se ven | Ejecutá `php artisan storage:link`. |
| `Class "..." not found` o falta la carpeta `vendor` | Ejecutá `composer install`. |
| Cambié el `.env` y no toma los cambios | Ejecutá `php artisan config:clear`. |
| La tabla `categorias` (u otra) aparece duplicada o vacía | Ejecutá `php artisan migrate:fresh --seed` y refrescá el cliente de base de datos. |

## Tecnologías

- [Laravel 12](https://laravel.com)
- [MySQL](https://www.mysql.com)
- [Tailwind CSS 4](https://tailwindcss.com)
- [Vite](https://vitejs.dev)
- [Laragon](https://laragon.org) como entorno de desarrollo

## Licencia

Proyecto académico basado en Laravel, distribuido bajo la [licencia MIT](https://opensource.org/licenses/MIT).