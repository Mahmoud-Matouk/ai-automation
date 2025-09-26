document.addEventListener('livewire:init', function () {
    const pulseCards = document.querySelectorAll('.pulse-card');

    pulseCards.forEach(card => {
        // Prevent adding the effect multiple times
        if (card.dataset.pulseEffectApplied) {
            return;
        }
        card.dataset.pulseEffectApplied = 'true';

        const movingBorder = document.createElement('div');
        movingBorder.className = 'absolute inset-0 overflow-hidden rounded-[inherit] pulse-card-moving-border';

        const conicGradient = document.createElement('div');
        conicGradient.className = 'absolute inset-[-200%] opacity-0 transition-opacity duration-300 group-hover:opacity-100 pulse-card-conic-gradient';

        movingBorder.appendChild(conicGradient);
        card.appendChild(movingBorder);

        card.addEventListener('mouseenter', () => {
            const color = getComputedStyle(card).getPropertyValue('--card-color').trim();
            conicGradient.style.background = `conic-gradient(from 0deg at 50% 50%, transparent 0deg, transparent 340deg, ${color} 360deg)`;
        });
    });

});
