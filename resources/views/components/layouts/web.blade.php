<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">

<head>
    @include('components.partials.head')
    @include('components.partials.tracking')
</head>

<body class="min-h-screen bg-[#F9F9F9] dark:bg-dark flex! flex-col! w-full overflow-x-hidden">
    <livewire:layouts.header />

    <flux:main class="p-0! min-h-screen">
        {{ $slot }}
    </flux:main>

    <livewire:layouts.footer />
    @vite('resources/js/pricing-bundle.js')

</body>
</html>
