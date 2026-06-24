@php
    $fields = [
        'clinical_record' => 'Historia clínica',
        'surgical_record' => 'Antecedentes quirúrgicos',
        'allergic_record' => 'Alergias',
        'consult_reason' => 'Motivo de consulta',
        'current_disease' => 'Enfermedad actual',
        'presumptive_diagnosis' => 'Diagnóstico presuntivo',
        'treatment' => 'Tratamiento',
        'medication' => 'Medicación',
        'preops' => 'Preoperatorio',
        'postops' => 'Postoperatorio',
    ];
@endphp

@if($record->main_doctor || $record->inecod_admision_doctor)
    <div class="detail-grid mb-4 border-b border-slate-200 pb-4">
        @if($record->main_doctor)
            <div class="detail-field">
                <p class="detail-field__label">Médico principal</p>
                <p class="detail-field__value">{{ $record->main_doctor }}</p>
            </div>
        @endif
        @if($record->inecod_admision_doctor)
            <div class="detail-field">
                <p class="detail-field__label">Médico admisión INECOD</p>
                <p class="detail-field__value">{{ $record->inecod_admision_doctor }}</p>
            </div>
        @endif
    </div>
@endif

<div class="space-y-4">
    @foreach($fields as $field => $label)
        @if($record->{$field})
            <div class="detail-field">
                <p class="detail-field__label">{{ $label }}</p>
                <p class="detail-field__value whitespace-pre-line">{{ $record->{$field} }}</p>
            </div>
        @endif
    @endforeach
</div>

@if(! collect($fields)->keys()->contains(fn ($field) => filled($record->{$field})))
    <p class="text-sm text-inecod-black/50">Esta historia no tiene contenido registrado.</p>
@endif
