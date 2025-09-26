// ! intro card tilt effect
document.addEventListener("livewire:init", () => {
    const figure = document.querySelector(".tilted-card-figure");
    const inner = document.querySelector(".tilted-card-inner");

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
        inner.classList.remove("animate-float");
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
                inner.style.transform = "";
                inner.classList.add("animate-float");
            }
        }, transitionDuration);
    }

    figure.addEventListener("mouseenter", handleMouseEnter);
    figure.addEventListener("mousemove", handleMouse);
    figure.addEventListener("mouseleave", handleMouseLeave);
});

// ! Spotlight on the top left
export const Spotlight = ({
    // Export the function
    gradientFirst = "radial-gradient(68.54% 68.72% at 55.02% 31.46%, var(--color-primary-400, #869af3) 0, rgba(134, 154, 243, 0.01) 50%, rgba(134, 154, 243, 0) 80%)",
    gradientSecond = "radial-gradient(50% 50% at 50% 50%, var(--color-secondary-400, #deb264) 0, rgba(222, 178, 100, 0.01) 80%, transparent 100%)",
    gradientThird = "radial-gradient(50% 50% at 50% 50%, var(--color-primary-400, #869af3) 0, rgba(134, 154, 243, 0.02) 80%, transparent 100%)",
    translateY = -350,
    width = 400,
    height = 1380,
    smallWidth = 120,
    opacity = 0.5,
} = {}) => {
    const createSpotlightElement = (className, style) => {
        const div = document.createElement("div");
        div.className = className;
        Object.assign(div.style, style);
        return div;
    };

    const container = createSpotlightElement(
        "pointer-events-none absolute inset-0 z-10 h-full w-full",
        { opacity: opacity },
    );

    const leftSpotlight = createSpotlightElement(
        "pointer-events-none absolute top-0 left-0 z-0 h-screen w-screen",
        {},
    );

    // Left spotlight elements
    leftSpotlight.append(
        createSpotlightElement(`absolute top-0 left-0`, {
            transform: `translateY(${translateY}px) rotate(-45deg)`,
            background: gradientFirst,
            width: `${width}px`,
            height: `${height}px`,
        }),
        createSpotlightElement(`absolute top-0 left-0 origin-top-left`, {
            transform: "rotate(-45deg) translate(5%, -50%)",
            background: gradientSecond,
            width: `${smallWidth}px`,
            height: `${height}px`,
        }),
        createSpotlightElement(`absolute top-0 left-0 origin-top-left`, {
            transform: "rotate(-45deg) translate(-180%, -70%)",
            background: gradientThird,
            width: `${smallWidth}px`,
            height: `${height}px`,
        }),
    );

    container.append(leftSpotlight);

    return container;
};

document.addEventListener("livewire:init", function () {
    const spotlightContainer = document.getElementById("spotlight-container");
    if (spotlightContainer && typeof Spotlight !== "undefined") {
        spotlightContainer.appendChild(Spotlight());
    } else {
        console.error(
            "Spotlight container not found or Spotlight function not defined.",
        );
    }
});
