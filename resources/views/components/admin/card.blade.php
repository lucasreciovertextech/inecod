@props([
    'title' => null,
    'padding' => true,
])

<div {{ $attributes->merge(['class' => 'admin-card overflow-hidden']) }}>
    @if ($title)
        <div class="admin-card__head">
            <h3 class="admin-card__head-title">{{ $title }}</h3>
        </div>
    @endif
    <div @class(['p-4 sm:p-6' => $padding])>
        {{ $slot }}
    </div>
</div>
