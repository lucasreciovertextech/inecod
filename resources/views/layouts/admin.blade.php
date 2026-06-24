<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') — INECOD</title>
    <link rel="icon" href="{{ asset('images/inecod-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    @stack('styles')
</head>
<body class="admin-shell" x-data="{ sidebarOpen: false }">
    @include('layouts.partials.sidebar')

    <div class="flex min-h-screen flex-col lg:ml-64">
        @include('layouts.partials.navbar')

        <main class="admin-main">
            @if (session('success'))
                <div class="alert-success" role="alert">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-warning" role="alert">
                    <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-warning" role="alert">
                    <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        @include('layouts.partials.footer')
    </div>

    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-inecod-navy/60 lg:hidden"
        style="display: none;"
    ></div>

    @stack('scripts')
</body>
</html>
