document.addEventListener('livewire:init', function () {
    const pulseCards = document.querySelectorAll('.pulse-card');

    pulseCards.forEach(card => {
        // Prevent adding the effect multiple times
        if (card.dataset.pulseEffectApplied) {
            return;
        }
        card.dataset.pulseEffectApplied = 'true';

        const movingBorder = document.createElement('div');
        movingBorder.className = 'absolute inset-0 overflow-hidden rounded-[inherit]';
        movingBorder.style.mask = 'linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)';
        movingBorder.style.maskComposite = 'exclude';
        movingBorder.style.padding = '2px';

        const conicGradient = document.createElement('div');
        conicGradient.className = 'absolute inset-[-200%] opacity-0 transition-opacity duration-300 group-hover:opacity-100';

        // Default color, will be updated on hover
        let color = 'var(--color-primary-500)';

        conicGradient.style.background = `conic-gradient(from 0deg at 50% 50%, transparent 0deg, transparent 340deg, ${color} 360deg)`;
        conicGradient.style.animation = 'spin 4s linear infinite';

        movingBorder.appendChild(conicGradient);
        card.appendChild(movingBorder);

        card.addEventListener('mouseenter', () => {
            // Use the --card-color from the element's style, or default to primary/secondary
            const cardColorStyle = getComputedStyle(card).getPropertyValue('--card-color').trim();
            if (cardColorStyle) {
                color = cardColorStyle;
            } else {
                // Alternate between primary and secondary colors for cards without a specific color
                color = card.classList.contains('pulse-card-secondary') ? 'var(--color-secondary-500)' : 'var(--color-primary-500)';
            }
            conicGradient.style.background = `conic-gradient(from 0deg at 50% 50%, transparent 0deg, transparent 340deg, ${color} 360deg)`;
        });
    });
});
