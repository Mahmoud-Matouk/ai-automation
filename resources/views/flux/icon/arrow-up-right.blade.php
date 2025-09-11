{{-- Credit: Lucide (https://lucide.dev) --}}

@props([
    'variant' => 'outline',
])

@php
    $classes = Flux::classes('shrink-0')->add(
        match ($variant) {
            'outline' => '[:where(&)]:size-6',
            'solid' => '[:where(&)]:size-6',
            'mini' => '[:where(&)]:size-5',
            'micro' => '[:where(&)]:size-3',
        },
    );

    $strokeWidth = match ($variant) {
        'outline' => 1.5,
        'solid' => 1.5,
        'mini' => 1.25,
        'micro' => 1.25,
    };
@endphp

<svg {{ $attributes->class($classes) }} data-flux-icon xmlns="http://www.w3.org/2000/svg" viewBox="0 0 15 14"
    fill="none" stroke="currentColor" stroke-width="{{ $strokeWidth }}" stroke-linecap="round" stroke-linejoin="round"
    aria-hidden="true" data-slot="icon">
    <path opacity="0.5"
        d="M0.970153 12.47C0.896466 12.5386 0.837364 12.6214 0.796372 12.7134C0.75538 12.8054 0.733339 12.9047 0.731562 13.0054C0.729785 13.1062 0.74831 13.2062 0.786031 13.2996C0.823752 13.393 0.879896 13.4778 0.951115 13.549C1.02233 13.6202 1.10717 13.6764 1.20056 13.7141C1.29394 13.7518 1.39397 13.7703 1.49468 13.7686C1.59538 13.7668 1.69469 13.7447 1.78669 13.7038C1.87869 13.6628 1.96149 13.6037 2.03015 13.53L0.970153 12.47ZM2.03015 13.53L14.0302 1.52997L12.9702 0.469971L0.970153 12.47L2.03015 13.53Z"
        fill="white" />
    <path d="M4.5 1H13.5V10" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />

</svg>
