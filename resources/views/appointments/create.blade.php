@extends('layouts.admin')

@section('title', 'Nuevo turno')

@section('content')
<x-admin.page-header title="Nuevo turno">
    <x-slot:actions>
        <a href="{{ route('appointments.index') }}" class="btn-admin-ghost">
            <i class="fa-solid fa-arrow-left"></i>
            Volver
        </a>
    </x-slot:actions>
</x-admin.page-header>

<x-admin.card>
    <form method="POST" action="{{ route('appointments.store') }}" id="appointment-form" class="admin-crud-form">
        @csrf
        <div class="form-grid">
            <div>
                <label for="doctor_id" class="form-label">Médico</label>
                <select class="form-input" name="doctor_id" id="doctor_id" required>
                    <option value="">Seleccionar</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected(old('doctor_id', $selectedDoctor) == $doctor->id)>
                            {{ $doctor->listName() }} ({{ $doctor->doctorData?->specialty?->name ?? 'Sin especialidad' }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="schedule-section" class="mt-6 hidden">
            <div class="form-grid max-w-xl">
                <div>
                    <label for="day_select" class="form-label">Fecha</label>
                    <select class="form-input" id="day_select" disabled>
                        <option value="">Seleccioná un médico primero</option>
                    </select>
                    <input type="hidden" name="appointment_date" id="appointment_date" value="{{ old('appointment_date') }}">
                    <p id="days-status" class="form-hint hidden"></p>
                </div>
            </div>

            <p class="form-label mt-4">Horario</p>
            <div id="slots" class="slot-grid text-sm text-slate-500">Seleccioná un día para ver los horarios.</div>
            <input type="hidden" name="appointment_start_time" id="appointment_start_time" value="{{ old('appointment_start_time') }}">
            <input type="hidden" name="appointment_end_time" id="appointment_end_time" value="{{ old('appointment_end_time') }}">

            <div id="sobreturno-panel" class="mt-4 hidden rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <input type="checkbox" name="over_appointment" id="over_appointment" value="1" @checked(old('over_appointment'))>
                    Sobreturno (horario manual)
                </label>
                <p class="mt-1 text-xs text-slate-500">Usá esta opción para agendar fuera de los turnos libres, dentro del horario de atención del médico.</p>
                <div id="sobreturno-times" class="form-grid mt-4 hidden">
                    <div>
                        <label for="sobreturno_start" class="form-label">Desde</label>
                        <input class="form-input" type="time" id="sobreturno_start" value="{{ old('appointment_start_time') }}">
                    </div>
                    <div>
                        <label for="sobreturno_end" class="form-label">Hasta</label>
                        <input class="form-input" type="time" id="sobreturno_end" value="{{ old('appointment_end_time') }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <label for="patient_id" class="form-label">Paciente existente</label>
            <select class="form-input" name="patient_id" id="patient_id">
                <option value="">Nuevo paciente</option>
                @foreach($patients as $patient)
                    <option value="{{ $patient->id }}" @selected(old('patient_id', $selectedPatient) == $patient->id)>
                        {{ $patient->listName() }} (DNI {{ $patient->dni }})
                    </option>
                @endforeach
            </select>
        </div>

        <div id="new-patient-fields" class="form-grid mt-4 @if(old('patient_id', $selectedPatient)) hidden @endif">
            <div>
                <label class="form-label" for="dni">DNI</label>
                <input class="form-input" id="dni" name="dni" value="{{ old('dni') }}">
            </div>
            <div>
                <label class="form-label" for="first_name">Nombre</label>
                <input class="form-input" id="first_name" name="first_name" value="{{ old('first_name') }}">
            </div>
            <div>
                <label class="form-label" for="last_name">Apellido</label>
                <input class="form-input" id="last_name" name="last_name" value="{{ old('last_name') }}">
            </div>
            <div>
                <label class="form-label" for="phone">Teléfono</label>
                <input class="form-input" id="phone" name="phone" value="{{ old('phone') }}">
            </div>
            <div>
                <label class="form-label" for="email">Email</label>
                <input class="form-input" type="email" id="email" name="email" value="{{ old('email') }}">
            </div>
            <div>
                <label class="form-label" for="medical_insurance_id">Obra social</label>
                <select class="form-input" id="medical_insurance_id" name="medical_insurance_id">
                    <option value="">—</option>
                    @foreach($medicalInsurances as $insurance)
                        <option value="{{ $insurance->id }}">{{ $insurance->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="particular" value="1">
                Particular
            </label>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-admin" id="submit-btn" disabled>
                <i class="fa-solid fa-check"></i>
                Reservar turno
            </button>
        </div>
    </form>
</x-admin.card>
@endsection

@push('scripts')
<script>
const doctorSelect = document.getElementById('doctor_id');
const scheduleSection = document.getElementById('schedule-section');
const daySelect = document.getElementById('day_select');
const daysStatus = document.getElementById('days-status');
const slotsEl = document.getElementById('slots');
const dateInput = document.getElementById('appointment_date');
const startInput = document.getElementById('appointment_start_time');
const endInput = document.getElementById('appointment_end_time');
const sobreturnoPanel = document.getElementById('sobreturno-panel');
const sobreturnoCheckbox = document.getElementById('over_appointment');
const sobreturnoTimes = document.getElementById('sobreturno-times');
const sobreturnoStart = document.getElementById('sobreturno_start');
const sobreturnoEnd = document.getElementById('sobreturno_end');
const submitBtn = document.getElementById('submit-btn');
const patientSelect = document.getElementById('patient_id');
const newPatientFields = document.getElementById('new-patient-fields');

let shiftMinutes = 30;
let workingHours = null;

function updateSubmitState() {
    const hasDate = Boolean(dateInput.value);
    const hasTimes = Boolean(startInput.value && endInput.value);
    submitBtn.disabled = !(hasDate && hasTimes);
}

function clearSlotSelection() {
    document.querySelectorAll('.slot').forEach(s => s.classList.remove('selected'));
}

function setDaysStatus(message = '') {
    if (!message) {
        daysStatus.textContent = '';
        daysStatus.classList.add('hidden');
        return;
    }
    daysStatus.textContent = message;
    daysStatus.classList.remove('hidden');
}

function resetDaySelect(message, disabled = true) {
    daySelect.innerHTML = `<option value="">${message}</option>`;
    daySelect.value = '';
    daySelect.disabled = disabled;
}

function clearSchedule() {
    dateInput.value = '';
    startInput.value = '';
    endInput.value = '';
    resetDaySelect('Seleccioná un médico primero');
    setDaysStatus();
    slotsEl.textContent = 'Seleccioná una fecha para ver los horarios.';
    sobreturnoPanel.classList.add('hidden');
    sobreturnoTimes.classList.add('hidden');
    sobreturnoCheckbox.checked = false;
    workingHours = null;
    updateSubmitState();
}

function setSobreturnoMode(enabled) {
    if (enabled) {
        clearSlotSelection();
        sobreturnoTimes.classList.remove('hidden');
        if (workingHours && !sobreturnoStart.value) {
            sobreturnoStart.value = workingHours.start;
            sobreturnoEnd.value = addMinutes(workingHours.start, shiftMinutes);
        }
        syncSobreturnoTimes();
    } else {
        sobreturnoTimes.classList.add('hidden');
        if (!document.querySelector('.slot.selected')) {
            startInput.value = '';
            endInput.value = '';
        }
    }
    updateSubmitState();
}

function addMinutes(time, minutes) {
    const [h, m] = time.split(':').map(Number);
    const total = h * 60 + m + minutes;
    const nh = Math.floor(total / 60) % 24;
    const nm = total % 60;
    return `${String(nh).padStart(2, '0')}:${String(nm).padStart(2, '0')}`;
}

function syncSobreturnoTimes() {
    if (!sobreturnoCheckbox.checked) {
        return;
    }
    startInput.value = sobreturnoStart.value;
    endInput.value = sobreturnoEnd.value;
    updateSubmitState();
}

function togglePatientFields() {
    const hasPatient = Boolean(patientSelect.value);

    newPatientFields.classList.toggle('hidden', hasPatient);
    newPatientFields.querySelectorAll('input, select, textarea').forEach((field) => {
        field.disabled = hasPatient;
    });
}

async function loadDays() {
    const doctorId = doctorSelect.value;
    const restoreDate = dateInput.value;
    const restoreStart = startInput.value;
    const restoreEnd = endInput.value;
    const restoreOver = sobreturnoCheckbox.checked;

    if (!doctorId) {
        scheduleSection.classList.add('hidden');
        clearSchedule();
        return;
    }

    scheduleSection.classList.remove('hidden');
    resetDaySelect('Cargando fechas...');
    setDaysStatus();
    slotsEl.textContent = 'Seleccioná una fecha para ver los horarios.';
    sobreturnoPanel.classList.add('hidden');

    try {
        const res = await fetch(`{{ route('appointments.days') }}?doctor_id=${doctorId}`);
        if (!res.ok) {
            throw new Error('No se pudieron cargar los días.');
        }
        const data = await res.json();

        if (!data.days?.length) {
            resetDaySelect('Sin fechas disponibles');
            setDaysStatus('Este médico no tiene días de atención configurados.');
            return;
        }

        daySelect.innerHTML = '<option value="">Seleccionar fecha</option>';
        data.days.forEach(day => {
            const option = document.createElement('option');
            option.value = day.date;
            const countLabel = day.slots_count === 1 ? '1 turno libre' : `${day.slots_count} turnos libres`;
            option.textContent = `${day.weekday} ${day.formatted} (${countLabel})`;
            daySelect.appendChild(option);
        });
        daySelect.disabled = false;

        let restored = false;

        if (restoreDate) {
            const hasDate = data.days.some(day => day.date === restoreDate);
            if (hasDate) {
                restored = true;
                daySelect.value = restoreDate;
                await selectDay(restoreDate, {
                    start: restoreStart,
                    end: restoreEnd,
                    over_appointment: restoreOver,
                });
            }
        }

        if (restoreDate && !restored) {
            dateInput.value = '';
            startInput.value = '';
            endInput.value = '';
            updateSubmitState();
        }
    } catch (error) {
        resetDaySelect('Error al cargar fechas');
        setDaysStatus('No se pudieron cargar las fechas. Intentá nuevamente.');
    }
}

async function selectDay(date, restore = null) {
    dateInput.value = date;
    slotsEl.textContent = 'Cargando horarios...';

    if (!restore) {
        startInput.value = '';
        endInput.value = '';
        sobreturnoCheckbox.checked = false;
        sobreturnoTimes.classList.add('hidden');
    }

    updateSubmitState();

    try {
        const res = await fetch(`{{ route('appointments.slots') }}?doctor_id=${doctorSelect.value}&date=${date}`);
        if (!res.ok) {
            throw new Error('No se pudieron cargar los horarios.');
        }
        const data = await res.json();
        shiftMinutes = data.shift_minutes ?? 30;
        workingHours = data.working_hours ?? null;
        slotsEl.innerHTML = '';
        sobreturnoPanel.classList.remove('hidden');

        if (!data.slots?.length) {
            slotsEl.textContent = 'No hay turnos libres para esta fecha.';
            sobreturnoCheckbox.checked = true;
            setSobreturnoMode(true);
            return;
        }

        const restoreStart = restore?.start ?? '';
        const restoreEnd = restore?.end ?? '';

        data.slots.forEach(slot => {
            const slotBtn = document.createElement('button');
            slotBtn.type = 'button';
            slotBtn.className = 'slot';
            slotBtn.textContent = `${slot.start} - ${slot.end}`;
            slotBtn.onclick = () => {
                sobreturnoCheckbox.checked = false;
                setSobreturnoMode(false);
                clearSlotSelection();
                slotBtn.classList.add('selected');
                startInput.value = slot.start;
                endInput.value = slot.end;
                updateSubmitState();
            };
            slotsEl.appendChild(slotBtn);

            if (!restore?.over_appointment && restoreStart === slot.start && restoreEnd === slot.end) {
                slotBtn.classList.add('selected');
                startInput.value = slot.start;
                endInput.value = slot.end;
            }
        });

        if (restore?.over_appointment) {
            sobreturnoCheckbox.checked = true;
            sobreturnoStart.value = restoreStart;
            sobreturnoEnd.value = restoreEnd;
            setSobreturnoMode(true);
        } else if (restoreStart && restoreEnd) {
            startInput.value = restoreStart;
            endInput.value = restoreEnd;
            updateSubmitState();
        } else {
            updateSubmitState();
        }
    } catch (error) {
        slotsEl.textContent = 'No se pudieron cargar los horarios. Intentá con otra fecha.';
    }
}

doctorSelect.addEventListener('change', loadDays);
daySelect.addEventListener('change', () => {
    if (daySelect.value) {
        selectDay(daySelect.value);
    } else {
        dateInput.value = '';
        startInput.value = '';
        endInput.value = '';
        slotsEl.textContent = 'Seleccioná una fecha para ver los horarios.';
        sobreturnoPanel.classList.add('hidden');
        updateSubmitState();
    }
});
patientSelect.addEventListener('change', togglePatientFields);
sobreturnoCheckbox.addEventListener('change', () => setSobreturnoMode(sobreturnoCheckbox.checked));
sobreturnoStart.addEventListener('change', () => {
    if (sobreturnoStart.value && !sobreturnoEnd.value) {
        sobreturnoEnd.value = addMinutes(sobreturnoStart.value, shiftMinutes);
    }
    syncSobreturnoTimes();
});
sobreturnoEnd.addEventListener('change', syncSobreturnoTimes);

if (doctorSelect.value) {
    loadDays();
}

togglePatientFields();
</script>
@endpush
