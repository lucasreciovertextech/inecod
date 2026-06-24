@props([
    'label',
    'value',
    'icon',
    'href' => null,
])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" @endif
    {{ $attributes->merge(['class' => 'stat-card block no-underline' . ($href ? ' group' : '')]) }}
>
    <div class="flex items-center justify-between">
        <div>
            <p class="stat-card__label">{{ $label }}</p>
            <p class="stat-card__value">{{ $value }}</p>
            @if ($href)
                <p class="stat-card__link">
                    Ver módulo <i class="fa-solid fa-arrow-right ml-0.5 text-[10px]"></i>
                </p>
            @endif
        </div>
        <span class="stat-card__icon">
            <i class="{{ $icon }} text-xl"></i>
        </span>
    </div>
</{{ $tag }}>
