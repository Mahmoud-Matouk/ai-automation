<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<div id="benefits" class="relative bg-[#0D1117] py-20 lg:py-32 text-gray-300">
    <div
        class="absolute inset-0 bg-grid-slate-700/[0.05] bg-[bottom_1px_center] dark:bg-grid-slate-400/[0.05] dark:bg-bottom dark:border-b dark:border-slate-100/5">
    </div>
    <div class="relative container mx-auto px-4 z-10">
        <!-- Header Section -->
        <header class="text-center max-w-3xl mx-auto">
            <div
                class="inline-flex items-center justify-center bg-blue-900/70 border border-blue-700 text-blue-300 rounded-full px-4 py-1 text-xs font-medium tracking-wider">
                <span>BENEFITS</span>
            </div>
            <h2 class="text-4xl sm:text-5xl font-bold text-white mt-4">
                Why Choose Us?
            </h2>
            <p class="mt-4 text-lg text-gray-400">
                Innovative tools and powerful insights designed to elevate your business.
            </p>
        </header>

        <!-- Benefits Grid -->
        <main class="mt-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Card 1: Instant Savings -->
            <div class="group rounded-2xl p-8 transition-all duration-300 hover:scale-105"
                style="background: radial-gradient(96% 96% at 50% 7.5%, #121426 0%, rgb(0, 0, 0) 100%);">
                <div class="flex flex-col items-start h-full">
                    <div class="mb-4">
                        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-900/70 text-blue-400">
                            <svg xmlns="http://www.w.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182.553-.44 1.28-.659 2.003-.659 1.5 0 2.848.888 3.474 2.148" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Instant Savings</h3>
                    <p class="mt-2 text-gray-400 text-sm">Get immediate savings on every purchase, powered by AI to
                        optimize your transactions.</p>
                </div>
            </div>

            <!-- Card 2: Real-Time Insights -->
            <div class="group rounded-2xl p-8 transition-all duration-300 hover:scale-105"
                style="background: radial-gradient(96% 96% at 50% 7.5%, #121426 0%, rgb(0, 0, 0) 100%);">
                <div class="flex flex-col items-start h-full">
                    <div class="mb-4">
                        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-900/70 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.5 6a7.5 7.5 0 100 15h8.25a7.5 7.5 0 000-15H10.5z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.5 6a7.5 7.5 0 00-7.5 7.5h15a7.5 7.5 0 00-7.5-7.5z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Real-Time Insights</h3>
                    <p class="mt-2 text-gray-400 text-sm">Make smarter decisions with live data and actionable insights,
                        delivered in real-time to stay ahead of the curve.</p>
                </div>
            </div>

            <!-- Card 3: Flexible Plans -->
            <div class="group rounded-2xl p-8 transition-all duration-300 hover:scale-105"
                style="background: radial-gradient(96% 96% at 50% 7.5%, #121426 0%, rgb(0, 0, 0) 100%);">
                <div class="flex flex-col items-start h-full">
                    <div class="mb-4">
                        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-900/70 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h18m-7.5-14L21 6.5m0 0L16.5 11M21 6.5H3" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Flexible Plans</h3>
                    <p class="mt-2 text-gray-400 text-sm">Choose plans that adapt to your business needs, offering
                        unparalleled scalability and cost-effectiveness.</p>
                </div>
            </div>

            <!-- Card 4: Secure Transactions -->
            <div class="group rounded-2xl p-8 transition-all duration-300 hover:scale-105"
                style="background: radial-gradient(96% 96% at 50% 7.5%, #121426 0%, rgb(0, 0, 0) 100%);">
                <div class="flex flex-col items-start h-full">
                    <div class="mb-4">
                        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-900/70 text-blue-400">
                            <svg xmlns="http://www.w.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Secure Transactions</h3>
                    <p class="mt-2 text-gray-400 text-sm">Prioritize safety with cutting-edge encryption and robust
                        security features for every interaction.</p>
                </div>
            </div>

            <!-- Card 5: Adaptive Systems -->
            <div class="group rounded-2xl p-8 transition-all duration-300 hover:scale-105"
                style="background: radial-gradient(96% 96% at 50% 7.5%, #121426 0%, rgb(0, 0, 0) 100%);">
                <div class="flex flex-col items-start h-full">
                    <div class="mb-4">
                        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-900/70 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4.5 12a7.5 7.5 0 0015 0m-15 0a7.5 7.5 0 1115 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077l1.41-.513m14.095-5.13l-1.41-.513M5.106 17.785l1.153-.964M17.74 5.106l-1.152.964m-4.694 0l2.305-1.924m-5.156 12.106l-2.305-1.924m11.51-3.243l1.41.513" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 12.75a.75.75 0 110-1.5.75.75 0 010 1.5z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Adaptive Systems</h3>
                    <p class="mt-2 text-gray-400 text-sm">Leverage AI-driven systems that evolve with your business,
                        ensuring efficiency and innovation at every step.</p>
                </div>
            </div>

            <!-- Card 6: Dedicated Support -->
            <div class="group rounded-2xl p-8 transition-all duration-300 hover:scale-105"
                style="background: radial-gradient(96% 96% at 50% 7.5%, #121426 0%, rgb(0, 0, 0) 100%);">
                <div class="flex flex-col items-start h-full">
                    <div class="mb-4">
                        <div class="w-12 h-12 flex items-center justify-center rounded-lg bg-blue-900/70 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-semibold text-white">Dedicated Support</h3>
                    <p class="mt-2 text-gray-400 text-sm">Access expert assistance 24/7 to ensure you’re never alone on
                        your growth journey.</p>
                </div>
            </div>

        </main>
    </div>
</div>
