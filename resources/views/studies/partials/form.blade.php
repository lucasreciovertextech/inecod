<div class="form-grid">
    <div>
        <label for="patient_id" class="form-label">Paciente</label>
        <select class="form-input" id="patient_id" name="patient_id" required>
            @foreach($patients as $patient)
                <option value="{{ $patient->id }}" @selected(old('patient_id', $study->patient_id ?? '') == $patient->id)>{{ $patient->listName() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="practice_id" class="form-label">Práctica</label>
        <select class="form-input" id="practice_id" name="practice_id">
            <option value="">—</option>
            @foreach($practices as $practice)
                <option value="{{ $practice->id }}" @selected(old('practice_id', $study->practice_id ?? '') == $practice->id)>{{ $practice->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="date" class="form-label">Fecha</label>
        <input class="form-input" type="date" id="date" name="date" value="{{ old('date', optional($study->date ?? null)->format('Y-m-d')) }}">
    </div>
    <div>
        <label for="attachment" class="form-label">Adjunto</label>
        <input class="form-input" type="file" id="attachment" name="attachment">
    </div>
</div>
<div class="mt-4">
    <label for="description" class="form-label">Descripción</label>
    <textarea class="form-input" id="description" name="description">{{ old('description', $study->description ?? '') }}</textarea>
</div>
