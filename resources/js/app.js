import Swiper from "swiper/bundle";
import "swiper/swiper-bundle.css";
import AOS from "aos";
import "aos/dist/aos.css";
import "particles.js/particles";
import { gsap } from 'gsap';

import "./web/intro.js";
import "./web/about.js";
import "./web/pricing.js";
import "./web/faqs.js";
import * as magicBento from './web/services.js';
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

// const iconSwiper = new Swiper(".icons-swiper", {
//     loop: true,
//     autoplay: {
//         delay: 3000,
//         disableOnInteraction: false,
//     },
//     slidesPerView: "auto",
//     spaceBetween: 16,
//     centeredSlides: true,
// });
