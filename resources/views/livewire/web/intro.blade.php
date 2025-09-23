<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div id="home" class="relative flex flex-col h-screen bg-gray-900 glowing-border">
    <canvas id="intro-particles" style="position:absolute;inset:0;width:100%;height:100%;opacity:0.5" width="1018" height="1222"></canvas>
    <img class="absolute inset-0 w-full h-full object-cover z-0" loading="lazy"
        src="{{ asset('app/web/home/who/back.png') }}" alt="background image">
    <!-- Gradient Overlay (subtle top-center light) -->
    <div class="absolute inset-0 z-10"
        style="background: radial-gradient(circle at center top, rgba(100, 150, 255, 0.05) 0%, rgba(4, 7, 13, 0.8) 50%, rgba(4, 7, 13, 1) 100%);">
    </div>
    <main class="flex-grow flex items-center justify-center text-center relative z-20 px-4 py-24">
        <div class="flex flex-col items-center">
            <div class="text-lg text-gray-400 mb-8">Introducing</div>
            <h1 class="text-8xl font-bold iconic-neon-text mb-4">Aiconic</h1>
            <p class="text-2xl text-gray-300 mb-12">The world's best login box, <br> No-Code & Open-Source.</p>
            <x-ui.call-action class="mt-12" />
        </div>
    </main>

    <section class="relative w-full my-12 md:my-[120px] overflow-hidden">
        <div class="container grid grid-cols-2 lg:grid-cols-6 gap-8 relative z-10">
            <!-- Placeholder Card 1 -->
            <div class="service-card group col-span-2 lg:col-span-3 relative w-full h-[419px] rounded-3xl">
                <div class="relative h-full w-full">
                    <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                        src="{{ asset('app/web/home/services/s1back.png') }}" alt="background image">
                </div>
                <div class="card-content absolute inset-0 p-6">
                    <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Placeholder Service 1</h3>
                    <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Description for placeholder service 1.</p>
                </div>
            </div>

            <!-- Placeholder Card 2 -->
            <div class="service-card group col-span-2 lg:col-span-3 relative w-full h-[419px] rounded-3xl">
                <div class="relative h-full w-full">
                    <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                        src="{{ asset('app/web/home/services/back2.png') }}" alt="background image">
                </div>
                <div class="card-content absolute inset-0 p-6">
                    <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Placeholder Service 2</h3>
                    <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Description for placeholder service 2.</p>
                </div>
            </div>
        </div>
    </section>

</div>
