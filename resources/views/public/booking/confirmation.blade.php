@extends('layouts.public')

@section('title', 'Turno confirmado')

@section('content')
<div class="confirmation-card">
    <div class="confirmation-card__icon">
        <i class="fa-solid fa-circle-check"></i>
    </div>
    <h1>Turno confirmado</h1>
    <p>Gracias, {{ $appointment->patient?->fullName() }}.</p>

    <div class="confirmation-card__details">
        <p><strong>Fecha:</strong> {{ $appointment->appointment_date?->format('d/m/Y') }}</p>
        <p><strong>Hora:</strong> {{ $appointment->appointment_start_time }} - {{ $appointment->appointment_end_time }}</p>
        <p><strong>Médico:</strong> {{ $appointment->doctor?->fullName() }}</p>
    </div>

    <a class="btn btn-primary" href="{{ route('public.booking.index') }}">
        <i class="fa-solid fa-plus"></i>
        Reservar otro turno
    </a>
</div>
@endsection
