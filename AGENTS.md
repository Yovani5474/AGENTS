# SENATI Digital

Sistema de gestión de estudiantes SENATI (digitalización de la "Ficha de Datos SENATI"). Backend PHP 8.1+ con MySQL/MariaDB, frontend en `frontend/` (JS), documentación en `docs/` y `readme.md` / `readme-admin.md`.

## Stack

- PHP >= 8.1, PDO/MySQL, Composer (autoload PSR-4: `App\` → `src/`, `Config\` → `config/`)
- Librerías: phpdotenv, phpmailer, twilio/sdk, firebase/php-jwt (ver `composer.json`)
- Sin framework: enrutado propio en `src/Routes`, vistas en `src/Views`, controladores en `src/Controllers`

## Comandos

```bash
composer install                 # dependencias
php -S localhost:8000 -t public  # servidor de desarrollo
# login inicial: admin / password
```

## Estructura

- `src/` — código PHP principal (Controllers, Models, Views, Services, Routes, Middleware, Helpers)
- `config/` — `app.php`, `database.php`
- `database/` — `schema/`, `seeds/`, `migrations/`
- `public/` — punto de entrada `index.php` y assets
- `frontend/` — frontend JS (components, pages, services, styles)
- `backend/` — código backend adicional (src, tests)
- `storage/` — logs, cache, sesiones, uploads (ignorado por git)
- `docs/` — documentación del proyecto
- `lg-tv/` — script Python para control de TV LG (`lg_tv.py`)

## Convenciones

- Responder y documentar en español.
- `.env` contiene credenciales reales: nunca commitearlo ni exponer sus valores.
- `orca/` es un repositorio git independiente (clone de Orca Editor): no tocar desde este repo.
- No commitear `vendor/`, `storage/` generado, `*.sql` de respaldo ni `documents/` (ver `.gitignore`).

## Aprendizajes

Esta sección la actualiza el agente con lo aprendido en cada sesión: decisiones de diseño, bugs resueltos, comandos útiles, preferencias del usuario.
