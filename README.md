<div align="center">

<img src="docs/readme/pixel-banner.svg" alt="Gaming Store - Level up your setup" width="100%">

### Una tienda online para encontrar tu siguiente partida

Videojuegos, consolas, accesorios y productos digitales en un solo lugar.

[Explorar el proyecto](#-sobre-el-proyecto) · [Funciones](#-funciones) · [Instalación](#-instalación)

![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?style=for-the-badge&logo=javascript&logoColor=222)

</div>

---

## ▸ Sobre el proyecto

**Gaming Store** es una tienda en línea desarrollada como proyecto académico para la asignatura de Programación Web. Permite explorar un catálogo de videojuegos y productos gaming, consultar sus variantes y gestionar el contenido desde un panel administrativo.

## ▸ Funciones

- Catálogo de videojuegos, consolas y accesorios.
- Búsqueda con alias y filtros de plataforma, género, formato, clasificación ESRB, ofertas y novedades.
- Detalle de producto con variantes, precios y disponibilidad.
- Promociones aplicadas al precio de las variantes.
- Registro, inicio de sesión, perfil y direcciones.
- Panel de administración para gestionar usuarios, roles, catálogo y operaciones.
- API JSON del catálogo para cargar y filtrar resultados con Fetch.

## ▸ Tecnologías

| Área | Tecnologías |
| --- | --- |
| Backend | PHP 8.5, Laravel 13, Laravel Sanctum |
| Base de datos | MySQL 8 (configurable desde `.env`) |
| Interfaz | Blade, HTML, CSS, Tailwind CSS 4, Bootstrap 5 y JavaScript ES6+ |
| Herramientas | Composer, Node.js, npm y Vite |

## ▸ Instalación

### Requisitos

- PHP 8.5 o compatible con `composer.json`.
- Composer.
- Node.js y npm.
- MySQL 8, o el motor configurado en el archivo `.env`.

### Preparar el proyecto

```bash
git clone <URL_DEL_REPOSITORIO>
cd GamingStore
composer install
npm install
```

Copia `.env.example` a `.env` (en PowerShell usa `Copy-Item .env.example .env`) y genera la clave de la aplicación:

```bash
php artisan key:generate
```

Configura en `.env` la conexión de base de datos. Para MySQL, completa `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`. Luego crea las tablas y carga los datos de ejemplo:

```bash
php artisan migrate --seed
```

### Ejecutar en desarrollo

Abre dos terminales en la carpeta del proyecto:

```bash
php artisan serve
```

```bash
npm run dev
```

Abre la dirección local que indica Laravel, normalmente `http://127.0.0.1:8000`.

## ▸ API del catálogo

| Método | Endpoint | Descripción |
| --- | --- | --- |
| `GET` | `/api/catalogo` | Catálogo general con filtros y paginación. |
| `GET` | `/api/catalogo/videojuegos` | Alias compatible para consultar el catálogo. |
| `GET` | `/api/catalogo/videojuegos/{productoId}` | Detalle de un videojuego. |

Para probar la API, inicia Laravel y solicita `http://127.0.0.1:8000/api/catalogo` desde Postman con el encabezado `Accept: application/json`.

## ▸ Equipo

Proyecto desarrollado por cinco integrantes para la asignatura de Programación Web.

## ▸ Estado

En desarrollo.

<div align="center">

<sub>GAME OVER? NAH. INSERT COIN AND TRY AGAIN.</sub>

</div>
