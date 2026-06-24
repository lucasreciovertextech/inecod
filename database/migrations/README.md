# Migraciones

La base `inecod` en Laragon **ya existe** con datos del sistema Rails legado.

## Importante

- **No** ejecutar migraciones que creen tabla `users` (están en `database/migrations_optional/`).
- Solo agregar aquí migraciones **nuevas y aditivas** (columnas, índices, tablas nuevas).
- Ejecutar: `php artisan migrate`

## Baseline del esquema legado

Ver `database/schema/legacy-baseline.sql` y `database/schema/README.md`.
