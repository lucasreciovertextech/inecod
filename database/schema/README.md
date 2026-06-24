# Esquema legado — base `inecod` (Laragon)

| Campo | Valor |
|-------|--------|
| Base en Laragon | `inecod` |
| Motor | MySQL 8.4 |
| Tablas | 17 + auxiliares Rails |
| Dump estructura | `legacy-baseline.sql` (solo DDL, sin datos) |
| Origen | App Ruby on Rails (~2011) |

## Tablas y modelos Eloquent

| Tabla | Modelo | PK | Notas |
|-------|--------|-----|--------|
| `users` | `App\Models\User` | `id` | Staff: Authlogic, STI `type=Doctor` |
| `doctor_data` | `App\Models\DoctorData` | `id` | Perfil del médico |
| `working_days` | `App\Models\WorkingDay` | `id` | Horarios semanales |
| `patients` | `App\Models\Patient` | `id` | Pacientes |
| `appointments` | `App\Models\Appointment` | `id` | Turnos; `is_legacy` agregado por migración |
| `records` | `App\Models\MedicalRecord` | `id` | Historia clínica |
| `studies` | `App\Models\Study` | `id` | Estudios/prácticas |
| `surgeries` | `App\Models\Surgery` | `id` | Cirugías |
| `attachments` | `App\Models\Attachment` | `id` | Polimórfico (Paperclip) |
| `specialties` | `App\Models\Specialty` | `id` | Catálogo |
| `categories` | `App\Models\Category` | `id` | Nivel tarifario A/B/C/PARTICULAR |
| `practices` | `App\Models\Practice` | `id` | Prácticas médicas |
| `medical_insurances` | `App\Models\MedicalInsurance` | `id` | Obras sociales |
| `document_types` | `App\Models\DocumentType` | `id` | Tipos de documento |
| `marital_statuses` | `App\Models\MaritalStatus` | `id` | Estados civiles |
| `documents` | `App\Models\Document` | `id` | Documentos internos |
| `schema_migrations` | — | `version` | Rails (no tocar) |
| `sessions` | — | `id` | Rails (no usar en Laravel) |

## Relaciones lógicas

```
users (type=Doctor) ──1:1── doctor_data ──► specialty, category
users ──1:N── working_days
users ──1:N── appointments (doctor_id)

patients ──1:N── appointments, records, studies, surgeries
patients ──► document_type, marital_status, medical_insurance

appointments ──► doctor, patient, medical_insurance, practice
studies ──► patient, practice ──morph── attachments
```

## Convenciones de negocio

- `appointment_kind`: `C` = consulta, `P` = práctica
- `particular`: `1` = particular, `0` = obra social
- `shift_time` en `doctor_data`: duración del turno en minutos
- `day_of_week` en `working_days`: 1 = lunes … 5 = viernes (Rails)
- `users.role`: `1` = admin, `3` = secretaría, `4` = médico
- Turnos nuevos: `is_legacy = 0`, `patient_id` obligatorio
- Turnos históricos: `is_legacy = 1` (solo lectura)

## Reglas para desarrolladores

1. **No** ejecutar migraciones default de Laravel que creen `users`.
2. Cambios de esquema: solo migraciones **aditivas** en `database/migrations/`.
3. Re-exportar `legacy-baseline.sql` tras cambios DDL acordados.
4. Sesiones Laravel: `SESSION_DRIVER=file` (tabla `sessions` es de Rails).
