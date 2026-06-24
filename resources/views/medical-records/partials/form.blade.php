<div>
    <label for="patient_id" class="form-label">Paciente</label>
    <select class="form-input" id="patient_id" name="patient_id" required>
        @foreach($patients as $patient)
            <option value="{{ $patient->id }}" @selected(old('patient_id', $record->patient_id ?? '') == $patient->id)>{{ $patient->listName() }}</option>
        @endforeach
    </select>
</div>
@foreach(['clinical_record'=>'Historia clínica','surgical_record'=>'Antecedentes quirúrgicos','allergic_record'=>'Alergias','consult_reason'=>'Motivo de consulta','current_disease'=>'Enfermedad actual','presumptive_diagnosis'=>'Diagnóstico presuntivo','treatment'=>'Tratamiento','medication'=>'Medicación','preops'=>'Preoperatorio','postops'=>'Postoperatorio'] as $field => $label)
    <div class="mt-4">
        <label for="{{ $field }}" class="form-label">{{ $label }}</label>
        <textarea class="form-input" id="{{ $field }}" name="{{ $field }}" rows="3">{{ old($field, $record->{$field} ?? '') }}</textarea>
    </div>
@endforeach
<div class="form-grid mt-4">
    <div>
        <label for="main_doctor" class="form-label">Médico principal</label>
        <input class="form-input" id="main_doctor" name="main_doctor" value="{{ old('main_doctor', $record->main_doctor ?? '') }}">
    </div>
    <div>
        <label for="inecod_admision_doctor" class="form-label">Médico admisión INECOD</label>
        <input class="form-input" id="inecod_admision_doctor" name="inecod_admision_doctor" value="{{ old('inecod_admision_doctor', $record->inecod_admision_doctor ?? '') }}">
    </div>
</div>
