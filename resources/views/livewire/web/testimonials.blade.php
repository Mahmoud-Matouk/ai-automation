<?php

use Livewire\Volt\Component;
use Illuminate\Support\Collection;

new class extends Component {
    public Collection $testimonials;

    public function mount(): void
    {
        $this->testimonials = collect([
            [
                'text' => 'This ERP revolutionized our operations, streamlining finance and inventory. The cloud-based platform keeps us productive, even remotely.',
                'image' => 'https://randomuser.me/api/portraits/women/1.jpg',
                'name' => 'Briana Patton',
                'role' => 'Operations Manager',
            ],
            [
                'text' => 'Implementing this ERP was smooth and quick. The customizable, user-friendly interface made team training effortless.',
                'image' => 'https://randomuser.me/api/portraits/men/2.jpg',
                'name' => 'Bilal Ahmed',
                'role' => 'IT Manager',
            ],
            [
                'text' => 'The support team is exceptional, guiding us through setup and providing ongoing assistance, ensuring our satisfaction.',
                'image' => 'https://randomuser.me/api/portraits/women/3.jpg',
                'name' => 'Saman Malik',
                'role' => 'Customer Support Lead',
            ],
            [
                'text' => 'This ERP\'s seamless integration enhanced our business operations and efficiency. Highly recommend for its intuitive interface.',
                'image' => 'https://randomuser.me/api/portraits/men/4.jpg',
                'name' => 'Omar Raza',
                'role' => 'CEO',
            ],
            [
                'text' => 'Its robust features and quick support have transformed our workflow, making us significantly more efficient.',
                'image' => 'https://randomuser.me/api/portraits/women/5.jpg',
                'name' => 'Zainab Hussain',
                'role' => 'Project Manager',
            ],
            [
                'text' => 'The smooth implementation exceeded expectations. It streamlined processes, improving overall business performance.',
                'image' => 'https://randomuser.me/api/portraits/women/6.jpg',
                'name' => 'Aliza Khan',
                'role' => 'Business Analyst',
            ],
            [
                'text' => 'Our business functions improved with a user-friendly design and positive customer feedback.',
                'image' => 'https://randomuser.me/api/portraits/men/7.jpg',
                'name' => 'Farhan Siddiqui',
                'role' => 'Marketing Director',
            ],
            [
                'text' => 'They delivered a solution that exceeded expectations, understanding our needs and enhancing our operations.',
                'image' => 'https://randomuser.me/api/portraits/women/8.jpg',
                'name' => 'Sana Sheikh',
                'role' => 'Sales Manager',
            ],
            [
                'text' => 'Using this ERP, our online presence and conversions significantly improved, boosting business performance.',
                'image' => 'https://randomuser.me/api/portraits/men/9.jpg',
                'name' => 'Hassan Ali',
                'role' => 'E-commerce Manager',
            ],
        ]);
    }

    public function firstColumn(): Collection
    {
        return $this->testimonials->slice(0, 3);
    }

    public function secondColumn(): Collection
    {
        return $this->testimonials->slice(3, 3);
    }

    public function thirdColumn(): Collection
    {
        return $this->testimonials->slice(6, 3);
    }
}; ?>

<div>
    <section id="testimonials" class="bg-background my-20 relative">
        <div class="container z-10 mx-auto">
            <div class="flex flex-col items-center justify-center max-w-[540px] mx-auto">
                <div class="flex justify-center">
                    <div class="border py-1 px-4 rounded-lg">Testimonials</div>
                </div>

                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-bold tracking-tighter mt-5">
                    <span class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                        What our users say
                    </span>
                </h2>
                <p class="text-center mt-5 opacity-75">
                    See what our customers have to say about us.
                </p>
            </div>

            <div
                class="flex justify-center gap-6 mt-10 [mask-image:linear-gradient(to_bottom,transparent,black_25%,black_75%,transparent)] max-h-[740px] overflow-hidden">
                <!-- First Column -->
                <div class="w-full max-w-xs">
                    <div class="flex flex-col gap-6 pb-6 bg-background"
                        style="animation: scroll-y 15s linear infinite;">
                        @foreach (range(1, 2) as $_)
                            @foreach ($this->firstColumn() as $testimonial)
                                <div class="p-10 rounded-3xl border shadow-lg shadow-primary/10 w-full">
                                    <div>{{ $testimonial['text'] }}</div>
                                    <div class="flex items-center gap-2 mt-5">
                                        <img width="40" height="40" src="{{ $testimonial['image'] }}"
                                            alt="{{ $testimonial['name'] }}" class="h-10 w-10 rounded-full" />
                                        <div class="flex flex-col">
                                            <div class="font-medium tracking-tight leading-5">{{ $testimonial['name'] }}
                                            </div>
                                            <div class="leading-5 opacity-60 tracking-tight">{{ $testimonial['role'] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <!-- Second Column -->
                <div class="w-full max-w-xs hidden md:block">
                    <div class="flex flex-col gap-6 pb-6 bg-background"
                        style="animation: scroll-y 19s linear infinite;">
                        @foreach (range(1, 2) as $_)
                            @foreach ($this->secondColumn() as $testimonial)
                                <div class="p-10 rounded-3xl border shadow-lg shadow-primary/10 w-full">
                                    <div>{{ $testimonial['text'] }}</div>
                                    <div class="flex items-center gap-2 mt-5">
                                        <img width="40" height="40" src="{{ $testimonial['image'] }}"
                                            alt="{{ $testimonial['name'] }}" class="h-10 w-10 rounded-full" />
                                        <div class="flex flex-col">
                                            <div class="font-medium tracking-tight leading-5">{{ $testimonial['name'] }}
                                            </div>
                                            <div class="leading-5 opacity-60 tracking-tight">{{ $testimonial['role'] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>

                <!-- Third Column -->
                <div class="w-full max-w-xs hidden lg:block">
                    <div class="flex flex-col gap-6 pb-6 bg-background"
                        style="animation: scroll-y 17s linear infinite;">
                        @foreach (range(1, 2) as $_)
                            @foreach ($this->thirdColumn() as $testimonial)
                                <div class="p-10 rounded-3xl border shadow-lg shadow-primary/10 w-full">
                                    <div>{{ $testimonial['text'] }}</div>
                                    <div class="flex items-center gap-2 mt-5">
                                        <img width="40" height="40" src="{{ $testimonial['image'] }}"
                                            alt="{{ $testimonial['name'] }}" class="h-10 w-10 rounded-full" />
                                        <div class="flex flex-col">
                                            <div class="font-medium tracking-tight leading-5">
                                                {{ $testimonial['name'] }}</div>
                                            <div class="leading-5 opacity-60 tracking-tight">{{ $testimonial['role'] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
