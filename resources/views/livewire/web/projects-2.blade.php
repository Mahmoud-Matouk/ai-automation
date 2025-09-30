<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $cards = [
        [
            'imageUrl' => 'https://picsum.photos/id/1018/1920/1080',
            'className' => '[grid-area:stack] hover:-translate-y-10 before:absolute before:w-[100%] before:outline-1 before:rounded-xl before:outline-border before:h-[100%] before:content-[\'\'] before:bg-blend-overlay before:bg-background/50 grayscale-[100%] hover:before:opacity-0 before:transition-opacity before:duration:700 hover:grayscale-0 before:left-0 before:top-0',
        ],
        [
            'imageUrl' => 'https://picsum.photos/id/1015/1920/1080',
            'className' => '[grid-area:stack] translate-x-12 translate-y-10 hover:-translate-y-1 before:absolute before:w-[100%] before:outline-1 before:rounded-xl before:outline-border before:h-[100%] before:content-[\'\'] before:bg-blend-overlay before:bg-background/50 grayscale-[100%] hover:before:opacity-0 before:transition-opacity before:duration:700 hover:grayscale-0 before:left-0 before:top-0',
        ],
        [
            'imageUrl' => 'https://picsum.photos/id/1016/1920/1080',
            'className' => '[grid-area:stack] translate-x-24 translate-y-20 hover:translate-y-10',
        ],
    ];
}; ?>

<div id="projects" class="container relative w-full overflow-hidden py-20">
    <div class="relative z-10 mx-auto px-4 md:px-6">
        {{-- Header Section --}}
        <div class="mx-auto mb-16 text-center" data-aos="fade-up">
            <h1
                class="text-4xl sm:text-5xl md:text-6xl font-bold leading-tight bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                Our Projects
            </h1>
            <p class="text-lg md:text-xl text-stone-400 mx-auto mt-6">
                Explore our diverse projects, innovative web design projects and client successes.
            </p>
        </div>

        {{-- Cards Section --}}
        <div class="flex min-h-[400px] w-full items-center justify-center py-20">
            <div class="w-full max-w-3xl">
                <div class="grid [grid-template-areas:'stack'] place-items-center opacity-100 animate-in fade-in-0 duration-700">
                    @foreach ($cards as $card)
                        <x-ui.display-card
                            :imageUrl="$card['imageUrl']"
                            :className="$card['className']"
                        />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
