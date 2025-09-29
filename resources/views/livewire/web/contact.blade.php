<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="relative mx-auto mb-20 mt-6 container" id='contact'>
    {{-- HighlightGroup equivalent --}}
    <div x-data="{
        mouseX: 0,
        mouseY: 0,
        containerRef: null,
        containerRect: null,
        particlesInstance: null, // To store the particles animation instance
        init() {
            this.containerRef = this.$el;
            this.updateContainerRect();
            window.addEventListener('resize', () => this.updateContainerRect());

            // Initialize particles animation
            const canvasElement = this.$refs.particlesCanvas;
            const containerElement = this.$refs.particlesContainer;
            if (canvasElement && containerElement && window.initParticlesAnimation) {
                this.particlesInstance = window.initParticlesAnimation(canvasElement, containerElement, {
                    quantity: 200,
                    color: '#555555',
                    vy: -0.2,
                    getMouseX: () => this.mouseX, // Pass reactive mouseX
                    getMouseY: () => this.mouseY, // Pass reactive mouseY
                });
                this.particlesInstance.init();
            }
        },
        destroy() {
            if (this.particlesInstance) {
                this.particlesInstance.destroy();
            }
        },
        updateContainerRect() {
            this.containerRect = this.containerRef.getBoundingClientRect();
        },
        onMouseMove(event) {
            if (!this.containerRef || !this.containerRect) return;

            const x = event.clientX - this.containerRect.left;
            const y = event.clientY - this.containerRect.top;
            const { width, height } = this.containerRect;

            const inside = x < width && x > 0 && y < height && y > 0;

            if (inside) {
                this.mouseX = x;
                this.mouseY = y;

                Array.from(this.containerRef.children).forEach(child => {
                    const childRect = child.getBoundingClientRect();
                    const boxX = -(childRect.left - this.containerRect.left) + this.mouseX;
                    const boxY = -(childRect.top - this.containerRect.top) + this.mouseY;
                    child.style.setProperty('--mouse-x', `${boxX}px`);
                    child.style.setProperty('--mouse-y', `${boxY}px`);
                });
            }
        }
    }" x-init="init()" x-on:mousemove="onMouseMove($event)"
        x-on:mouseleave="mouseX = 0; mouseY = 0;" {{-- Reset mouse position when leaving the group --}} x-on:destroy="destroy()" class="group h-full">
        <div class="group/item h-full md:col-span-6 lg:col-span-12 mt-20" data-aos="fade-down">
            <div
                class="group styled-card relative block overflow-hidden rounded-2xl border p-10 backdrop-blur-3xl dark:border-white/10 dark:bg-slate-900/80">
                <div class="relative z-20 h-full overflow-hidden rounded-3xl">
                    {{-- Particles equivalent will go here --}}
                    <div x-ref="particlesContainer"
                        class="absolute inset-0 -z-10 transition-opacity duration-1000 ease-in-out group-hover/item:opacity-100">
                        <canvas x-ref="particlesCanvas"></canvas>
                    </div>

                    <div class="flex justify-center">
                        <div class="flex h-full flex-col justify-center gap-10 p-4 md:h-[300px] md:flex-row">
                            <div class="relative mx-auto h-[270px] w-[300px] md:h-[270px] md:w-[300px]"
                                x-data="{
                                    pointerLeft: 200,
                                    pointerTop: 60,
                                    labels: [
                                        { id: 'javascript', left: 200, top: 60, opacity: 0.5 }, // Initial state for UI-UX
                                        { id: 'react-js', left: 50, top: 102, opacity: 0.5 }, // Graphic Design
                                        { id: 'typescript', left: 224, top: 170, opacity: 0.5 }, // Web Application
                                        { id: 'next-js', left: 88, top: 198, opacity: 0.5 }, // Branding
                                    ],
                                    currentLabelIndex: 0,
                                    animatePointer() {
                                        setInterval(() => {
                                            this.currentLabelIndex = (this.currentLabelIndex + 1) % this.labels.length;
                                            const target = this.labels[this.currentLabelIndex];
                                            this.pointerLeft = target.left;
                                            this.pointerTop = target.top;

                                            // Reset opacity for all labels
                                            this.labels.forEach(label => {
                                                const el = document.getElementById(label.id);
                                                if (el) el.style.opacity = '0.5';
                                            });

                                            // Set opacity for the current target label
                                            const currentEl = document.getElementById(target.id);
                                            if (currentEl) currentEl.style.opacity = '1';

                                        }, 1300); // Adjust timing as needed
                                    }
                                }" x-init="animatePointer()">
                                {{-- DIcons.Designali equivalent --}}
                                <div
                                    class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 from-primary/20 to-primary/5 mb-6 inline-flex aspect-square h-16 w-16 flex-1 items-center justify-center rounded-2xl bg-gradient-to-br backdrop-blur-sm">
                                    <flux:icon.palette class="text-primary h-8 w-8" />
                                </div>
                                <div id="next-js" :style="{ opacity: labels[0].opacity }"
                                    class="absolute bottom-12 left-14 rounded-3xl border border-slate-400 bg-slate-200 px-2 py-1.5 text-xs opacity-50 dark:border-slate-600 dark:bg-slate-800">
                                    UI-UX
                                </div>
                                <div id="react-js" :style="{ opacity: labels[1].opacity }"
                                    class="absolute left-2 top-20 rounded-3xl border border-slate-400 bg-slate-200 px-2 py-1.5 text-xs opacity-50 dark:border-slate-600 dark:bg-slate-800">
                                    Graphic Design
                                </div>
                                <div id="typescript" :style="{ opacity: labels[2].opacity }"
                                    class="absolute bottom-20 right-1 rounded-3xl border border-slate-400 bg-slate-200 px-2 py-1.5 text-xs opacity-50 dark:border-slate-600 dark:bg-slate-800">
                                    Web Application
                                </div>
                                <div id="javascript" :style="{ opacity: labels[3].opacity }"
                                    class="absolute right-12 top-10 rounded-3xl border border-slate-400 bg-slate-200 px-2 py-1.5 text-xs opacity-50 dark:border-slate-600 dark:bg-slate-800">
                                    Branding
                                </div>

                                <div id="pointer" class="absolute transition-all duration-500 ease-in-out"
                                    :style="{ left: pointerLeft + 'px', top: pointerTop + 'px' }">
                                    <svg width="16.8" height="18.2" viewBox="0 0 12 13" class="fill-red-500"
                                        stroke="white" stroke-width="1" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M12 5.50676L0 0L2.83818 13L6.30623 7.86537L12 5.50676V5.50676Z" />
                                    </svg>
                                    <span
                                        class="bg-ali relative -top-1 left-3 rounded-3xl px-2 py-1 text-xs text-white">
                                        User
                                    </span>
                                </div>
                            </div>

                            <div
                                class="-mt-20 flex h-full flex-col justify-center gap-4 md:-mt-4 md:ml-10 md:w-[400px]">
                                <div class="flex flex-col items-center">
                                    <h3 class="mt-6 pb-1 text-4xl sm:text-5xl md:text-6xl font-bold leading-tight">
                                        <span
                                            class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                                            Ready to Automate Your Business?
                                        </span>
                                    </h3>
                                </div>
                                <p class="mb-4 text-lg md:text-xl text-stone-400">
                                    Our AI-driven automation eliminates busywork, streamlines your operations, and helps
                                    your business grow, without extra effort. </p>
                                <div class="flex flex-wrap gap-2">
                                    <x-ui.call-action />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
