@extends('layouts.public')

@section('title', 'Elegir turno')

@section('content')
<div class="page-header">
    <div>
        <h1>Elegí cómo reservar</h1>
        <p class="muted">
            Paciente: <strong>{{ $patient->fullName() }}</strong> · DNI {{ $patient->dni }}
            · <a href="{{ route('public.booking.index') }}">Cambiar DNI</a>
        </p>
    </div>
</div>

<div class="booking-section">
    <h2 class="booking-section__title">
        <i class="fa-solid fa-stethoscope"></i>
        Por especialidad
    </h2>
    <div class="booking-grid booking-grid--3">
        @foreach($specialties as $specialty)
            <a class="card card--selectable" href="{{ route('public.booking.doctors', $specialty) }}">
                <span class="card__icon">
                    <i class="fa-solid fa-stethoscope"></i>
                </span>
                <div>
                    <h3>{{ $specialty->name }}</h3>
                    <p class="muted">Ver médicos de esta especialidad</p>
                </div>
            </a>
        @endforeach
    </div>
</div>

<div class="booking-section">
    <h2 class="booking-section__title">
        <i class="fa-solid fa-user-doctor"></i>
        Buscar por médico
    </h2>

    <form method="GET" action="{{ route('public.booking.select') }}" class="booking-search">
        <input
            class="form-control"
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Nombre o apellido del médico"
        >
        <button class="btn btn-primary" type="submit">
            <i class="fa-solid fa-magnifying-glass"></i>
            Buscar
        </button>
    </form>

    <div class="booking-grid booking-grid--2 mt-4">
        @forelse($doctors as $doctor)
            <a class="card card--selectable" href="{{ route('public.booking.schedule', $doctor) }}">
                <span class="card__icon">
                    <i class="fa-solid fa-user-doctor"></i>
                </span>
                <div>
                    <h3>{{ $doctor->fullName() }}</h3>
                    <p class="muted">{{ $doctor->doctorData?->specialty?->name ?? 'Consultorio' }}</p>
                </div>
            </a>
        @empty
            <div class="card">
                <p class="muted">No encontramos médicos con ese criterio de búsqueda.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
