<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div id="faqs" class="relative bg-gradient-to-b from-[#121426] to-[#0D1117] py-20 lg:py-32 text-gray-300">
    <div class="relative container mx-auto px-4 z-10">
        <!-- Header Section -->
        <header class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center justify-center bg-gray-800/70 border border-gray-700 text-gray-300 rounded-full px-4 py-1 text-xs font-medium tracking-wider">
                <span>FAQ'S</span>
            </div>
            <h2 class="text-4xl sm:text-5xl font-bold text-white mt-4">
                <span
                    class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                    Frequently Asked Questions
                </span>
            </h2>
            <p class="mt-4 text-lg text-gray-400">
                Find quick answers to the most common support questions.
            </p>
        </header>

        <!-- FAQ Content Layout -->
        <main class="mt-16 grid grid-cols-1 lg:grid-cols-2 gap-4 justify-items-center">
            <!-- Left Column: Contact Box -->
            <div class="flex flex-col justify-center items-center w-full h-min max-w-[600px] bg-[#04070d] rounded-3xl py-[77px] px-5 overflow-hidden z-10 gap-4 border border-[rgba(216,231,242,0.07)]" style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                <div class="w-16 h-16 flex items-center justify-center rounded-full bg-blue-600/20 text-blue-400 text-3xl font-bold mb-6">
                    ?
                </div>
                <h3 class="text-2xl font-semibold text-white">Still Have Questions?</h3>
                <p class="mt-2 text-gray-400 text-sm">Feel free to get in touch with us today!</p>
                <button class="mt-8 bg-gray-800 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-600 transition-colors duration-300 flex items-center justify-center gap-2">
                    Ask A Question <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </button>
            </div>

            <!-- Right Column: FAQ Accordion -->
            <div class="space-y-4 w-full max-w-[600px]">
                <!-- FAQ Item 1 -->
                <div x-data="{ open: false }" class="flex flex-col justify-center items-start w-full h-min bg-[#04070d] rounded-3xl py-[77px] px-5 overflow-hidden z-10 gap-4 border border-[rgba(216,231,242,0.07)]" style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <button @click="open = !open" class="flex justify-between items-center w-full text-left focus:outline-none">
                        <span class="text-lg font-semibold text-white">What types of processes can you automate?</span>
                        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 text-gray-400 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0" class="mt-4 text-gray-400 text-sm origin-top">
                        We specialize in automating repetitive workflows across operations, marketing, sales, and customer support using AI and custom logic.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div x-data="{ open: false }" class="flex flex-col justify-center items-start w-full h-min bg-[#04070d] rounded-3xl py-[77px] px-5 overflow-hidden z-10 gap-4 border border-[rgba(216,231,242,0.07)]" style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <button @click="open = !open" class="flex justify-between items-center w-full text-left focus:outline-none">
                        <span class="text-lg font-semibold text-white">Do I need technical knowledge to use your service?</span>
                        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 text-gray-400 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0" class="mt-4 text-gray-400 text-sm origin-top">
                        No, our services are designed to be user-friendly. We handle the complex AI and automation setup, providing you with intuitive interfaces and dedicated support.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div x-data="{ open: false }" class="flex flex-col justify-center items-start w-full h-min bg-[#04070d] rounded-3xl py-[77px] px-5 overflow-hidden z-10 gap-4 border border-[rgba(216,231,242,0.07)]" style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <button @click="open = !open" class="flex justify-between items-center w-full text-left focus:outline-none">
                        <span class="text-lg font-semibold text-white">Can you integrate with our existing tools?</span>
                        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 text-gray-400 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0" class="mt-4 text-gray-400 text-sm origin-top">
                        Absolutely. We offer extensive integration capabilities with a wide range of CRM, marketing, sales, and communication tools to ensure seamless workflow automation.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div x-data="{ open: false }" class="flex flex-col justify-center items-start w-full h-min bg-[#04070d] rounded-3xl py-[77px] px-5 overflow-hidden z-10 gap-4 border border-[rgba(216,231,242,0.07)]" style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <button @click="open = !open" class="flex justify-between items-center w-full text-left focus:outline-none">
                        <span class="text-lg font-semibold text-white">How long does implementation take?</span>
                        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 text-gray-400 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0" class="mt-4 text-gray-400 text-sm origin-top">
                        Implementation timelines vary based on complexity, but our agile approach ensures efficient setup. We'll provide a clear timeline after assessing your specific needs.
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div x-data="{ open: false }" class="flex flex-col justify-center items-start w-full h-min bg-[#04070d] rounded-3xl py-[77px] px-5 overflow-hidden z-10 gap-4 border border-[rgba(216,231,242,0.07)]" style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <button @click="open = !open" class="flex justify-between items-center w-full text-left focus:outline-none">
                        <span class="text-lg font-semibold text-white">Is your AI secure and compliant?</span>
                        <svg :class="{ 'rotate-180': open }" class="w-5 h-5 text-gray-400 transform transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0" class="mt-4 text-gray-400 text-sm origin-top">
                        Yes, we adhere to strict security protocols and compliance standards to protect your data and ensure the ethical use of AI.
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
