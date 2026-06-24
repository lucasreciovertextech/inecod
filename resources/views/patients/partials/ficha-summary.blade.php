@php
    $patient->loadMissing(['documentType', 'maritalStatus', 'medicalInsurance']);
@endphp

<x-admin.card title="Ficha del paciente" class="mb-6">
    <div class="detail-grid">
        <div class="detail-field">
            <p class="detail-field__label">Nombre completo</p>
            <p class="detail-field__value">{{ $patient->fullName() }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">DNI</p>
            <p class="detail-field__value">{{ $patient->dni ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Tipo de documento</p>
            <p class="detail-field__value">{{ $patient->documentType?->name ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Sexo</p>
            <p class="detail-field__value">{{ $patient->sex ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Fecha de nacimiento</p>
            <p class="detail-field__value">
                {{ $patient->birth_date?->format('d/m/Y') ?? '—' }}
                @if($patient->age())
                    <span class="text-inecod-black/50">({{ $patient->age() }} años)</span>
                @endif
            </p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Estado civil</p>
            <p class="detail-field__value">{{ $patient->maritalStatus?->name ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Ocupación</p>
            <p class="detail-field__value">{{ $patient->ocupation ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Obra social</p>
            <p class="detail-field__value">{{ $patient->medicalInsurance?->name ?? 'Sin obra social' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Nº afiliado</p>
            <p class="detail-field__value">{{ $patient->medical_insurance_number ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Teléfono</p>
            <p class="detail-field__value">{{ $patient->phone ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Celular</p>
            <p class="detail-field__value">{{ $patient->cell_phone ?? '—' }}</p>
        </div>
        <div class="detail-field">
            <p class="detail-field__label">Email</p>
            <p class="detail-field__value">{{ $patient->email ?? '—' }}</p>
        </div>
        <div class="detail-field sm:col-span-2">
            <p class="detail-field__label">Dirección</p>
            <p class="detail-field__value whitespace-pre-line">{{ $patient->address ?? '—' }}</p>
        </div>
    </div>
</x-admin.card>
