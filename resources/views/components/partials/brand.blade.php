@props(['size' => null])

@php
    $size = match ($size) {
        'lg' => 'text-2xl md:text-4xl',
        'xl' => 'text-4xl md:text-6xl',
        default => 'text-lg md:text-2xl',
    };
@endphp

<div class="pt-1.5  {{ $size }} flex items-center gap-1.5 font-bold" dir="ltr">
    <p>
        <span class="text-primary">AI</span>
        <span class="text-brand">Conic</span>
    </p>
</div>
