/* global Alpine */
import confetti from 'canvas-confetti';

document.addEventListener('alpine:init', () => {
    Alpine.data('pricing', () => ({
        isYearly: false,

        getConfettiColors() {
            const style = getComputedStyle(document.documentElement);
            return [
                style.getPropertyValue('--primary').trim(),
                style.getPropertyValue('--accent').trim(),
                style.getPropertyValue('--secondary').trim(),
                style.getPropertyValue('--muted').trim(),
            ].filter(Boolean);
        },

        toggleBillingCycle() {
            // x-model handles this.isYearly state change
            if (this.isYearly) {
                this.triggerConfetti();
            }
        },

        triggerConfetti() {
            const switchElement = this.$refs.switchRef;
            if (switchElement) {
                const rect = switchElement.getBoundingClientRect();
                const x = rect.left + rect.width / 2;
                const y = rect.top + rect.height / 2;

                confetti({
                    particleCount: 50,
                    spread: 60,
                    origin: {
                        x: x / window.innerWidth,
                        y: y / window.innerHeight,
                    },
                    colors: this.getConfettiColors(),
                    ticks: 200,
                    gravity: 1.2,
                    decay: 0.94,
                    startVelocity: 30,
                    shapes: ['circle'],
                });
            }
        }
    }));

    Alpine.data('animatedNumber', (initialMonthlyPrice, initialYearlyPrice, isYearlyState) => ({
        monthlyPrice: Number(initialMonthlyPrice),
        yearlyPrice: Number(initialYearlyPrice),
        currentValue: 59, // Will be set in init based on passed isYearlyState
        targetValue: 39,

        init() {
            this.currentValue = isYearlyState ? this.yearlyPrice : this.monthlyPrice;
            this.targetValue = this.currentValue;

            this.$watch('isYearlyState', (newValue) => {
                this.targetValue = newValue ? this.yearlyPrice : this.monthlyPrice;
                this.animateNumber(this.targetValue);
            });
        },

        animateNumber(newValue) {
            const duration = 500; // milliseconds
            const start = this.currentValue;
            const end = newValue;
            const range = end - start;
            let startTime = null;

            const animate = (currentTime) => {
                if (!startTime) startTime = currentTime;
                const progress = (currentTime - startTime) / duration;

                if (progress < 1) {
                    this.currentValue = Math.round(start + range * this.easeInOutCubic(progress));
                    requestAnimationFrame(animate);
                } else {
                    this.currentValue = end;
                }
            };

            requestAnimationFrame(animate);
        },

        easeInOutCubic(t) {
            return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        }
    }));
});
