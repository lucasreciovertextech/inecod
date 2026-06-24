@php
    $user = auth()->user();
    $name = $user->fullName() ?: $user->email;
    $userInitials = collect(explode(' ', $name))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $roleLabel = $user->role?->label() ?? 'Usuario';
@endphp

<header class="admin-navbar">
    <button
        type="button"
        @click="sidebarOpen = true"
        class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-inecod-navy lg:hidden"
        aria-label="Abrir menú"
    >
        <i class="fa-solid fa-bars text-lg"></i>
    </button>

    <div class="hidden flex-1 lg:block"></div>

    <a href="{{ route('public.booking.index') }}" target="_blank" class="btn-admin-ghost mr-3 hidden sm:inline-flex">
        <i class="fa-solid fa-calendar-check"></i>
        Portal turnos
    </a>

    <div
        class="relative"
        x-data="{ userMenuOpen: false }"
        @click.outside="userMenuOpen = false"
        @keydown.escape.window="userMenuOpen = false"
    >
        <button
            type="button"
            class="flex items-center gap-2.5 rounded-lg px-1 py-1 text-left transition hover:bg-slate-100"
            @click="userMenuOpen = !userMenuOpen"
            :aria-expanded="userMenuOpen"
            aria-haspopup="true"
            aria-controls="user-menu"
        >
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-inecod-navy text-sm font-semibold text-white ring-2 ring-slate-200">
                {{ $userInitials ?: 'U' }}
            </span>
            <div class="hidden text-left sm:block">
                <p class="text-sm font-semibold leading-tight text-inecod-navy">{{ $name }}</p>
                <p class="text-xs font-medium text-slate-500">{{ $roleLabel }}</p>
            </div>
            <i
                class="fa-solid fa-chevron-down hidden text-[10px] text-inecod-black/40 transition-transform sm:inline"
                :class="userMenuOpen && 'rotate-180'"
            ></i>
        </button>

        <div
            id="user-menu"
            x-show="userMenuOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="admin-user-menu"
            role="menu"
        >
            <form method="POST" action="{{ route('logout') }}" role="none">
                @csrf
                <button type="submit" class="admin-user-menu__item admin-user-menu__item--danger w-full" role="menuitem">
                    <i class="fa-solid fa-right-from-bracket w-4"></i>
                    Salir
                </button>
            </form>
        </div>
    </div>
</header>
