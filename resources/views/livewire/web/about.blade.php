<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new class extends Component {
    public Collection $aboutData;

    public function mount(): void
    {
        $this->aboutData = collect([
            'values' => [
                (object) [
                    'title' => 'Innovation',
                    'description' => 'We constantly push boundaries and explore new possibilities to create cutting-edge solutions.',
                    'icon' => 'activity',
                ],
                (object) [
                    'title' => 'Collaboration',
                    'description' => 'We believe in the power of teamwork and diverse perspectives to achieve extraordinary results.',
                    'icon' => 'box',
                ],
                (object) [
                    'title' => 'Excellence',
                    'description' => 'We strive for perfection in everything we do, consistently delivering high-quality work.',
                    'icon' => 'box',
                ],
                (object) [
                    'title' => 'Impact',
                    'description' => "We measure our success by the positive difference we make in people's lives and businesses.",
                    'icon' => 'box',
                ],
            ],
        ]);
    }
}; ?>

<div id="about" class="container relative w-full overflow-hidden pt-20">
    <div class="relative z-10 container mx-auto px-4 md:px-6">
        {{-- Header Section --}}
        <div class="mx-auto mb-16 text-center" data-aos="fade-up">
            <h1
                class="text-4xl sm:text-5xl md:text-6xl font-bold leading-tight bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                About Us
            </h1>
            <p class="text-lg md:text-xl text-stone-400 mx-auto mt-6">
                Building the future of web development with beautiful, reusable components.
            </p>
        </div>

        {{-- Mission & Vision Section --}}
        <div class="relative mx-auto mb-24">
            <div class="relative z-10 grid gap-12 md:grid-cols-2" data-aos="fade-up" data-aos-delay="200">
                <div
                    class="group styled-card relative block overflow-hidden rounded-2xl border p-10 backdrop-blur-3xl pulse-card dark:border-white/10 dark:bg-slate-900/80">
                    <div
                        class="from-primary/20 to-primary/5 mb-6 inline-flex aspect-square h-16 w-16 flex-1 items-center justify-center rounded-2xl bg-gradient-to-br backdrop-blur-sm">
                        <flux:icon name="rocket" class="text-primary h-8 w-8" />
                    </div>
                    <div class="space-y-4">
                        <h2
                            class="mb-4 bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-3xl font-bold text-transparent">
                            Our Mission
                        </h2>
                        <p class="text-lg leading-relaxed text-stone-400">
                            Our mission is to democratize web development by providing high-quality, customizable
                            components that help developers build stunning websites quickly and efficiently.
                        </p>
                    </div>
                </div>
                <div
                    class="group styled-card relative block overflow-hidden rounded-2xl border p-10 backdrop-blur-3xl pulse-card pulse-card-secondary dark:border-white/10 dark:bg-slate-900/80">
                    <div
                        class="mb-6 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-500/5 backdrop-blur-sm">
                        <flux:icon name="target" class="h-8 w-8 text-blue-500" />
                    </div>
                    <h2
                        class="mb-4 text-white text-3xl font-bold">
                        Our Vision
                    </h2>
                    <p class="text-lg leading-relaxed text-stone-400">
                        We envision a world where creating beautiful websites is accessible to everyone, regardless of
                        their design or development experience.
                    </p>
                </div>
            </div>
        </div>

        {{-- Core Values Section --}}
        <div class="mb-24">
            <div class="mb-12 text-center" data-aos="fade-up">
                <h2
                    class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent text-3xl font-bold tracking-tight sm:text-4xl">
                    Our Core Values
                </h2>
                <p class="mx-auto mt-4 text-lg text-white">
                    The principles that guide everything we do and every decision we make.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($this->aboutData['values'] as $value)
                    <div class="pulse-card" style="--card-color: var(--color-secondary-500)" data-aos="fade-up"
                        data-aos-delay="{{ $loop->index * 100 + 200 }}">
                        <div
                            class="group styled-card relative z-30 h-full w-full cursor-pointer overflow-hidden rounded-2xl border bg-white/80 p-6 pt-16 backdrop-blur-sm dark:border-white/10 dark:bg-slate-900/80">
                            {{-- Moving Border --}}
                            <div class="absolute inset-0 overflow-hidden rounded-[inherit] pulse-card-moving-border">
                                <div
                                    class="absolute inset-[-200%] opacity-0 transition-opacity duration-300 group-hover:opacity-100 pulse-card-conic-gradient">
                                </div>
                            </div>

                            <span class="relative z-50 table rounded-xl pb-2">
                                <span
                                    class="absolute inset-[3px] rounded-[inherit] bg-linear-to-b from-black/5 to-black/10 backdrop-blur-3xl dark:from-white/10 dark:to-white/5 transition-all duration-300"></span>
                                <span
                                    class="relative z-1 block transition-colors duration-300 text-stone-400 group-hover:text-[var(--card-color)] dark:text-zinc-400 h-7 w-7">
                                    <flux:icon :name="$value->icon" />
                                </span>
                            </span>
                            <div class="relative z-30 mt-2">
                                <h3
                                    class="font-medium transition-colors duration-300 text-white/80 group-hover:text-[var(--card-color)] dark:text-white/80 text-lg">
                                    {{ $value->title }}
                                </h3>
                                <p
                                    class="mt-1 transition-colors duration-300 text-stone-400 dark:text-gray-400 text-base">
                                    {{ $value->description }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
