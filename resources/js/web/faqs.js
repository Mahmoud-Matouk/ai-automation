/* global Alpine */
document.addEventListener('alpine:init', () => {
    Alpine.data('faqs', () => ({
        activeTab: 'web-dev',
        hoveredTab: null,
        activeFaq: null,
        indicator: { x: 0, y: 0, width: 0, height: 0 },
        targetIndicator: { x: 0, y: 0, width: 0, height: 0 },
        animationFrameId: null,

        init() {
            this.$watch('activeTab', () => {
                this.updateTargetIndicator();
                setTimeout(() => this.updateContainerHeight(), 300); // Delay to match transition
            });
            this.$watch('hoveredTab', () => this.updateTargetIndicator());
            this.$watch('activeFaq', () => {
                setTimeout(() => this.updateContainerHeight(), 300); // Delay to match transition
            });

            this.$nextTick(() => {
                this.updateTargetIndicator(true); // Initial update without animation
                this.updateContainerHeight();
                this.startAnimation();
            });

            window.addEventListener('resize', () => {
                this.updateTargetIndicator(true);
                this.updateContainerHeight();
            });
        },

        updateTargetIndicator(immediate = false) {
            const tab = this.hoveredTab || this.activeTab;
            const tabElement = this.$refs[`tab_${tab}`];
            const containerElement = this.$refs.tabsContainer;

            if (tabElement && containerElement) {
                const tabRect = tabElement.getBoundingClientRect();
                const containerRect = containerElement.getBoundingClientRect();

                this.targetIndicator = {
                    x: tabRect.left - containerRect.left,
                    y: tabRect.top - containerRect.top,
                    width: tabRect.width,
                    height: tabRect.height,
                };

                if (immediate) {
                    this.indicator = { ...this.targetIndicator };
                }
            }
        },

        updateContainerHeight() {
            const contentElement = this.$refs[`content_${this.activeTab}`];
            if (contentElement) {
                this.$refs.contentContainer.style.height = `${contentElement.offsetHeight}px`;
            }
        },

        startAnimation() {
            const animate = () => {
                const { x, y, width, height } = this.indicator;
                const { x: targetX, y: targetY, width: targetWidth, height: targetHeight } = this.targetIndicator;

                const dx = targetX - x;
                const dy = targetY - y;
                const dWidth = targetWidth - width;
                const dHeight = targetHeight - height;

                if (Math.abs(dx) < 0.1 && Math.abs(dy) < 0.1 && Math.abs(dWidth) < 0.1 && Math.abs(dHeight) < 0.1) {
                    this.indicator = { ...this.targetIndicator };
                } else {
                    this.indicator.x += dx * 0.5;
                    this.indicator.y += dy * 0.5;
                    this.indicator.width += dWidth * 0.5;
                    this.indicator.height += dHeight * 0.5;
                }

                this.$refs.indicator.style.left = `${this.indicator.x}px`;
                this.$refs.indicator.style.top = `${this.indicator.y}px`;
                this.$refs.indicator.style.width = `${this.indicator.width}px`;
                this.$refs.indicator.style.height = `${this.indicator.height}px`;

                this.animationFrameId = requestAnimationFrame(animate);
            };

            if (this.animationFrameId) {
                cancelAnimationFrame(this.animationFrameId);
            }
            this.animationFrameId = requestAnimationFrame(animate);
        },

        destroy() {
            if (this.animationFrameId) {
                cancelAnimationFrame(this.animationFrameId);
            }
            window.removeEventListener('resize', () => {
                this.updateTargetIndicator(true);
                this.updateContainerHeight();
            });
        }
    }));
});
