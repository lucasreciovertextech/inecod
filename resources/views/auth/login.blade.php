@extends('layouts.guest')

@section('title', 'Ingresar')

@section('content')
<div class="login-layout">
    {{-- Panel marca --}}
    <aside class="login-brand-panel">
        <div>
            <div class="brand-logo-panel">
                <img
                    src="{{ asset('images/inecod-logo.png') }}"
                    alt="INECOD — Instituto Médico de Neurocirugía, Columna Vertebral y Dolor"
                    class="brand-logo-panel__img"
                    width="340"
                    height="80"
                >
            </div>
        </div>

        <div>
            <h1>Sistema de consultorios</h1>
            <p class="brand-tagline">
                Plataforma para gestionar turnos, pacientes, historias clínicas y la operación diaria del instituto.
            </p>
            <p class="brand-hint">
                Accedé con tu usuario del staff para ingresar al panel.
            </p>
            <a href="{{ route('public.booking.index') }}" class="brand-link">
                Reservar turno online (pacientes)
            </a>
        </div>

        <div class="login-brand-footer">
            <p>&copy; {{ date('Y') }} INECOD</p>
            <p class="credits">Desarrollado por Vertex Tech</p>
        </div>
    </aside>

    {{-- Formulario --}}
    <main class="login-form-panel">
        <div class="login-form-wrap">
            <div class="brand-logo-panel brand-logo-mobile">
                <img
                    src="{{ asset('images/inecod-logo.png') }}"
                    alt="INECOD"
                    class="brand-logo-panel__img"
                    width="280"
                    height="66"
                >
            </div>

            <div class="login-form-card">
                <h2>Iniciar sesión</h2>
                <p class="subtitle">Ingresá con tu correo y contraseña</p>

                @if ($errors->any())
                    <div class="login-alert" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    <div>
                        <label for="email" class="form-label">
                            <i class="fa-solid fa-envelope"></i> Correo electrónico
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-input @error('email') is-invalid @enderror"
                            autocomplete="username"
                            autofocus
                            required
                        >
                    </div>

                    <div>
                        <label for="password" class="form-label">
                            <i class="fa-solid fa-lock"></i> Contraseña
                        </label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-input @error('password') is-invalid @enderror"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                id="password-toggle"
                                class="password-toggle"
                                aria-label="Mostrar contraseña"
                                aria-pressed="false"
                                aria-controls="password"
                            >
                                <i class="fa-solid fa-eye" id="password-toggle-icon" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <label class="login-remember">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                            @checked(old('remember'))
                        >
                        Recordarme
                    </label>

                    <button type="submit" class="btn-login">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Entrar
                    </button>
                </form>
            </div>

            <p class="login-mobile-credits">Desarrollado por Vertex Tech</p>
        </div>
    </main>
</div>

<script>
    document.getElementById('password-toggle')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = document.getElementById('password-toggle-icon');
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !isHidden);
        icon.classList.toggle('fa-eye-slash', isHidden);
        this.setAttribute('aria-label', isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña');
        this.setAttribute('aria-pressed', String(isHidden));
    });
</script>
@endsection
