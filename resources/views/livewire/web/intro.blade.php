<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div id="home" class="relative flex flex-col min-h-screen bg-black/50">
    <img src="{{ asset('app/web/home/intro/bg.jpg') }}" alt="footer background image"
        class="absolute bottom-0 left-0 object-cover w-full h-full " />

    <!-- Vignette Effect Layer -->
    <div class="absolute inset-0 overflow-hidden z-[5]"
        style="background: radial-gradient(75% 64% at 50% 50%, rgba(255, 255, 255, 0) 17.56756756756757%, rgb(4, 7, 13) 100%);">
    </div>

    <main class="flex-grow flex items-center justify-center text-center z-10 px-4 pt-24">
        <div class="flex flex-col items-center">
            <p class="text-sm font-semibold uppercase tracking-widest text-gray-400 mb-4">• NEW GEN AI AUTOMATION PARTNER
            </p>

            <h1 class="text-7xl sm:text-7xl md:text-7xl font-bold leading-tight">
                <span class="block">Automate Smarter.</span>
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-400">Grow
                    Faster.
                </span>
                <span class="block text-3xl sm:text-4xl md:text-6xl mt-2">With AI.</span>
            </h1>

            <p class="mt-6 max-w-2xl text-lg text-gray-300">
                AI Automation for Modern Businesses Made Simple.
            </p>

            <x-ui.call-action class="mt-12" />
        </div>
    </main>
</div>
