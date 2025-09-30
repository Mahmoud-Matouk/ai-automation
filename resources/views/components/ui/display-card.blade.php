@props([
    'className' => null,
    'imageUrl' => 'https://picsum.photos/id/1018/1920/1080',
    'index' => 0,
    'isLast' => false,
])

@php
    if (is_null($className)) {
        $baseClasses =
            '[grid-area:stack] before:absolute before:w-full before:h-full before:rounded-xl before:content-[\'\'] before:bg-blend-overlay before:bg-background/50 before:transition-opacity before:duration-700 before:left-0 before:top-0';

        $visualClasses = $isLast ? 'before:opacity-0' : 'grayscale-[100%] hover:grayscale-0 hover:before:opacity-0';

        $positionClasses = [
            'hover:-translate-y-10',
            'translate-x-12 translate-y-10 hover:-translate-y-1',
            'translate-x-24 translate-y-20 hover:translate-y-10',
            'translate-x-36 translate-y-32 hover:translate-y-20',
        ];

        $className = trim($baseClasses . ' ' . $visualClasses . ' ' . ($positionClasses[$index] ?? ''));
    }
@endphp

<div
    {{ $attributes->merge(['class' => 'relative flex h-60 w-[22rem] -skew-y-[8deg] select-none flex-col justify-between rounded-xl border-2 bg-muted/70 backdrop-blur-sm transition-all duration-700 after:absolute after:-right-1 after:top-[-5%] after:h-[110%] after:w-[20rem] after:bg-gradient-to-l after:from-background after:to-transparent after:content-[\'\'] hover:border-white/20 hover:bg-muted ' . $className]) }}>
    <img src="{{ $imageUrl }}" alt="Project Image" class="absolute inset-0 h-full w-full  rounded-xl" />
    <div class="absolute inset-0 bg-black/30 rounded-xl"></div>
</div>
