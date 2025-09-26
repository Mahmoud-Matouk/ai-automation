<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new class extends Component {
    public Collection $aboutData;

    public function mount(): void
    {
        $this->aboutData = collect([
            'title' => 'About Us',
            'subtitle' => 'Building the future of web development with beautiful, reusable components.',
            'mission' => 'Our mission is to democratize web development by providing high-quality, customizable components that help developers build stunning websites quickly and efficiently.',
            'vision' => 'We envision a world where creating beautiful websites is accessible to everyone, regardless of their design or development experience.',
            'values' => [
                [
                    'title' => 'Innovation',
                    'description' => 'We constantly push boundaries and explore new possibilities to create cutting-edge solutions.',
                    'icon' => 'activity',
                ],
                [
                    'title' => 'Collaboration',
                    'description' => 'We believe in the power of teamwork and diverse perspectives to achieve extraordinary results.',
                    'icon' => 'box',
                ],
                [
                    'title' => 'Excellence',
                    'description' => 'We strive for perfection in everything we do, consistently delivering high-quality work.',
                    'icon' => 'box',
                ],
                [
                    'title' => 'Impact',
                    'description' => "We measure our success by the positive difference we make in people's lives and businesses.",
                    'icon' => 'box',
                ],
            ],
        ]);
    }
}; ?>

<section id="about" class="relative w-full overflow-hidden pt-20">
    <div class="relative z-10 container mx-auto px-4 md:px-6">
        {{-- Header Section --}}
        <div class="mx-auto mb-16 max-w-2xl text-center" data-aos="fade-up">
            <h1
                class="from-foreground/80 via-foreground to-foreground/80 bg-gradient-to-r bg-clip-text text-4xl font-bold tracking-tight text-transparent sm:text-5xl md:text-6xl">
                {{ $this->aboutData['title'] }}
            </h1>
            <p class="text-muted-foreground mt-6 text-xl">
                {{ $this->aboutData['subtitle'] }}
            </p>
        </div>

        {{-- Mission & Vision Section --}}
        <div class="relative mx-auto mb-24 max-w-7xl">
            <div class="relative z-10 grid gap-12 md:grid-cols-2" data-aos="fade-up" data-aos-delay="200">
                <div
                    class="group border-border/40 relative block overflow-hidden rounded-2xl border bg-gradient-to-br p-10 backdrop-blur-3xl pulse-card">
                    <div
                        class="from-primary/20 to-primary/5 mb-6 inline-flex aspect-square h-16 w-16 flex-1 items-center justify-center rounded-2xl bg-gradient-to-br backdrop-blur-sm">
                        <flux:icon name="rocket" class="text-primary h-8 w-8" />
                    </div>
                    <div class="space-y-4">
                        <h2
                            class="from-primary/90 to-primary/70 mb-4 bg-gradient-to-r bg-clip-text text-3xl font-bold text-transparent">
                            Our Mission
                        </h2>
                        <p class="text-muted-foreground text-lg leading-relaxed">
                            {{ $this->aboutData['mission'] }}
                        </p>
                    </div>
                </div>
                <div
                    class="group border-border/40 relative block overflow-hidden rounded-2xl border bg-gradient-to-br p-10 backdrop-blur-3xl pulse-card pulse-card-secondary">
                    <div
                        class="mb-6 inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500/20 to-blue-500/5 backdrop-blur-sm">
                        <flux:icon name="target" class="h-8 w-8 text-blue-500" />
                    </div>
                    <h2
                        class="mb-4 bg-gradient-to-r from-blue-500/90 to-blue-500/70 bg-clip-text text-3xl font-bold text-transparent">
                        Our Vision
                    </h2>
                    <p class="text-muted-foreground text-lg leading-relaxed">
                        {{ $this->aboutData['vision'] }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Core Values Section --}}
        <div class="mb-24">
            <div class="mb-12 text-center" data-aos="fade-up">
                <h2
                    class="from-foreground/80 via-foreground to-foreground/80 bg-gradient-to-r bg-clip-text text-3xl font-bold tracking-tight text-transparent sm:text-4xl">
                    Our Core Values
                </h2>
                <p class="text-muted-foreground mx-auto mt-4 max-w-2xl text-lg">
                    The principles that guide everything we do and every decision we make.
                </p>
            </div>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($this->aboutData['values'] as $value)
                    <div class="pulse-card"
                        style="--card-color: {{ $loop->index % 2 === 0 ? 'var(--color-primary-500)' : 'var(--color-secondary-500)' }};"
                        data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 + 200 }}">
                        <div
                            class="group relative z-30 w-full cursor-pointer overflow-hidden rounded-2xl p-6 pt-16 bg-white/80 dark:bg-black/5 shadow-[0px_3px_8px_rgba(0,0,0,0.04),0px_12px_20px_rgba(0,0,0,0.08)] hover:shadow-[0px_5px_15px_rgba(0,0,0,0.03),0px_25px_35px_rgba(0,0,0,0.2)] dark:shadow-[0px_3px_8px_rgba(0,0,0,0.08),0px_12px_20px_rgba(0,0,0,0.15)] dark:hover:shadow-[0px_5px_15px_rgba(0,0,0,0.06),0px_25px_35px_rgba(0,0,0,0.4)]">
                            {{-- Moving Border --}}
                            <div class="absolute inset-0 overflow-hidden rounded-[inherit] pulse-card-moving-border">
                                <div class="absolute inset-[-200%] opacity-0 transition-opacity duration-300 group-hover:opacity-100 pulse-card-conic-gradient"></div>
                            </div>

                            <span class="relative z-50 table rounded-xl pb-2">
                                <span
                                    class="absolute inset-[4.5px] rounded-[inherit] bg-linear-to-b from-black/5 to-black/10 backdrop-blur-3xl dark:from-white/10 dark:to-white/5 transition-all duration-300"></span>
                                <span
                                    class="relative z-1 block transition-colors duration-300 text-black/60 group-hover:text-[var(--card-color)] dark:text-zinc-400 h-7 w-7">
                                    <flux:icon :name="$value['icon']" />
                                </span>
                            </span>
                            <div class="relative z-30 mt-2">
                                <h3
                                    class="font-medium transition-colors duration-300 text-black/80 group-hover:text-[var(--card-color)] dark:text-white/80 text-lg">
                                    {{ $value['title'] }}
                                </h3>
                                <p
                                    class="mt-1 transition-colors duration-300 text-black/60 dark:text-white/40 text-base">
                                    {{ $value['description'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
