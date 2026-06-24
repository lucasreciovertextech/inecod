@extends('layouts.public')

@section('title', 'Turno con ' . $doctor->fullName())

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $doctor->fullName() }}</h1>
        <p class="muted">
            {{ $doctor->doctorData?->specialty?->name ?? 'Consultorio' }} ·
            Paciente: <strong>{{ $patient->fullName() }}</strong> ·
            <a href="{{ route('public.booking.select') }}">Cambiar médico</a>
        </p>
    </div>
</div>

<div class="card">
    <form method="POST" action="{{ route('public.booking.store') }}" id="booking-form">
        @csrf
        <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
        <input type="hidden" name="patient_id" value="{{ $patient->id }}">
        <input type="hidden" name="appointment_date" id="appointment_date" required>
        <input type="hidden" name="appointment_start_time" id="appointment_start_time" required>
        <input type="hidden" name="appointment_end_time" id="appointment_end_time" required>

        <p class="form-section-title !mt-0">1. Elegí el día</p>
        <div id="days" class="day-grid muted">Cargando días disponibles...</div>

        <p class="form-section-title">2. Elegí el horario</p>
        <div id="slots" class="slot-grid muted">Seleccioná un día para ver los horarios.</div>

        <div class="form-group mt-4">
            <label for="comment">Comentario (opcional)</label>
            <textarea class="form-control" id="comment" name="comment">{{ old('comment') }}</textarea>
        </div>

        <button class="btn btn-primary mt-2" type="submit" id="submit-booking" disabled>
            <i class="fa-solid fa-calendar-check"></i>
            Confirmar turno
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
const daysEl = document.getElementById('days');
const slotsEl = document.getElementById('slots');
const dateInput = document.getElementById('appointment_date');
const startInput = document.getElementById('appointment_start_time');
const endInput = document.getElementById('appointment_end_time');
const submitBtn = document.getElementById('submit-booking');

function clearSlots(message = 'Seleccioná un día para ver los horarios.') {
    slotsEl.innerHTML = '';
    slotsEl.textContent = message;
    startInput.value = '';
    endInput.value = '';
    submitBtn.disabled = true;
}

function clearDaySelection() {
    document.querySelectorAll('.day-btn').forEach(btn => btn.classList.remove('selected'));
}

async function loadDays() {
    daysEl.textContent = 'Cargando días disponibles...';
    clearSlots();

    try {
        const res = await fetch(`{{ route('public.booking.days', $doctor) }}`);
        if (!res.ok) {
            throw new Error('No se pudieron cargar los días.');
        }
        const data = await res.json();
        daysEl.innerHTML = '';

        if (!data.days?.length) {
            daysEl.textContent = 'No hay días con turnos disponibles para este médico.';
            return;
        }

        data.days.forEach(day => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'day-btn';
            btn.innerHTML = `<span class="day-btn__weekday">${day.weekday}</span><span class="day-btn__date">${day.formatted}</span><span class="day-btn__count">${day.slots_count} turnos</span>`;
            btn.onclick = () => selectDay(day.date, btn);
            daysEl.appendChild(btn);
        });
    } catch (error) {
        daysEl.textContent = 'No se pudieron cargar los días disponibles. Recargá la página e intentá nuevamente.';
    }
}

async function selectDay(date, btn) {
    clearDaySelection();
    btn.classList.add('selected');
    dateInput.value = date;
    slotsEl.textContent = 'Cargando horarios...';
    startInput.value = '';
    endInput.value = '';
    submitBtn.disabled = true;

    try {
        const res = await fetch(`{{ route('public.booking.slots', $doctor) }}?date=${date}`);
        if (!res.ok) {
            throw new Error('No se pudieron cargar los horarios.');
        }
        const data = await res.json();
        slotsEl.innerHTML = '';

        if (!data.slots?.length) {
            slotsEl.textContent = 'No hay horarios disponibles para esta fecha.';
            return;
        }

        data.slots.forEach(slot => {
            const slotBtn = document.createElement('button');
            slotBtn.type = 'button';
            slotBtn.className = 'slot';
            slotBtn.textContent = `${slot.start} - ${slot.end}`;
            slotBtn.onclick = () => {
                document.querySelectorAll('.slot').forEach(s => s.classList.remove('selected'));
                slotBtn.classList.add('selected');
                startInput.value = slot.start;
                endInput.value = slot.end;
                submitBtn.disabled = false;
            };
            slotsEl.appendChild(slotBtn);
        });
    } catch (error) {
        slotsEl.textContent = 'No se pudieron cargar los horarios. Intentá con otro día.';
    }
}

loadDays();
</script>
@endpush
