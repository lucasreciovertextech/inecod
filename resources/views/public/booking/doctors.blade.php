@extends('layouts.public')

@section('title', $specialty->name)

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $specialty->name }}</h1>
        <p class="muted">
            Paciente: <strong>{{ $patient->fullName() }}</strong> ·
            <a href="{{ route('public.booking.select') }}"><i class="fa-solid fa-arrow-left"></i> Volver a selección</a>
        </p>
    </div>
</div>

<div class="booking-grid booking-grid--2">
    @forelse($doctors as $doctor)
        <a class="card card--selectable" href="{{ route('public.booking.schedule', $doctor) }}">
            <span class="card__icon">
                <i class="fa-solid fa-user-doctor"></i>
            </span>
            <div>
                <h3>{{ $doctor->fullName() }}</h3>
                <p class="muted">Turnos de {{ $doctor->doctorData?->shift_time ?? 20 }} minutos</p>
            </div>
        </a>
    @empty
        <div class="card">
            <p class="muted">No hay médicos disponibles en esta especialidad.</p>
        </div>
    @endforelse
</div>
@endsection
