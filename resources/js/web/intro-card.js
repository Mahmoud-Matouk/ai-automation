document.addEventListener('DOMContentLoaded', () => {
    const figure = document.querySelector('.tilted-card-figure');
    const inner = document.querySelector('.tilted-card-inner');

    if (!figure || !inner) return;

    const rotateAmplitude = 14;
    const scaleOnHover = 1.05;
    const transitionDuration = 400; // Corresponds to CSS transition duration
    let isHovering = false;

    function handleMouseEnter() {
        isHovering = true;
        const computedStyle = window.getComputedStyle(inner);
        const currentTransform = computedStyle.transform;

        inner.style.transform = currentTransform;
        inner.classList.remove('animate-float');
    }

    function handleMouse(e) {
        if (!isHovering) return;

        const rect = figure.getBoundingClientRect();
        const offsetX = e.clientX - rect.left - rect.width / 2;
        const offsetY = e.clientY - rect.top - rect.height / 2;

        const rotationX = (offsetY / (rect.height / 2)) * -rotateAmplitude;
        const rotationY = (offsetX / (rect.width / 2)) * rotateAmplitude;

        inner.style.transform = `scale(${scaleOnHover}) rotateX(${rotationX}deg) rotateY(${rotationY}deg)`;
    }

    function handleMouseLeave() {
        isHovering = false;
        inner.style.transform = `rotateY(-7deg) translateY(0px)`;

        setTimeout(() => {
            if (!isHovering) {
                inner.style.transform = '';
                inner.classList.add('animate-float');
            }
        }, transitionDuration);
    }

    figure.addEventListener('mouseenter', handleMouseEnter);
    figure.addEventListener('mousemove', handleMouse);
    figure.addEventListener('mouseleave', handleMouseLeave);
});
