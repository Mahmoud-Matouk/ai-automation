@props([
    'label' => __('web.action.start-now'),
    'href' => null,
    'target' => '',
    'icon' => 'arrow-up-right',
    'class' => '',
    'primary' => true,
])

@php
    $href = $href ?? route('home');
    $buttonClass = $primary
        ? "relative text-base font-medium px-7 py-3.5 bg-white/5 backdrop-blur-md border border-white/20 text-white rounded-lg shadow-[0_0_40px_rgba(255,255,255,0.15)] hover:shadow-[0_0_60px_rgba(255,255,255,0.25)] transition-all duration-300 before:absolute before:-inset-1 before:bg-gradient-to-r before:from-white/20 before:via-white/10 before:to-white/20 before:rounded-lg before:blur-sm before:opacity-50 before:-z-10 {$class}"
        : "text-base font-medium border-1! bg-white! border-primary! text-primary! {$class}";
@endphp

<flux:button href="{{ $href }}" target="{{ $target }}" variant="filled" class="{{ $buttonClass }}"
    icon:trailing="{{ $icon }}">
    {{ $label }}
</flux:button>
