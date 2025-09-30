<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $cards = [
        ['imageUrl' => 'https://picsum.photos/id/1015/1920/1080'],
        ['imageUrl' => 'https://picsum.photos/id/1016/1920/1080'],
        ['imageUrl' => 'https://picsum.photos/id/1019/1920/1080'],
        ['imageUrl' => 'https://picsum.photos/id/1022/1920/1080'],
    ];
}; ?>

<div id="projects" class="container relative w-full overflow-hidden py-20">
    <div class="relative z-10 mx-auto flex flex-col items-center justify-center gap-8 px-4 md:px-6 lg:flex-row">
        {{-- Header Section --}}
        <div class="lg:mb-16 text-center" data-aos="fade-right" data-aos-delay="200">
            <h1
                class="text-4xl sm:text-5xl md:text-6xl font-bold leading-tight bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                Our Projects
            </h1>
            <p class="text-lg md:text-xl text-stone-400 mx-auto mt-6">
                Explore our diverse projects, innovative web design projects and client successes.
            </p>
        </div>

        {{-- Cards Section --}}
        <div class="flex min-h-[400px] w-full items-center justify-center py-20" data-aos="fade-left" data-aos-delay="200">
            <div class="w-full max-w-3xl">
                <div
                    class="grid [grid-template-areas:'stack'] place-items-center opacity-100 animate-in fade-in-0 duration-700">
                    @foreach ($cards as $card)
                        <x-ui.display-card :imageUrl="$card['imageUrl']" :index="$loop->index" :isLast="$loop->last" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
