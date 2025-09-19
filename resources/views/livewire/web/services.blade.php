<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div id="services" class="relative min-h-screen w-full overflow-hidden text-gray-300">
    <canvas id="beams-canvas" class="absolute inset-0" style="filter: blur(15px)"></canvas>
    <div id="beams-overlay" class="absolute inset-0 bg-neutral-950/5" style="backdrop-filter: blur(50px);"></div>

    <div class="relative container mx-auto px-4 z-10 py-20 lg:py-32">
        <!-- Header Section -->
        <header class="text-center max-w-3xl mx-auto">
            <div
                class="inline-flex items-center gap-2 bg-gray-800/50 border border-gray-700 rounded-full px-3 py-1 text-xs">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    class="w-4 h-4 text-blue-400">
                    <path fill-rule="evenodd"
                        d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z"
                        clip-rule="evenodd" />
                </svg>
                <span class="font-medium tracking-wider">SERVICES</span>
            </div>
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-white mt-4">
                Smarter Services, <em class="font-light italic text-gray-300">Built with AI</em>
            </h1>
            <p class="mt-6 text-lg text-gray-400">
                Everything you need to automate operations, boost productivity
            </p>
        </header>

        <!-- Grid Section -->
        <main class="mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Card 1: Automate repetitive tasks -->
            <div
                class="bg-[#111521]/80 backdrop-blur-sm border border-white/10 rounded-3xl p-8 flex flex-col justify-between h-full">
                <div class="space-y-4 mb-6">
                    <div class="flex items-center justify-between bg-gray-800/50 p-3 rounded-lg">
                        <div class="flex items-center gap-2 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Social media post</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="flex items-center justify-between bg-gray-900/70 p-3 rounded-lg">
                        <div class="flex items-center gap-2 text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Leads Tracking</span>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h5M20 20v-5h-5" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-white">Automate repetitive tasks</h3>
                    <p class="mt-2 text-gray-400">We help you streamline internal operations by automating manual
                        workflows</p>
                </div>
            </div>

            <!-- Card 2: Automated Workflows -->
            <div
                class="bg-[#111521]/80 backdrop-blur-sm border border-white/10 rounded-3xl p-8 flex flex-col justify-between h-full">
                <div class="relative flex items-center justify-center h-48 mb-6">
                    <div class="absolute w-20 h-20 bg-blue-500/20 rounded-full blur-xl"></div>
                    <div class="absolute w-16 h-16 bg-white/90 rounded-full flex items-center justify-center shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-800" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-12v4m-2-2h4m5 10v4m-2-2h4" />
                        </svg>
                    </div>
                    <!-- Floating icons -->
                    <div
                        class="absolute top-4 left-8 w-8 h-8 bg-gray-700/50 rounded-md flex items-center justify-center text-xs">
                        X</div>
                    <div
                        class="absolute top-10 right-4 w-8 h-8 bg-gray-700/50 rounded-md flex items-center justify-center text-xs">
                        N</div>
                    <div
                        class="absolute bottom-8 left-4 w-8 h-8 bg-gray-700/50 rounded-md flex items-center justify-center text-xs">
                        @</div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-white">Automated Workflows</h3>
                    <p class="mt-2 text-gray-400">Boost efficiency across teams with smart automation Build intelligent
                        workflows that automate multi-step processes across tools and platforms</p>
                </div>
            </div>

            <!-- Card 3: Real-Time Intelligence -->
            <div
                class="bg-[#111521]/80 backdrop-blur-sm border border-white/10 rounded-3xl p-8 flex flex-col justify-between h-full">
                <div class="bg-gray-900/70 rounded-lg p-4 space-y-3 mb-6">
                    <div class="flex items-center justify-between">
                        <p class="text-xs text-gray-400">Research anything...</p>
                        <button
                            class="bg-gray-200 text-black text-xs font-semibold px-3 py-1 rounded-md">Research</button>
                    </div>
                    <div class="border-t border-white/10"></div>
                    <p class="text-xs flex items-center justify-between"><span>Software & App Industry</span>
                        <span>&#8599;</span></p>
                    <p class="text-xs flex items-center justify-between"><span>UX & UI Design Industry</span>
                        <span>&#8599;</span></p>
                    <p class="text-xs flex items-center justify-between"><span>High Converting Customer</span>
                        <span>&#8599;</span></p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-white">Real-Time Intelligence</h3>
                    <p class="mt-2 text-gray-400">Make smarter decisions with live data insights Tap into real-time data
                    </p>
                </div>
            </div>

            <!-- Card 4: Web Apps Integrated with AI -->
            <div
                class="bg-[#111521]/80 backdrop-blur-sm border border-white/10 rounded-3xl p-8 flex flex-col justify-between h-full">
                <div class="bg-gray-900/70 rounded-lg p-4 space-y-3 mb-6">
                    <p class="text-xs text-gray-400">Ongoing projects:</p>
                    <div class="bg-gray-800/50 p-2 rounded-md text-xs flex items-center justify-between">
                        <span>Customer Support Chatbot <span class="text-gray-500 block text-[10px]">90%
                                Finished</span></span>
                        <div class="w-4 h-4 border-2 border-gray-600 rounded-full"></div>
                    </div>
                    <div class="bg-gray-800/50 p-2 rounded-md text-xs flex items-center justify-between">
                        <span>Customer Support Chatbot <span class="text-gray-500 block text-[10px]">90%
                                Finished</span></span>
                        <div class="w-4 h-4 border-2 border-gray-600 rounded-full"></div>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-white">Web Apps Integrated with AI</h3>
                    <p class="mt-2 text-gray-400">We develop custom AI agents that integrate seamlessly with your tools
                    </p>
                </div>
            </div>

            <!-- Card 5: AI Assistant -->
            <div
                class="bg-[#111521]/80 backdrop-blur-sm border border-white/10 rounded-3xl p-8 flex flex-col justify-between h-full">
                <div class="bg-gray-900/70 rounded-lg p-4 space-y-3 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-purple-500/20 rounded-full blur-md"></div>
                        <p class="text-sm font-medium text-white">What can I help with?</p>
                    </div>
                    <div class="border-t border-white/10"></div>
                    <p class="text-sm flex items-center justify-between text-gray-400"><span>Generate a invoice</span>
                        <span class="text-purple-400">&#9654;</span></p>
                    <p class="text-sm flex items-center justify-between text-gray-400"><span>+ Add document</span></p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-white">AI Assistant</h3>
                    <p class="mt-2 text-gray-400">works around the clock to keep your business running smarter and
                        faster</p>
                </div>
            </div>

            <!-- Card 6: Placeholder -->
            <div
                class="bg-[#111521]/80 backdrop-blur-sm border border-white/10 rounded-3xl p-8 flex flex-col justify-center items-center h-full text-center">
                <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-gray-800/50 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white">Custom Solutions</h3>
                <p class="mt-2 text-gray-400">Need something else? We can build a custom solution for your business.
                </p>
            </div>

        </main>
    </div>
</div>
