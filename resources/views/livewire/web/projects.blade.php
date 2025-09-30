<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $cards = [['image' => 'https://picsum.photos/id/1018/1920/1080'], ['image' => 'https://picsum.photos/id/1015/1920/1080'], ['image' => 'https://picsum.photos/id/1016/1920/1080'], ['image' => 'https://picsum.photos/id/1019/1920/1080'], ['image' => 'https://picsum.photos/id/1020/1920/1080']];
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

        <div class="swiper projects-swiper">
            <div class="swiper-wrapper">
                @foreach ($cards as $card)
                    <div class="swiper-slide">
                        <img src="{{ $card['image'] }}" alt="Project Image"
                            class="object-cover w-full h-full rounded-lg shadow-lg" />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
