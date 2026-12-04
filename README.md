# Chiqui Nails — Gestión de citas y spa

Aplicación Laravel 12 para reservas públicas y administración de citas de manicura y pedicura. Incluye cuentas Breeze-style, roles `admin`, `recepcion` y `cliente`, calendario JSON, validación de horarios ocupados, administración de usuarios y pruebas de autorización.

## Requisitos

- PHP 8.2 o superior con extensiones PDO SQLite o PDO MySQL
- Composer 2
- Node.js 18+ y npm
- XAMPP con MySQL habilitado (si se usará la base MySQL)

## Base de datos con XAMPP

1. Inicia el servicio **MySQL** desde el panel de XAMPP.
2. Abre phpMyAdmin en `http://localhost/phpmyadmin` y crea una base de datos llamada `chiqui_nails` con cotejamiento `utf8mb4_unicode_ci`. También puedes crearla desde MySQL:

   ```sql
   CREATE DATABASE chiqui_nails
       CHARACTER SET utf8mb4
       COLLATE utf8mb4_unicode_ci;
   ```

3. Copia `.env.example` como `.env`. La configuración incluida usa `127.0.0.1:3306`, base `chiqui_nails`, usuario `root` y contraseña vacía, que son los valores habituales de XAMPP. Si tu instalación tiene otra contraseña o puerto, actualiza `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en `.env`.

## Instalación

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Las migraciones crean las tablas `users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `citas` y `migrations`. El seeder crea la cuenta administradora y 12 citas de ejemplo. Para una base SQLite alternativa, configura `DB_CONNECTION=sqlite` y `DB_DATABASE=database/database.sqlite` en `.env`, crea ese archivo antes de migrar y sigue los mismos comandos de Artisan.

## Confirmaciones, recordatorios y resumen semanal

Al agendar una cita se requiere el correo electrónico de la clienta. La reserva queda pendiente; al cambiarla a **confirmada** desde la administración, se envía el correo de confirmación. Las citas confirmadas reciben un recordatorio por correo una sola vez, dentro de las 24 horas previas a su inicio.

Para enviar correos reales configura en `.env` `MAIL_MAILER=smtp` y los valores `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION` y `MAIL_FROM_ADDRESS` proporcionados por tu servicio de correo. No publiques ni compartas esas credenciales. Mientras `MAIL_MAILER=log`, los mensajes se escriben en `storage/logs/laravel.log` y no se entregan a la clienta.

En desarrollo, deja `php artisan schedule:work` ejecutándose en otra terminal para que el recordatorio se revise cada minuto. En producción, configura el programador de tareas del sistema para ejecutar `php artisan schedule:run` cada minuto. Ejecuta `php artisan migrate` después de actualizar el proyecto para añadir el registro del envío del recordatorio.

El dashboard del perfil administrador muestra, de lunes a domingo, el número de citas pendientes, confirmadas y completadas para cada servicio. Las citas canceladas no se incluyen.

El usuario inicial es `chiqui@chiquinails.com`. Configura `CHIQUI_ADMIN_PASSWORD` en `.env` antes de sembrar; si no se define, el valor de desarrollo es `Cambiar123!`. Sustitúyelo por una contraseña propia antes de cualquier despliegue. Los enlaces de restablecimiento se escriben en el log mientras `MAIL_MAILER=log`.

Para desarrollo con recarga de Vite ejecuta `npm run dev` y `php artisan serve` en terminales separadas. Ejecuta las pruebas con `php artisan test`.
