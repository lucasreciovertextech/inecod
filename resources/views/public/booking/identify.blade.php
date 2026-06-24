@extends('layouts.public')

@section('title', 'Reservar turno')

@section('content')
<div class="page-header">
    <div>
        <h1>Reservá tu turno</h1>
        <p class="muted">Ingresá tu DNI para comenzar</p>
    </div>
</div>

<div class="card card--narrow">
    <form method="POST" action="{{ route('public.booking.verify') }}">
        @csrf
        <div class="form-group">
            <label for="dni">DNI del paciente</label>
            <input
                class="form-control @error('dni') is-invalid @enderror"
                type="number"
                id="dni"
                name="dni"
                value="{{ old('dni') }}"
                placeholder="Ej: 30123456"
                required
                autofocus
            >
            @error('dni')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
        <button class="btn btn-primary" type="submit">
            <i class="fa-solid fa-arrow-right"></i>
            Continuar
        </button>
    </form>

    <div class="booking-note">
        <i class="fa-solid fa-circle-info"></i>
        <p>Si aún no sos paciente del instituto, comunicate con el consultorio para registrarte antes de reservar un turno online.</p>
    </div>
</div>
@endsection
