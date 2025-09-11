@props([
    'text' => __('web.action.start-now'),
    'href' => null,
    'target' => '',
    'icon' => 'arrow-up-right',
    'class' => '',
    'primary' => true,
])

@php
    $href = $href ?? route('home');
    $buttonClass = $primary
        ? "text-base font-medium border-4! bg-black! border-black/75! text-white! {$class}"
        : "text-base font-medium border-1! bg-white! border-primary! text-primary! {$class}";
@endphp
<flux:button href="{{ $href }}" target="{{ $target }}" variant="filled" class="{{ $buttonClass }}"
    icon:trailing="{{ $icon }}">
    {{ $text }}
</flux:button>
