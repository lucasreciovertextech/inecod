@props([
    'href' => null,
    'variant' => 'edit',
    'icon' => 'fa-pen-to-square',
    'title' => '',
    'type' => 'button',
])

@php
    $classes = "btn-row-action btn-row-action--{$variant}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes.' no-underline', 'title' => $title]) }}>
        <i class="fa-solid {{ $icon }} text-xs"></i>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes, 'title' => $title]) }}>
        <i class="fa-solid {{ $icon }} text-xs"></i>
    </button>
@endif
