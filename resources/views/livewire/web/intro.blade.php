<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div id="home" class="relative text-white overflow-hidden">
    <div id="spotlight-container" class="absolute inset-0"></div>
    <div class="absolute inset-0 bg-grid-pattern opacity-10"></div>
    <div
        class="absolute top-0 left-0 w-96 h-96 bg-primary-700 rounded-full mix-blend-lighten filter blur-3xl opacity-20">
    </div>
    <div
        class="absolute bottom-0 right-0 w-96 h-96 bg-secondary-700 rounded-full mix-blend-lighten filter blur-3xl opacity-20">
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-24 sm:py-32 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-16">

            <!-- Left Content -->
            <div class="lg:w-1/2 text-center lg:text-left">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold leading-tight mb-6">
                    Turning Business into <br />
                    <span class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                        AI-Powered Machine.
                    </span>
                </h1>
                <p class="text-lg md:text-xl text-white mb-10 max-w-xl mx-auto lg:mx-0 indent-10">
                    <span class="text-stone-400">A result-focused design partner to help you</span>
                    automate workflows, optimize operations,
                    <span class="text-stone-400">and scale faster</span>
                    with AI solutions.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-6 mb-10">
                    <x-ui.call-action />
                </div>

                {{-- <div class="text-center lg:text-left">
                    <p class="text-gray-400 italic">"Doubling our conversion rate in 3 months!"</p>
                    <p class="text-gray-500 mt-1 text-sm">Sarah M. – Marketing Manger, Mandala</p>
                </div> --}}
            </div>

            <!-- Right Content (Image) -->
            <div class="hidden lg:flex lg:w-1/2 items-center justify-center relative h-[500px]">
                <div class="absolute w-full h-full bg-primary-700/20 rounded-full blur-3xl"></div>
                <figure class="tilted-card-figure">
                    <div class="tilted-card-inner animate-float">
                        <img src="{{ asset('app/web/home/intro/intro-img.jpg') }}" alt="AI-Powered Machine"
                            class="tilted-card-img">
                    </div>
                </figure>
            </div>
        </div>
    </div>
</div>
