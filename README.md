# INECOD — Sistema de consultorios (Laravel 11)

Sistema conectado a la base de datos legada `inecod` (Rails).

## Requisitos

- PHP 8.3+
- MySQL 8.4 (Laragon)
- Composer, Node.js

## Configuración

```bash
cp .env.example .env   # ya configurado para DB inecod
php artisan migrate      # solo migraciones aditivas
npm install && npm run build
php artisan serve
```

# Laragon (subcarpeta)

Accedé por: **http://localhost/inecod/login**

No uses `/inecod/public/login` en el navegador; el sistema redirige las rutas a la raíz del proyecto.

Variables en `.env` para esta URL:

```
APP_URL=http://localhost/inecod
ASSET_URL=http://localhost/inecod/public
SESSION_PATH=/inecod
```

## Acceso staff

- URL: `/login`
- Usuario admin de prueba: `admin@backing-online.com` / `admin123` (configurado con `php artisan inecod:set-password`)

Para restablecer la contraseña de cualquier usuario:

```bash
php artisan inecod:set-password email@ejemplo.com nueva-clave
```

## Estructura

- `database/schema/` — baseline DDL y documentación del esquema legado
- `database/migrations_optional/` — migraciones Laravel default (no ejecutar sobre `users`)
- `app/Models/` — modelos Eloquent mapeados a tablas legadas
- `app/Services/AppointmentAvailabilityService.php` — cálculo de horarios libres
- `app/Actions/CreateAppointmentAction.php` — reserva de turnos (`is_legacy = 0`)

## Turnos

Los ~173K turnos históricos tienen `is_legacy = 1`. Los nuevos turnos (web/admin) usan `is_legacy = 0` y requieren `patient_id`.
