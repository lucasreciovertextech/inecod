<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'INECOD') — Reserva de turnos</title>
    <link rel="icon" href="{{ asset('images/inecod-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/public.css'])
    @stack('styles')
</head>
<body class="public-shell">
<header class="public-header">
    <div class="public-header__inner">
        <a href="{{ route('public.booking.index') }}" class="public-header__brand">
            <img
                src="{{ asset('images/inecod-logo.png') }}"
                alt="INECOD"
                class="public-header__logo"
                width="160"
                height="40"
            >
            <span class="public-header__title">Reserva de turnos online</span>
        </a>
        <a href="{{ route('login') }}" class="public-header__link">
            <i class="fa-solid fa-lock"></i>
            Acceso staff
        </a>
    </div>
</header>

<main class="public-wrap">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any() && ! request()->routeIs('public.booking.index'))
        <div class="alert alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>

<footer class="public-footer">
    <p>&copy; {{ date('Y') }} INECOD — Instituto Médico de Neurocirugía</p>
</footer>

@stack('scripts')
</body>
</html>
