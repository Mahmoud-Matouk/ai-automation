import Swiper from "swiper/bundle";
import "swiper/swiper-bundle.css";
import AOS from "aos";
import "aos/dist/aos.css";
import "./faq-bundle.js";
import "./pricing-bundle.js";

// ..
AOS.init();
window.Swiper = Swiper;

// ! Scripts for resources/views/livewire/web/intro.blade.php - Glowing Star Animation
if (document.getElementById("intro-particles")) {
    const canvas = document.getElementById("intro-particles");
    const ctx = canvas.getContext("2d");
    let stars = [];
    const numStars = 900; // Number of stars (increased for more stars)

    function resizeCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    class Star {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.radius = Math.random() * 1.5 + 0.5; // Smaller stars
            this.alpha = Math.random();
            this.velocity = {
                x: (Math.random() - 2) * 0.1, // Slower movement
                y: (Math.random() -2) * 0.1,
            };
            this.twinkleSpeed = Math.random() * 0.02 + 0.01; // Slower twinkle
            this.color =
                Math.random() > 0.5
                    ? "rgba(255, 255, 255, "
                    : "rgba(173, 216, 230, "; // White and light blue
        }

        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2, false);
            ctx.fillStyle = this.color + this.alpha + ")";
            ctx.shadowBlur = this.radius * 5; // Glowing effect
            ctx.shadowColor = this.color + this.alpha + ")";
            ctx.fill();
        }

        update() {
            this.x += this.velocity.x;
            this.y += this.velocity.y;

            // Wrap stars around the canvas
            if (this.x < 0) this.x = canvas.width;
            if (this.x > canvas.width) this.x = 0;
            if (this.y < 0) this.y = canvas.height;
            if (this.y > canvas.height) this.y = 0;

            // Twinkling effect
            this.alpha += this.twinkleSpeed * (Math.random() > 0.5 ? 1 : -1);
            if (this.alpha > 1) this.alpha = 1;
            if (this.alpha < 0) this.alpha = 0;
        }
    }

    function createStars() {
        stars = [];
        for (let i = 0; i < numStars; i++) {
            stars.push(new Star());
        }
    }

    function animate() {
        requestAnimationFrame(animate);
        ctx.clearRect(0, 0, canvas.width, canvas.height); // Clear canvas

        stars.forEach((star) => {
            star.update();
            star.draw();
        });
    }

    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();
    createStars();
    animate();
}

const iconSwiper = new Swiper(".icons-swiper", {
    loop: true,
    autoplay: {
        delay: 3000,
        disableOnInteraction: false,
    },
    slidesPerView: 2,
    spaceBetween: 16,
});

// Removed particlesJS initialization for particles3-js
