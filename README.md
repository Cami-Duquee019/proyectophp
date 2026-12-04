# Chiqui Nails — Gestión de citas y spa

Aplicación Laravel 11 para reservas públicas y administración de citas de manicura y pedicura. Incluye cuentas Breeze-style, roles `admin`, `recepcion` y `cliente`, calendario JSON, validación de horarios ocupados, administración de usuarios y pruebas de autorización.

## Requisitos

- PHP 8.2 o superior con extensiones PDO SQLite o PDO MySQL
- Composer 2
- Node.js 18+ y npm

## Instalación

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

En `.env`, `DB_CONNECTION=sqlite` funciona desde el inicio. Para MySQL configura `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`.

El usuario inicial es `chiqui@chiquinails.com`. Configura `CHIQUI_ADMIN_PASSWORD` en `.env` antes de sembrar; si no se define, el valor de desarrollo es `Cambiar123!`. Sustitúyelo por una contraseña propia antes de cualquier despliegue. Los enlaces de restablecimiento se escriben en el log mientras `MAIL_MAILER=log`.

El proyecto conserva Laravel 11 según el alcance solicitado. Composer reciente puede bloquear la instalación de esa rama por avisos de seguridad publicados para Laravel 11; no se desactivó dicho control. Revisa las recomendaciones oficiales de Laravel antes de instalar o desplegar.

Para desarrollo con recarga de Vite ejecuta `npm run dev` y `php artisan serve` en terminales separadas. Ejecuta las pruebas con `php artisan test`.
