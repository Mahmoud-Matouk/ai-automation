@props([
    'className' => '',
    'imageUrl' => 'https://picsum.photos/id/1018/1920/1080', // Default image URL
])

<div
    {{ $attributes->merge(['class' => 'relative flex h-60 w-[22rem] -skew-y-[8deg] select-none flex-col justify-between rounded-xl border-2 bg-muted/70 backdrop-blur-sm transition-all duration-700 after:absolute after:-right-1 after:top-[-5%] after:h-[110%] after:w-[20rem] after:bg-gradient-to-l after:from-background after:to-transparent after:content-[\'\'] hover:border-white/20 hover:bg-muted ' . $className]) }}>
    <img src="{{ $imageUrl }}" alt="Project Image" class="absolute inset-0 h-full w-full  rounded-xl" />
    <div class="absolute inset-0 bg-black/30 rounded-xl"></div> {{-- Overlay for visual effect --}}
</div>
