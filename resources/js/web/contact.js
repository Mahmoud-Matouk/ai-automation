// ! This logic for the particles animation

function hexToRgb(hex) {
    hex = hex.replace("#", "");
    const hexInt = parseInt(hex, 16);
    const red = (hexInt >> 16) & 255;
    const green = (hexInt >> 8) & 255;
    const blue = hexInt & 255;
    return [red, green, blue];
}

function remapValue(value, start1, end1, start2, end2) {
    const remapped =
        ((value - start1) * (end2 - start2)) / (end1 - start1) + start2;
    return remapped > 0 ? remapped : 0;
}

class Circle {
    constructor(x, y, size, alpha, targetAlpha, dx, dy, magnetism) {
        this.x = x;
        this.y = y;
        this.translateX = 0;
        this.translateY = 0;
        this.size = size;
        this.alpha = alpha;
        this.targetAlpha = targetAlpha;
        this.dx = dx;
        this.dy = dy;
        this.magnetism = magnetism;
    }
}

export function initParticlesAnimation(
    canvasElement,
    containerElement,
    options,
) {
    const {
        quantity = 30,
        staticity = 50,
        ease = 50,
        color = "#ffffff",
        vx = 0,
        vy = 0,
    } = options;

    const context = canvasElement.getContext("2d");
    let circles = [];
    let canvasSize = { w: 0, h: 0 };
    const dpr = window.devicePixelRatio || 1;

    let animationFrameId;

    const resizeCanvas = () => {
        circles.length = 0;
        canvasSize.w = containerElement.offsetWidth;
        canvasSize.h = containerElement.offsetHeight;
        canvasElement.width = canvasSize.w * dpr;
        canvasElement.height = canvasSize.h * dpr;
        canvasElement.style.width = `${canvasSize.w}px`;
        canvasElement.style.height = `${canvasSize.h}px`;
        context.scale(dpr, dpr);
    };

    const circleParams = () => {
        const x = Math.floor(Math.random() * canvasSize.w);
        const y = Math.floor(Math.random() * canvasSize.h);
        const size = Math.floor(Math.random() * 2) + 1;
        const alpha = 0;
        const targetAlpha = parseFloat((Math.random() * 0.3 + 0.1).toFixed(1));
        const dx = (Math.random() - 0.5) * 0.2;
        const dy = (Math.random() - 0.5) * 0.2;
        const magnetism = 0.1 + Math.random() * 4;
        return new Circle(x, y, size, alpha, targetAlpha, dx, dy, magnetism);
    };

    const rgb = hexToRgb(color);

    const drawCircle = (circle, update = false) => {
        const { x, y, translateX, translateY, size, alpha } = circle;
        context.translate(translateX, translateY);
        context.beginPath();
        context.arc(x, y, size, 0, 2 * Math.PI);
        context.fillStyle = `rgba(${rgb.join(", ")}, ${alpha})`;
        context.fill();
        context.setTransform(dpr, 0, 0, dpr, 0, 0);

        if (!update) {
            circles.push(circle);
        }
    };

    const clearContext = () => {
        context.clearRect(0, 0, canvasSize.w, canvasSize.h);
    };

    const drawParticles = () => {
        clearContext();
        const particleCount = quantity;
        for (let i = 0; i < particleCount; i++) {
            const circle = circleParams();
            drawCircle(circle);
        }
    };

    const animate = () => {
        clearContext();
        circles.forEach((circle, i) => {
            const edge = [
                circle.x + circle.translateX - circle.size,
                canvasSize.w - circle.x - circle.translateX - circle.size,
                circle.y + circle.translateY - circle.size,
                canvasSize.h - circle.y - circle.translateY - circle.size,
            ];
            const closestEdge = edge.reduce((a, b) => Math.min(a, b));
            const remapClosestEdge = parseFloat(
                remapValue(closestEdge, 0, 20, 0, 1).toFixed(2),
            );
            if (remapClosestEdge > 1) {
                circle.alpha += 0.02;
                if (circle.alpha > circle.targetAlpha) {
                    circle.alpha = circle.targetAlpha;
                }
            } else {
                circle.alpha = circle.targetAlpha * remapClosestEdge;
            }
            circle.x += circle.dx + vx;
            circle.y += circle.dy + vy;

            // Mouse interaction
            const rect = canvasElement.getBoundingClientRect();
            const mouseXRelativeToCanvas = options.getMouseX() - rect.left;
            const mouseYRelativeToCanvas = options.getMouseY() - rect.top;

            const x = mouseXRelativeToCanvas - canvasSize.w / 2;
            const y = mouseYRelativeToCanvas - canvasSize.h / 2;
            const inside =
                x < canvasSize.w / 2 &&
                x > -canvasSize.w / 2 &&
                y < canvasSize.h / 2 &&
                y > -canvasSize.h / 2;

            if (inside) {
                circle.translateX +=
                    (x / (staticity / circle.magnetism) - circle.translateX) /
                    ease;
                circle.translateY +=
                    (y / (staticity / circle.magnetism) - circle.translateY) /
                    ease;
            }

            if (
                circle.x < -circle.size ||
                circle.x > canvasSize.w + circle.size ||
                circle.y < -circle.size ||
                circle.y > canvasSize.h + circle.size
            ) {
                circles.splice(i, 1);
                const newCircle = circleParams();
                drawCircle(newCircle);
            } else {
                drawCircle(
                    {
                        ...circle,
                        x: circle.x,
                        y: circle.y,
                        translateX: circle.translateX,
                        translateY: circle.translateY,
                        alpha: circle.alpha,
                    },
                    true,
                );
            }
        });
        animationFrameId = window.requestAnimationFrame(animate);
    };

    const init = () => {
        resizeCanvas();
        drawParticles();
        animate();
    };

    window.addEventListener("resize", resizeCanvas);

    return {
        init,
        destroy() {
            window.removeEventListener("resize", resizeCanvas);
            window.cancelAnimationFrame(animationFrameId);
        },
    };
}
