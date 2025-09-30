<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new class extends Component {
    public Collection $plans;
    public string $title;
    public string $description;

    public function mount(): void
    {
        $this->title = 'Our Pricing';
        $this->description = "Choose the plan that works for you\nAll plans include access to our platform, lead generation tools, and dedicated support.";
        $this->plans = collect([
            [
                'name' => 'STARTER',
                'price' => '50',
                'yearlyPrice' => '40',
                'period' => 'per month',
                'features' => ['Up to 10 projects', 'Basic analytics', '48-hour support response time', 'Limited API access', 'Community support'],
                'description' => 'Perfect for individuals and small projects',
                'buttonText' => 'Start Free Trial',
                'href' => '/sign-up',
                'isPopular' => false,
            ],
            [
                'name' => 'PROFESSIONAL',
                'price' => '99',
                'yearlyPrice' => '79',
                'period' => 'per month',
                'features' => ['Unlimited projects', 'Advanced analytics', '24-hour support response time', 'Full API access', 'Priority support', 'Team collaboration', 'Custom integrations'],
                'description' => 'Ideal for growing teams and businesses',
                'buttonText' => 'Get Started',
                'href' => '/sign-up',
                'isPopular' => true,
            ],
            [
                'name' => 'ENTERPRISE',
                'price' => '299',
                'yearlyPrice' => '239',
                'period' => 'per month',
                'features' => ['Everything in Professional', 'Custom solutions', 'Dedicated account manager', '1-hour support response time', 'SSO Authentication', 'Advanced security', 'Custom contracts', 'SLA agreement'],
                'description' => 'For large organizations with specific needs',
                'buttonText' => 'Contact Sales',
                'href' => '/contact',
                'isPopular' => false,
            ],
        ]);
    }
}; ?>

<div id="pricing" x-data="pricing" class="container py-20">
    <div class="text-center space-y-4 mb-12" data-aos="fade-up" data-aos-delay="200">
        <h2 class="text-4xl sm:text-5xl md:text-6xl font-bold leading-tight">
            <span class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                {{ $title }}
            </span>
        </h2>

        <p class="text-lg md:text-xl text-stone-400 whitespace-pre-line">
            {{ $description }}
        </p>

        <div class="flex justify-center mb-10">
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" x-model="isYearly" @change="toggleBillingCycle" x-ref="switchRef"
                    class="sr-only peer">
                <div class="peer inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full border-2 border-transparent transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-800 focus-visible:ring-offset-2 focus-visible:ring-offset-background disabled:cursor-not-allowed disabled:opacity-50"
                    :class="{
                        'bg-primary': isYearly,
                        'bg-gray-700': !isYearly
                    }">
                    <span
                        class="pointer-events-none block h-5 w-5 rounded-full bg-white shadow-lg ring-0 transition-transform"
                        :class="{
                            'translate-x-5': isYearly,
                            'translate-x-0': !isYearly
                        }"></span>
                </div>
            </label>
            <span class="inline-flex gap-4 ml-2 font-semibold">
                <p class="text-white">Annual billing</p>
                <span class="text-primary">(Save 20%)</span>
            </span>
        </div>
    </div>


    <div class="grid grid-cols-1 md:grid-cols-3 sm:2 gap-4">
        @foreach ($plans as $index => $plan)
            <div x-data="{
                isPopular: {{ json_encode($plan['isPopular']) }},
                index: {{ $index }},
                isDesktop: window.matchMedia('(min-width: 768px)').matches,
                init() {
                    window.addEventListener('resize', () => {
                        this.isDesktop = window.matchMedia('(min-width: 768px)').matches;
                    });
                }
            }"
                :class="{
                    'border-primary border-2': isPopular,
                    'border-indigo-500/20': !isPopular,
                    'mt-5': !isPopular,
                    'z-0 transform translate-x-0 translate-y-0 -translate-z-[50px] rotate-y-[10deg]': (index === 0 ||
                        index === 2),
                    'z-10': !(index === 0 || index === 2),
                    'origin-right': index === 0,
                    'origin-left': index === 2
                }"
                class="rounded-2xl border-[1px] p-6 bg-dark-blue text-center lg:flex lg:flex-col lg:justify-center relative flex flex-col"
                x-intersect:enter.once="if (isDesktop) {
                    $el.style.transition = 'all 1.6s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                    $el.style.transform = isPopular ? 'translateY(-20px) scale(1.0)' : 'translateY(0) scale(1.0)';
                    if (index === 0) $el.style.transform += ' translateX(30px) scale(0.94)';
                    if (index === 2) $el.style.transform += ' translateX(-30px) scale(0.94)';
                    $el.style.opacity = '1';
                }"
                x-intersect:leave="if (isDesktop) {
                    $el.style.transition = 'none';
                    $el.style.transform = 'translateY(50px) scale(1.0)';
                    $el.style.opacity = '1';
                }"
                x-init="if (isDesktop) {
                    $el.style.transform = 'translateY(50px) scale(1.0)';
                    $el.style.opacity = '1';
                }">

                @if ($plan['isPopular'])
                    <div
                        class="absolute top-0 right-0 bg-primary py-0.5 px-2 rounded-bl-xl rounded-tr-xl flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-star text-primary-foreground h-4 w-4 fill-current">
                            <polygon
                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                        <span class="text-primary-foreground ml-1 font-sans font-semibold">
                            Popular
                        </span>
                    </div>
                @endif
                <div class="flex-1 flex flex-col">
                    <p class="text-base font-semibold text-white">
                        {{ $plan['name'] }}
                    </p>
                    <div class="mt-6 flex items-center justify-center gap-x-2">
                        <span class="text-5xl font-bold tracking-tight text-white/90">
                            $<span x-data="animatedNumber({{ $plan['price'] }}, {{ $plan['yearlyPrice'] }}, isYearly)" x-text="currentValue"></span>
                        </span>
                        <span class="text-sm font-semibold leading-6 tracking-wide text-stone-400">
                            / <span x-text="isYearly ? 'year' : 'month'"></span>
                        </span>
                    </div>

                    <p class="text-xs leading-5 text-stone-400">
                        <span x-text="isYearly ? 'billed annually' : 'billed monthly'"></span>
                    </p>

                    <ul class="mt-5 gap-2 flex flex-col">
                        @foreach ($plan['features'] as $feature)
                            <li class="flex items-start gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-check h-4 w-4 text-primary mt-1 flex-shrink-0">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span class="text-left text-stone-400">{{ $feature }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <hr class="w-full my-4" />

                    <a href="{{ $plan['href'] }}"
                        :class="{
                            'bg-primary text-primary-foreground': {{ json_encode($plan['isPopular']) }},
                            'bg-background text-foreground': !{{ json_encode($plan['isPopular']) }}
                        }"
                        class="group relative w-full gap-2 overflow-hidden border border-primary-500/70 text-lg font-semibold tracking-tighter transform-gpu ring-offset-current transition-all duration-300 ease-out hover:ring-1 hover:ring-primary hover:ring-offset-1 hover:bg-primary hover:text-primary-foreground py-2 px-4 rounded-md">
                        {{ $plan['buttonText'] }}
                    </a>
                    <p class="mt-6 text-xs leading-5 text-stone-400">
                        {{ $plan['description'] }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>
