<?php

use Livewire\Volt\Component;

new class extends Component {
    public array $cardData = [
        [
            'color' => '#060010',
            'title' => 'Web Design',
            'description' => 'Modern and responsive web design that delivers your desired user experience',
            'label' => 'Design',
        ],
        [
            'color' => '#060010',
            'title' => 'Digital Marketing',
            'description' => 'Targeted and managed advertising campaigns for maximum ROI.',
            'label' => 'Marketing',
        ],
        [
            'color' => '#060010',
            'title' => 'Social media management',
            'description' => 'Create engaging and interactive content that continually engages your audience.',
            'label' => 'Social',
        ],
        [
            'color' => '#060010',
            'title' => 'SEO',
            'description' => 'We make your website more visible to search engines like Google',
            'label' => 'Visibility',
        ],
        [
            'color' => '#060010',
            'title' => 'Identity Design',
            'description' => 'Creating memorable brand identities that resonate with your target audience',
            'label' => 'Branding',
        ],
        [
            'color' => '#060010',
            'title' => 'Video Production',
            'description' => 'Professional video production services for your brand\'s storytelling needs',
            'label' => 'Video',
        ],
    ];

    public bool $textAutoHide = true;
    public bool $enableStars = false;
    public bool $enableSpotlight = true;
    public bool $enableBorderGlow = true;
    public bool $disableAnimations = false;
    public int $spotlightRadius = 300;
    public int $particleCount = 12;
    public bool $enableTilt = false;
    public string $glowColor = '132, 0, 255';
    public bool $clickEffect = false;
    public bool $enableMagnetism = true;

    public function mount(bool $textAutoHide = true, bool $enableStars = true, bool $enableSpotlight = true, bool $enableBorderGlow = true, bool $disableAnimations = false, int $spotlightRadius = 300, int $particleCount = 12, bool $enableTilt = false, string $glowColor = '132, 0, 255', bool $clickEffect = true, bool $enableMagnetism = true): void
    {
        $this->textAutoHide = $textAutoHide;
        $this->enableStars = $enableStars;
        $this->enableSpotlight = $enableSpotlight;
        $this->enableBorderGlow = $enableBorderGlow;
        $this->disableAnimations = $disableAnimations;
        $this->spotlightRadius = $spotlightRadius;
        $this->particleCount = $particleCount;
        $this->enableTilt = $enableTilt;
        $this->glowColor = $glowColor;
        $this->clickEffect = $clickEffect;
        $this->enableMagnetism = $enableMagnetism;
    }
}; ?>

<div x-data="(() => {
    const props = JSON.parse('{{ json_encode([
        'glowColor' => $glowColor,
        'spotlightRadius' => $spotlightRadius,
        'particleCount' => $particleCount,
        'enableStars' => $enableStars,
        'enableTilt' => $enableTilt,
        'enableMagnetism' => $enableMagnetism,
        'clickEffect' => $clickEffect,
        'disableAnimations' => $disableAnimations,
        'enableSpotlight' => $enableSpotlight,
    ]) }}');

    return {
        isMobile: window.innerWidth <= 768,
        shouldDisableAnimations: false,
        gridRef: null,
        spotlightRef: null,
        isInsideSection: false,
        glowColor: props.glowColor,
        spotlightRadius: props.spotlightRadius,
        particleCount: props.particleCount,
        enableStars: props.enableStars,
        enableTilt: props.enableTilt,
        enableMagnetism: props.enableMagnetism,
        clickEffect: props.clickEffect,

        init() {
            this.shouldDisableAnimations = props.disableAnimations || this.isMobile;
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth <= 768;
                this.shouldDisableAnimations = props.disableAnimations || this.isMobile;
            });

            if (!this.shouldDisableAnimations && props.enableSpotlight) {
                window.magicBento.initGlobalSpotlight(this);
            }
        },

        handleMouseMove(e) {
            window.magicBento.handleMouseMove(this, e);
        },

        handleMouseLeave() {
            window.magicBento.handleMouseLeave(this);
        },

        updateCardGlowProperties(card, mouseX, mouseY, glow, radius) {
            window.magicBento.updateCardGlowProperties(card, mouseX, mouseY, glow, radius);
        },
    }
})()">
    <div x-ref="gridRef" class="card-grid bento-section w-full flex flex-wrap justify-center gap-4">
        @foreach ($cardData as $index => $card)
            <div x-data="{
                cardRef: null,
                particlesRef: [],
                timeoutsRef: [],
                isHovered: false,
                memoizedParticles: [],
                particlesInitialized: false,
                magnetismAnimationRef: null,

                init() {
                    this.cardRef = this.$el;
                    if (!this.shouldDisableAnimations) {
                        this.cardRef.addEventListener('mouseenter', this.handleMouseEnter.bind(this));
                        this.cardRef.addEventListener('mouseleave', this.handleMouseLeave.bind(this));
                        this.cardRef.addEventListener('mousemove', this.handleCardMouseMove.bind(this));
                        this.cardRef.addEventListener('click', this.handleCardClick.bind(this));
                    }
                },

                handleMouseEnter() {
                    this.isHovered = true;
                    if (this.enableStars) {
                        window.magicBento.animateParticles(this);
                    }

                    if (this.enableTilt) {
                        gsap.to(this.cardRef, {
                            rotateX: 5,
                            rotateY: 5,
                            duration: 0.3,
                            ease: 'power2.out',
                            transformPerspective: 1000
                        });
                    }
                },

                handleMouseLeave() {
                    this.isHovered = false;
                    if (this.enableStars) {
                        window.magicBento.clearAllParticles(this);
                    }

                    if (this.enableTilt) {
                        gsap.to(this.cardRef, {
                            rotateX: 0,
                            rotateY: 0,
                            duration: 0.3,
                            ease: 'power2.out'
                        });
                    }

                    if (this.enableMagnetism) {
                        gsap.to(this.cardRef, {
                            x: 0,
                            y: 0,
                            duration: 0.3,
                            ease: 'power2.out'
                        });
                    }
                },

                handleCardMouseMove(e) {
                    if (!this.enableTilt && !this.enableMagnetism) return;

                    const rect = this.cardRef.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    if (this.enableTilt) {
                        gsap.to(this.cardRef, {
                            rotateX: ((y - centerY) / centerY) * -10,
                            rotateY: ((x - centerX) / centerX) * 10,
                            duration: 0.1,
                            ease: 'power2.out',
                            transformPerspective: 1000
                        });
                    }

                    if (this.enableMagnetism) {
                        this.magnetismAnimationRef = gsap.to(this.cardRef, {
                            x: (x - centerX) * 0.05,
                            y: (y - centerY) * 0.05,
                            duration: 0.3,
                            ease: 'power2.out'
                        });
                    }
                },

                handleCardClick(e) {
                    if (!this.clickEffect) return;

                    const rect = this.cardRef.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const maxDistance = Math.max(
                        Math.hypot(x, y),
                        Math.hypot(x - rect.width, y),
                        Math.hypot(x, y - rect.height),
                        Math.hypot(x - rect.width, y - rect.height)
                    );

                    const ripple = document.createElement('div');
                    ripple.style.cssText = `
                                        position: absolute;
                                        width: ${maxDistance * 2}px;
                                        height: ${maxDistance * 2}px;
                                        border-radius: 50%;
                                        background: radial-gradient(circle, rgba(${this.glowColor}, 0.4) 0%, rgba(${this.glowColor}, 0.2) 30%, transparent 70%);
                                        left: ${x - maxDistance}px;
                                        top: ${y - maxDistance}px;
                                        pointer-events: none;
                                        z-index: 1000;
                                    `;

                    this.cardRef.appendChild(ripple);

                    gsap.fromTo(
                        ripple, {
                            scale: 0,
                            opacity: 1
                        }, {
                            scale: 1,
                            opacity: 0,
                            duration: 0.8,
                            ease: 'power2.out',
                            onComplete: () => ripple.remove()
                        }
                    );
                }
            }"
                class="card {{ $textAutoHide ? 'card--text-autohide' : '' }} {{ $enableBorderGlow ? 'card--border-glow' : '' }} w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1rem)]"
                style="background-color: {{ $card['color'] }}; --glow-color: {{ $glowColor }};">
                <div class="card__header">
                    <div class="card__label">{{ $card['label'] }}</div>
                </div>
                <div class="card__content">
                    <h2 class="card__title text-lg md:text-xl font-bold text-white">{{ $card['title'] }}</h2>
                    <p class="card__description text-base text-stone-400">{{ $card['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
