<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="admin-sidebar"
>
    <a href="{{ route('dashboard') }}" class="admin-sidebar__brand">
        <span class="admin-sidebar__brand-logo">
            <img
                src="{{ asset('images/inecod-logo.png') }}"
                alt="INECOD"
                class="brand-logo-sidebar"
                width="200"
                height="48"
            >
        </span>
    </a>

    <nav class="flex-1 overflow-y-auto px-3 py-5">
        <p class="admin-sidebar__section">Principal</p>
        <ul class="space-y-1" role="menu">
            <li>
                <a href="{{ route('dashboard') }}"
                   class="nav-sidebar-link {{ request()->routeIs('dashboard') ? 'nav-sidebar-link-active' : '' }}"
                   role="menuitem">
                    <i class="fa-solid fa-gauge-high nav-icon"></i>
                    <span>Inicio</span>
                </a>
            </li>
        </ul>

        <p class="admin-sidebar__section mt-8">Módulos</p>
        <ul class="space-y-1" role="menu">
            @foreach ($menuItems as $item)
                @php
                    $children = $item['children'] ?? [];
                    $hasChildren = $children !== [];
                    $isActive = $hasChildren
                        ? collect($children)->contains(fn (array $child) => request()->routeIs($child['active']))
                        : request()->routeIs($item['active'] ?? '');
                @endphp
                <li @if ($hasChildren) x-data="{ open: @json($isActive) }" @endif>
                    @if ($hasChildren)
                        <button
                            type="button"
                            class="nav-sidebar-link w-full {{ $isActive ? 'nav-sidebar-link-active' : '' }}"
                            @click="open = !open"
                            :aria-expanded="open"
                        >
                            @if (! empty($item['icon']))
                                <i class="{{ $item['icon'] }} nav-icon"></i>
                            @else
                                <span class="nav-icon w-5"></span>
                            @endif
                            <span class="flex-1 text-left">{{ $item['label'] }}</span>
                            <i class="fa-solid fa-chevron-down ml-auto text-[10px] opacity-60 transition-transform duration-150" :class="open && 'rotate-180'"></i>
                        </button>
                        <ul
                            x-show="open"
                            x-cloak
                            class="mb-1 ml-2 mt-1 space-y-0.5 border-l border-white/20 pl-2"
                            role="menu"
                        >
                            @foreach ($children as $child)
                                <li>
                                    <a
                                        href="{{ route($child['route']) }}"
                                        class="nav-sidebar-sublink {{ request()->routeIs($child['active']) ? 'nav-sidebar-sublink-active' : '' }}"
                                        role="menuitem"
                                    >
                                        {{ $child['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <a href="{{ route($item['route']) }}"
                           class="nav-sidebar-link {{ $isActive ? 'nav-sidebar-link-active' : '' }}"
                           role="menuitem">
                            @if (! empty($item['icon']))
                                <i class="{{ $item['icon'] }} nav-icon"></i>
                            @else
                                <span class="nav-icon w-5"></span>
                            @endif
                            <span class="flex-1">{{ $item['label'] }}</span>
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
</aside>
