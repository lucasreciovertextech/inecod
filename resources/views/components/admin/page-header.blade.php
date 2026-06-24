@props([
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'admin-page-header']) }}>
    <div>
        <h1 class="admin-page-header__title">{{ $title }}</h1>
        @if ($description)
            <p class="admin-page-header__description">{{ $description }}</p>
        @endif
    </div>
    @if (isset($actions))
        <div class="flex shrink-0 items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
