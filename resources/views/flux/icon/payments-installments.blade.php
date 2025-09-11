{{-- Credit: Custom SVG for Installments --}}

@props([
    'variant' => 'outline',
])

@php
$classes = Flux::classes('shrink-0')
    ->add(match($variant) {
        'outline' => '[:where(&)]:size-6',
        'solid' => '[:where(&)]:size-6',
        'mini' => '[:where(&)]:size-5',
        'micro' => '[:where(&)]:size-4',
    });

$strokeWidth = match ($variant) {
    'outline' => 1.50,
    'solid' => 1.50,
    'mini' => 1.25,
    'micro' => 1.25,
};
@endphp

<svg
    {{ $attributes->class($classes) }}
    data-flux-icon
    xmlns="http://www.w3.org/2000/svg"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="{{ $strokeWidth }}"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    data-slot="icon"
>
  <!-- Installments simplified -->
  <path d="M2 7h18" />
  <path d="M6 11h10" />
  <path d="M8 15h6" />
  <path d="M10 19h2" />
  <path d="M5 3v19a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3" />
</svg>
