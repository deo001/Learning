@props(['title', 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'd-flex justify-content-between align-items-center mb-4']) }}>
    <div>
        <h2 class="text-dark-emphasis m-0 mb-1">{{ $title }}</h2>
        @if ($subtitle)
            <p class="text-muted">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
