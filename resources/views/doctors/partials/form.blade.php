@php
    $days = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes'];
    $doctor = $doctor ?? null;
    $defaultWorkingDays = [['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '12:00']];
    $existingWorkingDays = $doctor instanceof \App\Models\User
        ? $doctor->workingDays->map(fn ($d) => [
            'day_of_week' => $d->day_of_week->value,
            'start_time' => substr((string) $d->start_time, 0, 5),
            'end_time' => substr((string) $d->end_time, 0, 5),
        ])->toArray()
        : $defaultWorkingDays;
    $workingDays = old('working_days', $existingWorkingDays);
@endphp
<div class="form-grid">
    <div>
        <label class="form-label" for="email">Email</label>
        <input class="form-input" id="email" name="email" value="{{ old('email', $doctor?->email) }}" required>
    </div>
    <div>
        <label class="form-label" for="shift_time">Duración turno (min)</label>
        <input class="form-input" id="shift_time" type="number" name="shift_time" value="{{ old('shift_time', $doctor?->doctorData?->shift_time ?? 20) }}" required>
    </div>
    <div>
        <label class="form-label" for="first_name">Nombre</label>
        <input class="form-input" id="first_name" name="first_name" value="{{ old('first_name', $doctor?->doctorData?->first_name ?? $doctor?->first_name) }}" required>
    </div>
    <div>
        <label class="form-label" for="last_name">Apellido</label>
        <input class="form-input" id="last_name" name="last_name" value="{{ old('last_name', $doctor?->doctorData?->last_name ?? $doctor?->last_name) }}" required>
    </div>
    <div>
        <label class="form-label" for="specialty_id">Especialidad</label>
        <select class="form-input" id="specialty_id" name="specialty_id">
            <option value="">—</option>
            @foreach($specialties as $specialty)
                <option value="{{ $specialty->id }}" @selected(old('specialty_id', $doctor?->doctorData?->specialty_id) == $specialty->id)>{{ $specialty->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label" for="category_id">Categoría</label>
        <select class="form-input" id="category_id" name="category_id">
            <option value="">—</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $doctor?->doctorData?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="form-label" for="phone">Teléfono</label>
        <input class="form-input" id="phone" name="phone" value="{{ old('phone', $doctor?->doctorData?->phone) }}">
    </div>
    <div>
        <label class="form-label" for="cell_phone">Celular</label>
        <input class="form-input" id="cell_phone" name="cell_phone" value="{{ old('cell_phone', $doctor?->doctorData?->cell_phone) }}">
    </div>
    <div>
        <label class="form-label" for="consult_price">Precio consulta</label>
        <input class="form-input" id="consult_price" type="number" step="0.01" name="consult_price" value="{{ old('consult_price', $doctor?->doctorData?->consult_price) }}">
    </div>
</div>

<h3 class="mt-6 text-sm font-bold uppercase tracking-wide text-inecod-navy">Horarios semanales</h3>
<div id="working-days" class="mt-4 space-y-4">
    @foreach($workingDays as $index => $day)        <div class="working-day-row rounded-lg border border-slate-300 bg-slate-50 p-3">
            <div>
                <label class="form-label">Día</label>
                <select class="form-input" name="working_days[{{ $index }}][day_of_week]">
                    @foreach($days as $value => $label)
                        <option value="{{ $value }}" @selected(($day['day_of_week'] ?? '') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Desde</label>
                <input class="form-input" type="time" name="working_days[{{ $index }}][start_time]" value="{{ $day['start_time'] ?? '' }}">
            </div>
            <div>
                <label class="form-label">Hasta</label>
                <input class="form-input" type="time" name="working_days[{{ $index }}][end_time]" value="{{ $day['end_time'] ?? '' }}">
            </div>
        </div>
    @endforeach
</div>
<button type="button" class="btn-admin-ghost mt-4" onclick="addWorkingDay()">
    <i class="fa-solid fa-plus"></i>
    Agregar día
</button>

@push('scripts')
<script>
let dayIndex = {{ count($workingDays) }};
const dayLabels = @json($days);
function addWorkingDay() {
    const wrap = document.getElementById('working-days');
    const div = document.createElement('div');
    div.className = 'working-day-row rounded-lg border border-slate-300 bg-slate-50 p-3';
    let options = '';
    Object.entries(dayLabels).forEach(([value, label]) => options += `<option value="${value}">${label}</option>`);
    div.innerHTML = `
        <div><label class="form-label">Día</label><select class="form-input" name="working_days[${dayIndex}][day_of_week]">${options}</select></div>
        <div><label class="form-label">Desde</label><input class="form-input" type="time" name="working_days[${dayIndex}][start_time]"></div>
        <div><label class="form-label">Hasta</label><input class="form-input" type="time" name="working_days[${dayIndex}][end_time]"></div>`;
    wrap.appendChild(div);
    dayIndex++;
}
</script>
@endpush
