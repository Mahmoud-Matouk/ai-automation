{{-- Credit: Custom SVG for Apple Pay --}}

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
  <!-- Apple logo simplified -->
  <path d="M9 7c-3 0-4 3-4 5.5 0 3 2 7.5 4 7.5 1 0 2-1 3-1s2 1 3 1c2 0 4-4.5 4-7.5 0-3-3-3-3-3s0-3-3-3c-1 0-2 .5-2 1" />
  <path d="M12 4c0-1 .5-2 2.5-2 .5 0 1.5 0 2 1" />
</svg>
