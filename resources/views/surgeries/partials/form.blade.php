<div>
    <label for="patient_id" class="form-label">Paciente</label>
    <select class="form-input" id="patient_id" name="patient_id" required>
        @foreach($patients as $patient)
            <option value="{{ $patient->id }}" @selected(old('patient_id', $surgery->patient_id ?? '') == $patient->id)>{{ $patient->listName() }}</option>
        @endforeach
    </select>
</div>
<div class="mt-4">
    <label for="surgery_date" class="form-label">Fecha cirugía</label>
    <input class="form-input" type="date" id="surgery_date" name="surgery_date" value="{{ old('surgery_date', optional($surgery->surgery_date ?? null)->format('Y-m-d')) }}">
</div>
@foreach(['preop_diagnosis'=>'Diagnóstico preoperatorio','protocol'=>'Protocolo','postop_complications'=>'Complicaciones postoperatorias','complications'=>'Complicaciones','evolution'=>'Evolución'] as $field => $label)
    <div class="mt-4">
        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
        <textarea class="form-input" id="{{ $field }}" name="{{ $field }}">{{ old($field, $surgery->{$field} ?? '') }}</textarea>
    </div>
@endforeach
