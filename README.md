<div align="center">

<img src="docs/readme/pixel-banner.svg" alt="Gaming Store — tienda de videojuegos y productos gaming" width="100%">

### Tienda en línea de videojuegos y productos gaming

Explora videojuegos, consolas, accesorios y productos digitales desde un catálogo con gestión administrativa.

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=for-the-badge&logo=javascript&logoColor=222)

</div>

---

## Contenido

- [Descripción](#descripción)
- [Funcionalidades](#funcionalidades)
- [Tecnologías](#tecnologías)
- [Requisitos](#requisitos)
- [Instalación y configuración](#instalación-y-configuración)
- [Ejecución local](#ejecución-local)
- [API del catálogo](#api-del-catálogo)
- [Migraciones y datos de ejemplo](#migraciones-y-datos-de-ejemplo)
- [Repositorio](#repositorio)

## Descripción

**Gaming Store** es una aplicación web de comercio electrónico desarrollada como proyecto académico para la asignatura de Programación Web. Permite consultar un catálogo de videojuegos y productos gaming, revisar variantes y precios, y administrar la información desde un panel de gestión.

## Funcionalidades

- Catálogo de videojuegos, consolas, accesorios y productos digitales.
- Búsqueda y filtros por plataforma, género, formato, clasificación ESRB, ofertas y novedades.
- Fichas de producto con variantes, precios y disponibilidad.
- Gestión de promociones asociadas a variantes de productos.
- Registro e inicio de sesión, perfiles y direcciones de usuario.
- Panel administrativo para gestionar usuarios, roles, catálogo e inventario.
- API JSON para consultar y filtrar el catálogo.

## Tecnologías

| Área | Tecnologías |
| --- | --- |
| Backend | PHP 8.5, Laravel 13 y Laravel Sanctum |
| Base de datos | SQLite o MySQL, según la configuración de `.env` |
| Interfaz | Blade, HTML, CSS, Tailwind CSS 4, Bootstrap 5 y JavaScript ES6+ |
| Herramientas | Composer, Node.js, npm y Vite |

## Requisitos

- PHP 8.5 o la versión compatible indicada en `composer.json`.
- Composer.
- Node.js y npm.
- SQLite o MySQL, configurado para la aplicación.

## Instalación y configuración

Clona el repositorio e instala las dependencias:

```bash
git clone https://github.com/ArnulfoMo/GamingStore.git
cd GamingStore
composer install
npm ci
```

Crea el archivo de entorno local y genera la clave de Laravel:

```bash
cp .env.example .env
php artisan key:generate
```

En Windows PowerShell, puedes crear `.env` con:

```powershell
Copy-Item .env.example .env
```

Configura la base de datos en `.env`. El ejemplo del proyecto usa SQLite; si eliges MySQL, establece `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` con los valores de tu entorno. Con SQLite, crea el archivo `database/database.sqlite` si aún no existe.

Ejecuta las migraciones y carga los datos de ejemplo:

```bash
php artisan migrate --seed
```

## Ejecución local

Inicia Laravel en una terminal:

```bash
php artisan serve
```

Inicia Vite en otra terminal:

```bash
npm run dev
```

Abre la dirección que muestra Laravel, normalmente [http://127.0.0.1:8000](http://127.0.0.1:8000). Para compilar los recursos del frontend, ejecuta `npm run build`.

## API del catálogo

Las rutas públicas del catálogo están disponibles en:

| Método | Endpoint | Descripción |
| --- | --- | --- |
| `GET` | `/api/catalogo` | Consulta el catálogo con filtros y paginación. |
| `GET` | `/api/catalogo/videojuegos` | Ruta alternativa para consultar el catálogo. |
| `GET` | `/api/catalogo/videojuegos/{productoId}` | Consulta el detalle de un producto. |

Para probar un endpoint, inicia la aplicación y envía una solicitud con el encabezado `Accept: application/json`. Por ejemplo: `http://127.0.0.1:8000/api/catalogo`.

## Migraciones y datos de ejemplo

Las migraciones y seeders del proyecto se encuentran en:

- `database/migrations/`: estructura y cambios de la base de datos.
- `database/seeders/`: datos iniciales y registros de muestra.

El seeder principal es `DatabaseSeeder`; se ejecuta con `php artisan db:seed` o junto con las migraciones usando `php artisan migrate --seed`.

## Repositorio

[github.com/ArnulfoMo/GamingStore](https://github.com/ArnulfoMo/GamingStore)
