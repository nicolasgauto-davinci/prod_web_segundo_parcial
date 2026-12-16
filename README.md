Link al repositorio de GitHub:
https://github.com/nicolasgauto-davinci/prod_web_segundo_parcial

# City Farmac

Sitio web y panel de administración para **City Farmac** (cadena de farmacias y perfumerías), desarrollado con **Laravel 12**, **MySQL** y **Tailwind CSS 4** (vía Vite).

Incluye un catálogo público con filtros, comentarios moderados y formulario de contacto, más un panel protegido con registro, login y **perfiles con permisos por sección**.

> Proyecto académico de *Producción Web · Análisis de Sistemas* (Da Vinci), Instancia 3: autenticación, perfiles y arquitectura.

## Funcionalidades

### Sitio público
- **Inicio**: hasta 6 productos al azar entre los mejor ranqueados (top 10) y los destacados.
- **Catálogo** (`/productos`): filtros por categoría / subcategoría y marca; orden por destacados, ranking o alfabético.
- **Detalle de producto**: ranking promedio y comentarios aprobados.
- **Comentarios**: email, comentario y valoración de 1 a 5, validados en servidor. Se guardan como **pendientes** junto con la IP de origen. Máximo **1 comentario por IP por día**. Al guardarlo se envía un mail al autor avisando que será revisado.
- **Contacto**: nombre, email, teléfono, área y comentario, validados en servidor. La consulta se envía por mail al correo del **área elegida** (configurable).

### Autenticación
- **Registro** con nombre, email, contraseña y confirmación. El usuario se crea **sin perfil**, por lo que no puede ingresar al panel hasta que un administrador le asigne uno.
- **Login / logout** con contraseñas hasheadas (bcrypt). El error de credenciales es genérico (no revela si el email existe). Se regenera la sesión al iniciar sesión y todos los formularios llevan protección CSRF.
- Un usuario **inactivo**, **sin perfil** o con un **perfil inactivo** no puede operar el panel.

### Panel de administración (`/admin`)
- ABM de **productos** (con subida de imagen), **categorías** (dos niveles), **marcas**.
- **Moderación de comentarios** (aprobar / desaprobar, con filtros).
- ABM de **usuarios** (la contraseña solo cambia si se completa el campo) y de **perfiles** (se eligen las secciones habilitadas).
- Activar / inactivar registros en lugar de eliminarlos. No se puede inactivar el propio usuario ni el perfil con el que se está logueado.
- **Control de acceso por sección**: sin sesión se redirige al login; entrar por URL directa a una sección no permitida devuelve **403**; el menú muestra solo las secciones permitidas.

> Un producto solo es visible en el sitio público si está activo **y** su marca, su subcategoría y la categoría principal también están activas.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js 20 o superior (incluye npm)
- MySQL o MariaDB
- Opcional: Mailtrap, MailHog o Mailpit para ver los mails (por defecto se escriben en el log)

Si usás **Laragon** (recomendado en Windows), ya trae todo lo anterior. Solo asegurate de tener MySQL iniciado.

## Instalación

### 1. Clonar el proyecto

Con Laragon, lo ideal es dejarlo dentro de `C:\laragon\www\`.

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

Abrí el `.env` y verificá estas variables (los valores por defecto sirven para Laragon):

```env
APP_NAME="City Farmac"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=prod_web_segundo_parcial
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```

> `SESSION_DRIVER` y `CACHE_STORE` deben ser `file`. Con `database` la aplicación necesitaría tablas extra (`sessions`, `cache`) que este proyecto no crea. Si usás un virtual host de Laragon, actualizá también `APP_URL` (por ejemplo `http://city-farmac.test`).

### 4. Crear la base de datos

La base tiene que existir antes de migrar. Podés crearla desde HeidiSQL / phpMyAdmin con el nombre de `DB_DATABASE`, o desde la terminal:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS prod_web_segundo_parcial CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 5. Migrar y cargar los datos iniciales

```bash
php artisan migrate:fresh --seed
```

Esto crea todas las tablas (categorías, marcas, productos, comentarios, perfiles, secciones, perfil_seccion y usuarios) y carga:

| Datos | Cantidad |
|---|---|
| Categorías principales | 3 (Farmacia, Perfumería, Cuidado Personal) |
| Subcategorías | 6 |
| Marcas | 5 |
| Productos | 20 (3 inactivos) |
| Comentarios | 30 (20 aprobados y 10 pendientes) |
| Secciones del panel | 6 (productos, categorías, marcas, comentarios, usuarios, perfiles) |
| Perfiles | 3 (Administrador, Moderador comentarios, Moderador productos) |
| Usuarios de prueba | 3 (ver [credenciales](#credenciales-de-los-usuarios-de-prueba)) |

> No ejecutes `php artisan db:seed` varias veces sobre la misma base: duplica los registros. Para volver a empezar de cero usá siempre `php artisan migrate:fresh --seed`.

### 6. Configurar el envío de mails

El sitio envía dos tipos de mails:

- **Aviso al autor** cuando deja un comentario (queda pendiente de moderación).
- **Consulta de contacto** al correo del área elegida.

Por defecto `MAIL_MAILER=log`, así que **no hace falta configurar nada** para probar: los mails se escriben completos en `storage/logs/laravel.log`.

Si preferís ver los mails en una bandeja, elegí una de estas opciones y ajustá el `.env`:

**Mailtrap** (sandbox online, requiere cuenta gratuita):

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=<tu-usuario-de-mailtrap>
MAIL_PASSWORD=<tu-contraseña-de-mailtrap>
```

**MailHog o Mailpit** (local, bandeja en `http://localhost:8025`):

```env
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
```

**Correos de cada área de contacto.** Se definen en `config/contacto.php` y se pueden sobrescribir desde el `.env` (si no se definen, se usan los valores por defecto):

```env
CONTACTO_EMAIL_VENTAS=ventas@cityfarmac.com
CONTACTO_EMAIL_FARMACIA=farmacia@cityfarmac.com
CONTACTO_EMAIL_PERFUMERIA=perfumeria@cityfarmac.com
CONTACTO_EMAIL_RECLAMOS=reclamos@cityfarmac.com
```

Después de cambiar el `.env` ejecutá `php artisan config:clear`.

### 7. Enlazar el almacenamiento de imágenes

Las imágenes que se suben desde el panel se guardan en `storage/app/public`. Para que se vean desde el navegador:

```bash
php artisan storage:link
```

> En Windows, si da error de permisos, abrí la terminal como administrador y volvé a ejecutarlo.

Las imágenes de los productos de prueba y el logo se leen desde `public/img/`, por lo que esa carpeta debe estar presente (`logo.jpg`, `producto1.jpg` ... `producto6.jpg` y `producto7a20.jpg`).

### 8. Compilar los estilos

El proyecto usa Vite, así que hay que compilar los assets antes de abrir el sitio. Elegí una opción:

```bash
# Opción A: compilación única (la más simple)
npm run build

# Opción B: modo desarrollo con recarga automática (dejar la terminal abierta)
npm run dev
```

## Credenciales de los usuarios de prueba

Cargados por el seeder. Se ingresa desde `/login`.

| Perfil | Email | Contraseña | Secciones habilitadas |
|---|---|---|---|
| Administrador | `admin@cityfarmac.com` | `admin1234` | Todas (productos, categorías, marcas, comentarios, usuarios y perfiles) |
| Moderador comentarios | `moderador1@cityfarmac.com` | `moder1234` | Solo comentarios |
| Moderador productos | `moderador2@cityfarmac.com` | `moder1234` | Solo productos |

> Son credenciales de demostración. Si el sitio se publica en un servidor real, cambialas desde el panel de usuarios.

## Ejecución

### Con Laragon

1. Iniciá **Apache** y **MySQL** desde Laragon (botón *Iniciar todo*).
2. Abrí `http://nombre-de-la-carpeta.test` (Laragon crea el virtual host automáticamente). Por ejemplo: `http://city-farmac.test`.

### Con el servidor de Laravel

```bash
php artisan serve
```

El sitio queda disponible en `http://localhost:8000`.

## Rutas principales

### Públicas

| Ruta | Descripción |
|---|---|
| `/` | Inicio con productos destacados |
| `/productos` | Catálogo con filtros y orden |
| `/productos/{id}` | Detalle del producto y formulario de comentario |
| `/contacto` | Formulario de contacto |
| `/login` | Inicio de sesión |
| `/register` | Registro de usuario |

### Panel (requiere sesión y permiso de sección)

| Ruta | Sección requerida |
|---|---|
| `/admin` | Solo sesión válida (muestra el menú según el perfil) |
| `/admin/productos` | `productos` |
| `/admin/categorias` | `categorias` |
| `/admin/marcas` | `marcas` |
| `/admin/comentarios` | `comentarios` |
| `/admin/usuarios` | `usuarios` |
| `/admin/perfiles` | `perfiles` |

## Arquitectura

El código sigue el flujo **rutas → controladores → servicios / modelos → vistas**, con responsabilidades separadas por capa:

| Capa | Dónde está | Qué resuelve |
|---|---|---|
| Rutas | `routes/web.php` | Define las rutas y aplica los middlewares de acceso por grupo. |
| Controladores | `app/Http/Controllers` | Reciben la petición y devuelven la respuesta. No contienen SQL ni reglas de negocio. |
| Validación | `app/Http/Requests` | Form Requests centralizados (login, registro, categorías, marcas, productos, usuarios, perfiles, comentarios y contacto). |
| Autorización | `app/Http/Middleware` | `VerificarUsuarioAdmin` (sesión, usuario y perfil activos, menú filtrado) y `VerificarPermisoSeccion` (403 si el perfil no tiene la sección). Los alias `admin.auth` y `admin.permiso` se registran en `bootstrap/app.php`. |
| Reglas de negocio | `app/Services` | `CatalogoService` (filtros, orden y regla de visibilidad del catálogo), `ComentarioService` (límite de 1 comentario por IP por día y aviso por mail) y `ContactoService` (envío al área elegida). |
| Modelos | `app/Models` | Relaciones, scopes y reglas del usuario (`puedeAccederAlPanel`, `tienePermiso`). |
| Mails | `app/Mail` y `resources/views/emails` | Aviso de comentario pendiente y consulta de contacto. |
| Configuración | `.env` y `config/contacto.php` | Base de datos, mail, URL base y correos de cada área. Nada de esto está escrito en el código. |
| Vistas | `resources/views` | Solo presentación. |

## Estructura del proyecto

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Categoria, Comentario, Dashboard, Marca, Perfil, Producto, Usuario
│   │   ├── AuthController.php
│   │   ├── ContactoController.php
│   │   ├── HomeController.php
│   │   └── ProductoController.php
│   ├── Middleware/         # VerificarUsuarioAdmin, VerificarPermisoSeccion
│   └── Requests/           # Auth/, Admin/ y requests públicos
├── Mail/                   # ComentarioPendienteMail, ContactoConsultaMail
├── Models/                 # Categoria, Comentario, Marca, Perfil, Producto, Seccion, Usuario
└── Services/               # CatalogoService, ComentarioService, ContactoService
bootstrap/app.php           # Alias de middlewares
config/contacto.php         # Áreas de contacto y sus correos
database/
├── migrations/
└── seeders/                # Categorías, marcas, productos, comentarios, secciones, perfiles y usuarios
resources/
├── css/app.css
└── views/
    ├── admin/              # Panel (productos, categorías, marcas, comentarios, usuarios, perfiles)
    ├── auth/               # Login y registro
    ├── public/             # Sitio público
    ├── emails/             # Plantillas de mail
    ├── errors/             # 403 y 404
    └── components/         # Layouts y componentes
routes/web.php
```

## Guía para probar el sitio

1. **Sitio público**: recorré el inicio, el catálogo (filtros y orden) y el detalle de un producto.
2. **Comentario**: dejá un comentario en un producto. Queda pendiente, y el aviso llega al mail del autor (ver `storage/logs/laravel.log` o tu bandeja). Un segundo intento el mismo día desde la misma IP es rechazado.
3. **Moderación**: ingresá como `moderador1@cityfarmac.com`, andá a *Comentarios* y aprobá el comentario. Ahora aparece en el detalle del producto.
4. **Permisos**: con ese mismo usuario el menú solo muestra *Comentarios*; si entrás por URL a `/admin/productos` devuelve **403**. Con `moderador2@cityfarmac.com` pasa lo inverso.
5. **Gestión del catálogo**: ingresá como `admin@cityfarmac.com` y probá el alta, la edición y el activar/inactivar de productos, categorías y marcas.
6. **Registro y perfiles**: registrá un usuario nuevo. Al intentar ingresar se bloquea porque no tiene perfil. Desde *Usuarios* (como administrador) asignale uno y volvé a intentar.
7. **Contacto**: enviá una consulta eligiendo un área y verificá que el mail salga hacia el correo de esa área.

## Solución de problemas

| Problema | Solución |
|---|---|
| `Vite manifest not found` | Faltan compilar los assets. Ejecutá `npm install` y luego `npm run build` (o `npm run dev`). |
| `No application encryption key has been generated` | Ejecutá `php artisan key:generate`. |
| `SQLSTATE[HY000] [1049] Unknown database` | La base no existe. Crearla como se indica en el paso 4. |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL no está iniciado. Iniciarlo desde Laragon. |
| `Access denied for user 'root'` | Revisá `DB_USERNAME` y `DB_PASSWORD` en el `.env`. |
| `Table '...sessions' doesn't exist` | `SESSION_DRIVER` está en `database`. Cambialo a `file` en el `.env` y ejecutá `php artisan config:clear`. |
| No puedo iniciar sesión con los usuarios de prueba | Verificá que corriste `php artisan migrate:fresh --seed` y usá las credenciales de la tabla de arriba. |
| "Tu cuenta está inactiva o aún no tiene un perfil asignado" | El usuario no tiene perfil o está inactivo. Un administrador debe asignarle un perfil activo desde *Usuarios*. |
| Error 403 al entrar a una sección | El perfil del usuario no tiene habilitada esa sección. Se edita desde *Perfiles*. |
| "Ya enviaste un comentario hoy" y quiero volver a probar | Eliminá los comentarios de hoy: `php artisan tinker` y luego `App\Models\Comentario::whereDate('fecha_creacion', today())->delete();` |
| No llegan los mails | Con `MAIL_MAILER=log` buscalos en `storage/logs/laravel.log`. Con SMTP revisá host, puerto y credenciales y ejecutá `php artisan config:clear`. |
| Las imágenes subidas no se ven | Ejecutá `php artisan storage:link`. |
| `Class "..." not found` o falta la carpeta `vendor` | Ejecutá `composer install`. |
| Cambié el `.env` y no toma los cambios | Ejecutá `php artisan config:clear`. |

## Tecnologías

- [Laravel 12](https://laravel.com)
- [MySQL](https://www.mysql.com)
- [Tailwind CSS 4](https://tailwindcss.com)
- [Vite](https://vitejs.dev)
- [Laragon](https://laragon.org) como entorno de desarrollo