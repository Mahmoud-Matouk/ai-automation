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
        [
            'color' => '#060010',
            'title' => 'Business Development',
            'description' => 'Strategic planning and growth solutions for your business success',
            'label' => 'Growth',
        ],
    ];

    public bool $textAutoHide = true;
    public bool $enableStars = true;
    public bool $enableSpotlight = true;
    public bool $enableBorderGlow = true;
    public bool $disableAnimations = false;
    public int $spotlightRadius = 300;
    public int $particleCount = 12;
    public bool $enableTilt = false;
    public string $glowColor = '132, 0, 255';
    public bool $clickEffect = true;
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

<div x-data="{
    isMobile: window.innerWidth <= 768,
    shouldDisableAnimations: false,
    gridRef: null,
    spotlightRef: null,
    isInsideSection: false,
    glowColor: @js($glowColor),
    spotlightRadius: @js($spotlightRadius),
    particleCount: @js($particleCount),
    enableStars: @js($enableStars),
    enableTilt: @js($enableTilt),
    enableMagnetism: @js($enableMagnetism),
    clickEffect: @js($clickEffect),

    init() {
        this.shouldDisableAnimations = @js($disableAnimations) || this.isMobile;
        window.addEventListener('resize', () => {
            this.isMobile = window.innerWidth <= 768;
            this.shouldDisableAnimations = @js($disableAnimations) || this.isMobile;
        });

        if (!this.shouldDisableAnimations && @js($enableSpotlight)) {
            this.initGlobalSpotlight();
        }
    },

    initGlobalSpotlight() {
        this.spotlightRef = document.createElement('div');
        this.spotlightRef.className = 'global-spotlight';
        this.spotlightRef.style.cssText = `
            position: fixed;
            width: 800px;
            height: 800px;
            border-radius: 50%;
            pointer-events: none;
            background: radial-gradient(circle,
                rgba(${this.glowColor}, 0.15) 0%,
                rgba(${this.glowColor}, 0.08) 15%,
                rgba(${this.glowColor}, 0.04) 25%,
                rgba(${this.glowColor}, 0.02) 40%,
                rgba(${this.glowColor}, 0.01) 65%,
                transparent 70%
            );
            z-index: 200;
            opacity: 0;
            transform: translate(-50%, -50%);
            mix-blend-mode: screen;
        `;
        document.body.appendChild(this.spotlightRef);

        document.addEventListener('mousemove', this.handleMouseMove.bind(this));
        document.addEventListener('mouseleave', this.handleMouseLeave.bind(this));
    },

    handleMouseMove(e) {
        if (!this.spotlightRef || !this.$refs.gridRef) return;

        const section = this.$refs.gridRef.closest('.bento-section');
        const rect = section?.getBoundingClientRect();
        const mouseInside =
            rect && e.clientX >= rect.left && e.clientX <= rect.right && e.clientY >= rect.top && e.clientY <= rect.bottom;

        this.isInsideSection = mouseInside || false;
        const cards = this.$refs.gridRef.querySelectorAll('.card');

        if (!mouseInside) {
            gsap.to(this.spotlightRef, {
                opacity: 0,
                duration: 0.3,
                ease: 'power2.out'
            });
            cards.forEach(card => {
                card.style.setProperty('--glow-intensity', '0');
            });
            return;
        }

        const proximity = this.spotlightRadius * 0.5;
        const fadeDistance = this.spotlightRadius * 0.75;
        let minDistance = Infinity;

        cards.forEach(card => {
            const cardElement = card;
            const cardRect = cardElement.getBoundingClientRect();
            const centerX = cardRect.left + cardRect.width / 2;
            const centerY = cardRect.top + cardRect.height / 2;
            const distance =
                Math.hypot(e.clientX - centerX, e.clientY - centerY) - Math.max(cardRect.width, cardRect.height) / 2;
            const effectiveDistance = Math.max(0, distance);

            minDistance = Math.min(minDistance, effectiveDistance);

            let glowIntensity = 0;
            if (effectiveDistance <= proximity) {
                glowIntensity = 1;
            } else if (effectiveDistance <= fadeDistance) {
                glowIntensity = (fadeDistance - effectiveDistance) / (fadeDistance - proximity);
            }

            this.updateCardGlowProperties(cardElement, e.clientX, e.clientY, glowIntensity, this.spotlightRadius);
        });

        gsap.to(this.spotlightRef, {
            left: e.clientX,
            top: e.clientY,
            duration: 0.1,
            ease: 'power2.out'
        });

        const targetOpacity =
            minDistance <= proximity ?
            0.8 :
            minDistance <= fadeDistance ?
            ((fadeDistance - minDistance) / (fadeDistance - proximity)) * 0.8 :
            0;

        gsap.to(this.spotlightRef, {
            opacity: targetOpacity,
            duration: targetOpacity > 0 ? 0.2 : 0.5,
            ease: 'power2.out'
        });
    },

    handleMouseLeave() {
        this.isInsideSection = false;
        this.$refs.gridRef?.querySelectorAll('.card').forEach(card => {
            card.style.setProperty('--glow-intensity', '0');
        });
        if (this.spotlightRef) {
            gsap.to(this.spotlightRef, {
                opacity: 0,
                duration: 0.3,
                ease: 'power2.out'
            });
        }
    },

    updateCardGlowProperties(card, mouseX, mouseY, glow, radius) {
        const rect = card.getBoundingClientRect();
        const relativeX = ((mouseX - rect.left) / rect.width) * 100;
        const relativeY = ((mouseY - rect.top) / rect.height) * 100;

        card.style.setProperty('--glow-x', `${relativeX}%`);
        card.style.setProperty('--glow-y', `${relativeY}%`);
        card.style.setProperty('--glow-intensity', glow.toString());
        card.style.setProperty('--glow-radius', `${radius}px`);
    },

    createParticleElement(x, y, color) {
        const el = document.createElement('div');
        el.className = 'particle';
        el.style.cssText = `
            position: absolute;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(${color}, 1);
            box-shadow: 0 0 6px rgba(${color}, 0.6);
            pointer-events: none;
            z-index: 100;
            left: ${x}px;
            top: ${y}px;
        `;
        return el;
    },

    clearAllParticles(particlesRef, timeoutsRef, magnetismAnimationRef) {
        timeoutsRef.forEach(clearTimeout);
        timeoutsRef = [];
        magnetismAnimationRef?.kill();

        particlesRef.forEach(particle => {
            gsap.to(particle, {
                scale: 0,
                opacity: 0,
                duration: 0.3,
                ease: 'back.in(1.7)',
                onComplete: () => {
                    particle.parentNode?.removeChild(particle);
                }
            });
        });
        particlesRef = [];
    },

    animateParticles(cardElement, particlesInitialized, memoizedParticles, particlesRef, timeoutsRef, glowColor, particleCount) {
        if (!cardElement) return;

        if (!particlesInitialized) {
            const { width, height } = cardElement.getBoundingClientRect();
            memoizedParticles = Array.from({ length: particleCount }, () =>
                this.createParticleElement(Math.random() * width, Math.random() * height, glowColor)
            );
            particlesInitialized = true;
        }

        memoizedParticles.forEach((particle, index) => {
            const timeoutId = setTimeout(() => {
                if (!cardElement) return;

                const clone = particle.cloneNode(true);
                cardElement.appendChild(clone);
                particlesRef.push(clone);

                gsap.fromTo(clone, { scale: 0, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, ease: 'back.out(1.7)' });

                gsap.to(clone, {
                    x: (Math.random() - 0.5) * 100,
                    y: (Math.random() - 0.5) * 100,
                    rotation: Math.random() * 360,
                    duration: 2 + Math.random() * 2,
                    ease: 'none',
                    repeat: -1,
                    yoyo: true
                });

                gsap.to(clone, {
                    opacity: 0.3,
                    duration: 1.5,
                    ease: 'power2.inOut',
                    repeat: -1,
                    yoyo: true
                });
            }, index * 100);

            timeoutsRef.push(timeoutId);
        });
    },
}">
    <div x-ref="gridRef" class="card-grid bento-section">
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
                        this.animateParticles(this.cardRef, this.particlesInitialized, this.memoizedParticles, this.particlesRef, this.timeoutsRef, this.glowColor, this.particleCount);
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
                        this.clearAllParticles(this.particlesRef, this.timeoutsRef, this.magnetismAnimationRef);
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
                        const rotateX = ((y - centerY) / centerY) * -10;
                        const rotateY = ((x - centerX) / centerX) * 10;
            
                        gsap.to(this.cardRef, {
                            rotateX,
                            rotateY,
                            duration: 0.1,
                            ease: 'power2.out',
                            transformPerspective: 1000
                        });
                    }
            
                    if (this.enableMagnetism) {
                        const magnetX = (x - centerX) * 0.05;
                        const magnetY = (y - centerY) * 0.05;
            
                        this.magnetismAnimationRef = gsap.to(this.cardRef, {
                            x: magnetX,
                            y: magnetY,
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
                class="card {{ $textAutoHide ? 'card--text-autohide' : '' }} {{ $enableBorderGlow ? 'card--border-glow' : '' }}"
                style="background-color: {{ $card['color'] }}; --glow-color: {{ $glowColor }};">
                <div class="card__header">
                    <div class="card__label">{{ $card['label'] }}</div>
                </div>
                <div class="card__content">
                    <h2 class="card__title">{{ $card['title'] }}</h2>
                    <p class="card__description">{{ $card['description'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
@endpush
