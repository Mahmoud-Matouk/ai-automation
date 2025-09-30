import Swiper from "swiper/bundle";
import "swiper/swiper-bundle.css";
import AOS from "aos";
import "aos/dist/aos.css";
import "particles.js/particles";
import { gsap } from "gsap";

import "./web/intro.js";
import "./web/about.js";
import "./web/pricing.js";
import "./web/faqs.js";
import * as magicBento from "./web/services.js";
import { initParticlesAnimation } from "./web/contact.js";

// const particlesJS = window.particlesJS;

// particlesJS.load('particles-js', './web/particles.json', function() {
//     console.log('callback - particles.js config loaded');
// });

// ..
AOS.init();
window.Swiper = Swiper;
window.magicBento = magicBento;
window.gsap = gsap;
window.initParticlesAnimation = initParticlesAnimation;

const projectsSwiper = new Swiper(".projects-swiper", {
    loop: true,
    slidesPerView: 3,
    spaceBetween: 30,
    centeredSlides: true,
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
    },
    autoplay: {
        delay: 2000,
        disableOnInteraction: false,
    },
    breakpoints: {
        // when window width is >= 320px
        320: {
            slidesPerView: 1,
            spaceBetween: 10,
        },
        // when window width is >= 768px
        768: {
            slidesPerView: 2,
            spaceBetween: 20,
        },
        // when window width is >= 1024px
        1024: {
            slidesPerView: 2,
            spaceBetween: 30,
        },
    },
});
