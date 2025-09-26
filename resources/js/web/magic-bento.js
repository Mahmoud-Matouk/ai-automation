import { gsap } from 'gsap';

export function initGlobalSpotlight(component) {
    component.spotlightRef = document.createElement('div');
    component.spotlightRef.className = 'global-spotlight';
    component.spotlightRef.style.cssText = `
        position: fixed;
        width: 800px;
        height: 800px;
        border-radius: 50%;
        pointer-events: none;
        background: radial-gradient(circle,
            rgba(${component.glowColor}, 0.15) 0%,
            rgba(${component.glowColor}, 0.08) 15%,
            rgba(${component.glowColor}, 0.04) 25%,
            rgba(${component.glowColor}, 0.02) 40%,
            rgba(${component.glowColor}, 0.01) 65%,
            transparent 70%
        );
        z-index: 200;
        opacity: 0;
        transform: translate(-50%, -50%);
        mix-blend-mode: screen;
    `;
    document.body.appendChild(component.spotlightRef);

    document.addEventListener('mousemove', component.handleMouseMove.bind(component));
    document.addEventListener('mouseleave', component.handleMouseLeave.bind(component));
}

export function handleMouseMove(component, e) {
    if (!component.spotlightRef || !component.$refs.gridRef) return;

    const section = component.$refs.gridRef.closest('.bento-section');
    const rect = section?.getBoundingClientRect();
    const mouseInside =
        rect && e.clientX >= rect.left && e.clientX <= rect.right && e.clientY >= rect.top && e.clientY <= rect.bottom;

    component.isInsideSection = mouseInside || false;
    const cards = component.$refs.gridRef.querySelectorAll('.card');
    let hoveredCard = null;

    if (!mouseInside) {
        gsap.to(component.spotlightRef, {
            opacity: 0,
            duration: 0.3,
            ease: 'power2.out'
        });
        cards.forEach(card => {
            card.style.setProperty('--glow-intensity', '0');
        });
        return;
    }

    cards.forEach(card => {
        const cardRect = card.getBoundingClientRect();
        if (
            e.clientX >= cardRect.left &&
            e.clientX <= cardRect.right &&
            e.clientY >= cardRect.top &&
            e.clientY <= cardRect.bottom
        ) {
            hoveredCard = card;
        }
    });

    cards.forEach(card => {
        if (card === hoveredCard) {
            card.style.setProperty('--glow-intensity', '1');
            const rect = card.getBoundingClientRect();
            const relativeX = ((e.clientX - rect.left) / rect.width) * 100;
            const relativeY = ((e.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--glow-x', `${relativeX}%`);
            card.style.setProperty('--glow-y', `${relativeY}%`);
            card.style.setProperty('--glow-radius', `${component.spotlightRadius}px`);
        } else {
            card.style.setProperty('--glow-intensity', '0');
        }
    });

    gsap.to(component.spotlightRef, {
        left: e.clientX,
        top: e.clientY,
        duration: 0.1,
        ease: 'power2.out',
        opacity: 0.8 // Global spotlight always visible when inside section
    });
}

export function handleMouseLeave(component) {
    component.isInsideSection = false;
    component.$refs.gridRef?.querySelectorAll('.card').forEach(card => {
        card.style.setProperty('--glow-intensity', '0');
    });
    if (component.spotlightRef) {
        gsap.to(component.spotlightRef, {
            opacity: 0,
            duration: 0.3,
            ease: 'power2.out'
        });
    }
}

export function createParticleElement(x, y, color) {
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
}

export function clearAllParticles(cardComponent) {
    cardComponent.timeoutsRef.forEach(clearTimeout);
    cardComponent.timeoutsRef = [];
    cardComponent.magnetismAnimationRef?.kill();

    cardComponent.particlesRef.forEach(particle => {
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
    cardComponent.particlesRef = [];
}

export function animateParticles(cardComponent) {
    if (!cardComponent.cardRef) return;

    if (!cardComponent.particlesInitialized) {
        const { width, height } = cardComponent.cardRef.getBoundingClientRect();
        cardComponent.memoizedParticles = Array.from({ length: cardComponent.particleCount }, () =>
            createParticleElement(Math.random() * width, Math.random() * height, cardComponent.glowColor)
        );
        cardComponent.particlesInitialized = true;
    }

    cardComponent.memoizedParticles.forEach((particle, index) => {
        const timeoutId = setTimeout(() => {
            if (!cardComponent.cardRef) return;

            const clone = particle.cloneNode(true);
            cardComponent.cardRef.appendChild(clone);
            cardComponent.particlesRef.push(clone);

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

        cardComponent.timeoutsRef.push(timeoutId);
    });
}
