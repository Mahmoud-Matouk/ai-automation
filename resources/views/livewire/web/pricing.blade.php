<?php

use Livewire\Volt\Component;

new class extends Component {
    public $billingCycle = 'monthly';
}; ?>

<div id="pricing" class="container relative py-20 text-gray-300">
    <div class="relative w-full h-min flex flex-col justify-start items-center  overflow-visible z-10 p-0 mx-auto gap-8">
        <!-- Pricing Cards -->
        <div data-beams class="relative w-full p-10 bg-[#04070d] rounded-[60px] overflow-hidden">
            <canvas class="absolute top-0 left-0 w-full h-full z-0"></canvas>

            <!-- Header Section -->
            <header class="text-center max-w-3xl mx-auto mb-8">
                <div
                    class="inline-flex items-center justify-center bg-gray-800/70 border border-gray-700 text-gray-300 rounded-full px-4 py-1 text-xs font-medium tracking-wider">
                    <span>PRICING</span>
                </div>
                <h2 class="text-4xl sm:text-5xl font-bold text-white mt-4">
                    Flexible Plans <em class="font-light italic text-gray-400">for Everyone</em>
                </h2>
                <p class="mt-4 text-lg text-gray-400">
                    Choose a plan that fits your goals and scale as you grow.
                </p>
            </header>

            <!-- Pricing Toggle -->
            <div class="mb-16 flex justify-center items-center">
                <div class="relative flex items-center p-1 bg-gray-900/80 rounded-full border border-gray-700">
                    <button @click="$wire.billingCycle = 'monthly'"
                        :class="{
                            'bg-blue-600 text-white': $wire.billingCycle === 'monthly',
                            'text-gray-400': $wire
                                .billingCycle !== 'monthly'
                        }"
                        class="relative z-10 w-full sm:w-auto px-6 py-2 text-sm font-semibold rounded-full transition-colors duration-300">
                        Monthly
                    </button>
                    <button @click="$wire.billingCycle = 'yearly'"
                        :class="{
                            'bg-blue-600 text-white': $wire.billingCycle === 'yearly',
                            'text-gray-400': $wire
                                .billingCycle !== 'yearly'
                        }"
                        class="relative z-10 w-full sm:w-auto px-6 py-2 text-sm font-semibold rounded-full transition-colors duration-300 flex items-center gap-2">
                        Yearly
                        <span class="bg-green-500/20 text-green-300 text-xs font-medium px-2 py-0.5 rounded-full">Save
                            20%</span>
                    </button>
                </div>
            </div>

            <main class="relative z-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center">

                <!-- Starter Plan -->
                <div class="group flex flex-col justify-between h-full w-full max-w-[440px] min-w-[280px] bg-[#04070d] rounded-2xl py-8 px-6 overflow-hidden border border-[rgba(216,231,242,0.07)] transition-all duration-300 hover:scale-105"
                    style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <div class="flex-grow">
                        <h3 class="text-2xl font-semibold text-white">Starter</h3>
                        <p class="mt-4 text-4xl font-bold text-white">$50 <span
                                class="text-lg font-medium text-gray-400">/month</span></p>
                        <ul class="mt-8 space-y-4 text-gray-400">
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> 3 Automated Workflows</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Basic AI Assistant Access</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Email + Slack Integration</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Monthly Performance Reports</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Email Support</li>
                        </ul>
                    </div>
                    <button
                        class="mt-8 w-full bg-gray-800 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-600 transition-colors duration-300 flex items-center justify-center gap-2">
                        Get Started <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>

                <!-- Pro Plan -->
                <div class="group relative flex flex-col justify-between h-full w-full max-w-[440px] min-w-[280px] bg-[#04070d] rounded-2xl py-8 px-6 overflow-hidden border border-purple-500 transition-all duration-300 hover:scale-105"
                    style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <div
                        class="absolute -top-3 left-1/2 -translate-x-1/2 bg-purple-600 text-white text-xs font-semibold px-3 py-1 rounded-full">
                        Popular</div>
                    <div class="flex-grow">
                        <h3 class="text-2xl font-semibold text-white">Pro</h3>
                        <p class="mt-4 text-4xl font-bold text-white">$90 <span
                                class="text-lg font-medium text-gray-400">/month</span></p>
                        <ul class="mt-8 space-y-4 text-gray-400">
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> 10+ Automated Workflows</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Advanced AI Assistant Features</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Bi-Weekly Strategy Reviews</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> CRM + Marketing Tool Integrations</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Priority Support</li>
                        </ul>
                    </div>
                    <button
                        class="mt-8 w-full bg-purple-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-purple-700 transition-colors duration-300 flex items-center justify-center gap-2">
                        Get Started <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>

                <!-- Enterprise Plan -->
                <div class="group flex flex-col justify-between h-full w-full max-w-[440px] min-w-[280px] bg-[#04070d] rounded-2xl py-8 px-6 overflow-hidden border border-[rgba(216,231,242,0.07)] transition-all duration-300 hover:scale-105"
                    style="box-shadow: inset 0 2px 1px 0 rgba(207, 231, 255, 0.2);">
                    <div class="flex-grow">
                        <h3 class="text-2xl font-semibold text-white">Enterprise</h3>
                        <p class="mt-4 text-4xl font-bold text-white">Custom</p>
                        <ul class="mt-8 space-y-4 text-gray-400">
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Unlimited Custom Workflows</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Dedicated AI Strategist</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> API & Private Integrations</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> Real-Time Performance Dashboards</li>
                            <li class="flex items-center gap-3"><svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg> 24/7 Premium Support + SLA</li>
                        </ul>
                    </div>
                    <button
                        class="mt-8 w-full bg-gray-800 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-600 transition-colors duration-300 flex items-center justify-center gap-2">
                        Get Started <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </main>
        </div>
    </div>
</div>
