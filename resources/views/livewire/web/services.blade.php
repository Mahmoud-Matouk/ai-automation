<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section class="relative w-full my-12 md:my-[120px] overflow-hidden" id="services-2">
    <div class="container relative inset-0  z-10">
        <div id="particles3-js" class="absolute top-0 left-1/2 -translate-x-1/2 z-0 w-1/2 h-[90%] my-auto">
        </div>
        {{-- <img class="absolute inset-0 w-full h-full object-cover" loading="lazy"
            src="{{ asset('app/web/home/who/back.png') }}" alt="background image"> --}}

        <div class="relative w-full h-full flex flex-col justify-center items-center z-10 pt-[55px] pb-[127px]">
            <h3
                class="cap-style flex  gap-2 py-2 px-3 md:px-4  z-10   rounded-[200px]  w-fit h-[44px] font-medium text-xs md:text-sm leading-[150%] text-center  justify-center items-center text-[#DCDCDC]">
                <span>{{ __('front.home.service.cap') }}</span>

            </h3>
            <div class=" flex flex-col items-center gap-y-4" data-aos="fade-down">
                <h3
                    class="text-2xl md:text-[56px] md:leading-[120%] text-center lg:w-9/12 xl:w-11/12  font-extrabold text-[#DCDCDC]">
                    <span
                        class="bg-[linear-gradient(to_right,white_40%,#869af3_55%,#deb264_85%)] bg-clip-text text-transparent">
                        {{ __('front.home.service.head') }}
                    </span>
                </h3>
                <h3
                    class="text-base md:text-xl md:leading-[150%] lg:w-7/12 xl:w-8/12  text-center font-medium text-[#DCDCDC]">
                    {{ __('front.home.service.cap2') }}
                </h3>

            </div>
        </div>
    </div>


    <div class="container grid grid-cols-2 lg:grid-cols-6 gap-8 -mt-[100px] relative z-10">
        <!-- Web Design Card -->
        <div class="service-card Web-card group col-span-2 lg:col-span-3 relative w-full h-[419px]  rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/s1back.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Web Design</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Modern and responsive web design that
                    delivers your desired user experience</p>

                <div
                    class="absolute bottom-[85px] left-1/2 -translate-x-1/2 flex flex-col justify-center items-center gap-2">
                    <div class="relative box1 w-[246px] h-[164px] rounded-2xl">
                        <svg viewBox="0 0 246 164" preserveAspectRatio="none" class="box-border">
                            <path
                                d="M16,0 h214 a16,16 0 0 1 16,16 v132 a16,16 0 0 1 -16,16 h-214 a16,16 0 0 1 -16,-16 v-132 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                        <div class="relative w-full h-full flex items-center justify-center">
                            <!-- Top section -->
                            <div class="absolute top-0 w-full flex items-center justify-center section">
                                <img src="{{ asset('app/web/home/services/s1s1.svg') }}" alt="web design top">
                            </div>

                            <!-- Middle section -->
                            <div class="absolute top-1/2 -translate-y-1/2 w-full flex items-center justify-around">
                                <div class="section">
                                    <img src="{{ asset('app/web/home/services/s1s2l.svg') }}" alt="web design middle">
                                </div>
                                <div class="section">
                                    <img src="{{ asset('app/web/home/services/s1s2r.svg') }}" alt="web design middle">
                                </div>
                            </div>

                            <!-- Bottom section -->
                            <div class="absolute bottom-1 w-[80%] mx-auto flex items-center justify-center section">
                                <img src="{{ asset('app/web/home/services/s1s3.svg') }}" alt="web design bottom">
                            </div>
                        </div>
                    </div>
                    <div class="absolute -z-10 box2 w-[214px] h-[142px] -bottom-[21px] rounded-2xl">
                        <svg viewBox="0 0 214 142" preserveAspectRatio="none" class="box-border">
                            <path
                                d="M16,0 h182 a16,16 0 0 1 16,16 v110 a16,16 0 0 1 -16,16 h-182 a16,16 0 0 1 -16,-16 v-110 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                    </div>
                    <div class="absolute -z-20 box3 w-[180px] h-[119px] -bottom-[43px] rounded-2xl">
                        <svg viewBox="0 0 180 119" preserveAspectRatio="none" class="box-border">
                            <path
                                d="M16,0 h148 a16,16 0 0 1 16,16 v87 a16,16 0 0 1 -16,16 h-148 a16,16 0 0 1 -16,-16 v-87 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Digital Marketing Card -->
        <div class="service-card Digital-card group col-span-2 lg:col-span-3 relative w-full h-[419px]  rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/back2.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Digital Marketing</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Targeted and managed advertising
                    campaigns for maximum ROI.</p>

                <div
                    class="absolute w-[80%] mx-auto left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/4 flex justify-between items-center">
                    <!-- Connecting lines SVG -->
                    <svg class="connecting-lines" viewBox="0 0 800 400" preserveAspectRatio="none">
                        <!-- Left side connections -->
                        <g class="connection-group">
                            <!-- Top connection -->
                            <path class="main-line"
                                d="M225,200 L180,200 Q180,200 180,60 L180,60 Q180,50 170,50 L100,50" />
                            <circle cx="225" cy="200" r="5" />
                            {{--
                            <circle cx="100" cy="50" r="5" /> --}}
                        </g>
                        <g class="connection-group">
                            <!-- Bottom connection -->
                            <path class="main-line"
                                d="M225,200 L180,200 Q180,200 180,210 L180,340 Q180,350 170,350 L100,350" />
                            <circle cx="225" cy="200" r="5" />
                            {{--
                            <circle cx="100" cy="350" r="5" /> --}}
                        </g>

                        <!-- Right side connections -->
                        <g class="connection-group">
                            <!-- Top connection -->
                            <path class="main-line"
                                d="M575,200 L615,200 Q615,200 615,60 L615,60 Q615,50 625,50 L700,50" />
                            <circle cx="575" cy="200" r="5" />
                            {{--
                            <circle cx="700" cy="50" r="5" /> --}}
                        </g>

                        <g class="connection-group">
                            <!-- Bottom connection -->
                            <path class="main-line"
                                d="M575,200 L615,200 Q615,200 615,210 L615,340 Q615,350 625,350 L700,350" />
                            <circle cx="575" cy="200" r="5" />
                            {{--
                            <circle cx="700" cy="350" r="5" /> --}}
                        </g>
                    </svg>

                    <div class="flex flex-col justify-center items-center gap-4">
                        @for ($i = 1; $i <= 3; $i++)
                            <div class="flex justify-center items-center w-[65px] h-[65px] rounded-full icon-card">
                                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="icon-border">
                                    <path d="M50,1 A49,49 0 1,0 50,99 A49,49 0 1,0 50,1" pathLength="100" />
                                </svg>
                                <img src="{{ asset('app/web/home/services/s2icon' . $i . '.svg') }}"
                                    alt="Digital Marketing left">
                            </div>
                        @endfor
                    </div>
                    <div class="flex justify-center items-center w-[220px] h-[220px] rounded-full main-icon-card">
                        <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="icon-border">
                            <path d="M50,1 A49,49 0 1,0 50,99 A49,49 0 1,0 50,1" pathLength="100" />
                        </svg>
                        <img src="{{ asset('app/web/home/services/s2icon4.svg') }}" alt="Digital Marketing center">
                    </div>
                    <div class="flex flex-col justify-center items-center gap-4">
                        @for ($i = 5; $i <= 7; $i++)
                            <div class="flex justify-center items-center w-[65px] h-[65px] rounded-full icon-card">
                                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="icon-border">
                                    <path d="M50,1 A49,49 0 1,0 50,99 A49,49 0 1,0 50,1" pathLength="100" />
                                </svg>
                                <img src="{{ asset('app/web/home/services/s2icon' . $i . '.svg') }}"
                                    alt="Digital Marketing right">
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

        </div>

        <!-- Social Media Management -->
        <div class="service-card Social-card group col-span-2 relative w-full h-[419px] rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/back3.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Social media management</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Create engaging and interactive content
                    that continually engages your audience.</p>
                <div
                    class="mt-[33px] flex flex-wrap items-center justify-center gap-x-1 md:gap-x-2 lg:gap-x-[6px]">
                    <div class="flex flex-col items-center justify-center gap-y-4">
                        <div class="relative p-2">
                            <img class="absolute z-0 top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 rotating-circle"
                                src="{{ asset('app/web/home/services/circles.svg') }}"
                                alt="rotating circles image">
                            <div
                                class="relative z-10 p-[10px] flex items-center justify-center rounded-full social-icon">
                                <img src="{{ asset('app/web/home/services/tiktok.svg') }}"
                                    alt="social media icon">
                            </div>
                        </div>


                        <div class="relative p-2">
                            <img class="absolute z-0 top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 rotating-circle"
                                src="{{ asset('app/web/home/services/circles.svg') }}"
                                alt="rotating circles image">

                            <div
                                class="relative z-10 p-[10px] flex items-center justify-center rounded-full social-icon">
                                <img src="{{ asset('app/web/home/services/whatsapp.svg') }}"
                                    alt="social media icon">
                            </div>
                        </div>
                    </div>

                    <div class="relative main-image-card mt-[6px] self-center">
                        <svg viewBox="0 0 120 217" preserveAspectRatio="none" class="image-border">
                            <path
                                d="M16,3 h88 a13,13 0 0 1 13,13 v185 a13,13 0 0 1 -13,13 h-88 a13,13 0 0 1 -13,-13 v-185 a13,13 0 0 1 13,-13"
                                pathLength="100" />
                        </svg>
                        <img class="w-full h-full object-cover rounded-2xl"
                            src="{{ asset('app/web/home/services/s3image2.png') }}" alt="social media image">
                        <img class="send-button absolute bottom-1 left-1/2 -translate-x-1/2"
                            src="{{ asset('app/web/home/services/send.svg') }}" alt="send button">
                    </div>


                    <div class="flex flex-col items-center justify-center gap-y-4">
                        <div class="relative p-2">
                            <img class="absolute z-0 top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 rotating-circle"
                                src="{{ asset('app/web/home/services/circles.svg') }}"
                                alt="rotating circles image">
                            <div
                                class="relative z-10 p-[10px] flex items-center justify-center rounded-full social-icon">
                                <img src="{{ asset('app/web/home/services/instagram.svg') }}"
                                    alt="social media icon">
                            </div>
                        </div>


                        <div class="relative p-2">
                            <img class="absolute z-0 top-1/2 -translate-y-1/2 left-1/2 -translate-x-1/2 rotating-circle"
                                src="{{ asset('app/web/home/services/circles.svg') }}"
                                alt="rotating circles image">
                            <div
                                class="relative z-10 p-[10px] flex items-center justify-center rounded-full social-icon">
                                <img src="{{ asset('app/web/home/services/facebook.svg') }}"
                                    alt="social media icon">
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- SEO Card -->
        <div class="service-card SEO-card group col-span-2 relative w-full h-[419px] rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/back4.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">SEO</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">We make your website more visible to
                    search engines like Google</p>

                <div class="mt-[45px] flex flex-col justify-center items-center gap-[14px]">
                    <div class="SEO-box1 w-[212px] h-[54px] rounded-2xl">
                        <svg viewBox="0 0 212 54" preserveAspectRatio="none">
                            <path
                                d="M16,0 h180 a16,16 0 0 1 16,16 v22 a16,16 0 0 1 -16,16 h-180 a16,16 0 0 1 -16,-16 v-22 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                    </div>
                    <div class="SEO-box2 w-[242px] h-[62px] flex items-center justify-between rounded-2xl px-[14px]">
                        <p class="text-[#51415E] text-sm md:text-base font-medium">
                            <span class="typing-text">SEO...</span>
                        </p>
                        <img src="{{ asset('app/web/home/services/seo.svg') }}" alt="seo icon">
                        <svg viewBox="0 0 242 62" preserveAspectRatio="none">
                            <path
                                d="M16,0 h210 a16,16 0 0 1 16,16 v30 a16,16 0 0 1 -16,16 h-210 a16,16 0 0 1 -16,-16 v-30 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                    </div>
                    <div class="SEO-box3 w-[212px] h-[54px] rounded-2xl">
                        <svg viewBox="0 0 212 54" preserveAspectRatio="none">
                            <path
                                d="M16,0 h180 a16,16 0 0 1 16,16 v22 a16,16 0 0 1 -16,16 h-180 a16,16 0 0 1 -16,-16 v-22 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        <!-- Identity Design Card -->
        <div class="service-card Identity-card group col-span-2 relative w-full h-[419px] rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/back5.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Identity Design</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Creating memorable brand identities that
                    resonate with your target audience</p>

                <div class="mt-[45px] flex flex-col justify-center items-center gap-[14px]">
                    <div
                        class="flex justify-center items-center w-[175px] h-[211px] rounded-2xl main-icon-card px-[14px] py-[10px]  identity-main-bg">
                        <svg viewBox="0 0 175 211" preserveAspectRatio="none" class="icon-border">
                            <path
                                d="M16,0 h143 a16,16 0 0 1 16,16 v179 a16,16 0 0 1 -16,16 h-143 a16,16 0 0 1 -16,-16 v-179 a16,16 0 0 1 16,-16"
                                pathLength="100" />
                        </svg>
                        <div class="flex flex-col justify-between h-full px-[14px]">
                            <div class="flex w-full   items-center gap-1">
                                <div class="identity-icon-bg flex justify-center items-center">
                                    <img class="w-[16px] h-[24px] object-cover"
                                        src="{{ asset('app/web/home/services/infinity.svg') }}" alt="Brand Elements">
                                </div>
                                <img src="{{ asset('app/web/home/services/plus.svg') }}" alt="Brand Elements">
                                <div class="identity-icon-bg flex justify-center items-center">
                                    <img class="w-[16px] h-[24px] object-cover"
                                        src="{{ asset('app/web/home/services/unity.svg') }}" alt="Brand Elements">
                                </div>
                                <img src="{{ asset('app/web/home/services/plus.svg') }}" alt="Brand Elements">
                                <div class="identity-icon-bg flex justify-center items-center">
                                    <img class="w-[16px] h-[24px] object-cover"
                                        src="{{ asset('app/web/home/services/logoicon.svg') }}" alt="Brand Elements">
                                </div>
                            </div>

                            <img class="brand-logo" src="{{ asset('app/web/home/services/brandLogo.svg') }}"
                                alt="Brand Elements">

                            <img class="typography-icon" src="{{ asset('app/web/home/services/typo.svg') }}"
                                alt="typography icon">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Video Production Card -->
        <div class="service-card Video-card group col-span-2 lg:col-span-3 relative w-full h-[419px] rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/back6.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6 h-full overflow-hidden">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Video Production</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Professional video production services
                    for your brand's storytelling needs</p>

                <div class="mt-[65px] relative w-full h-full">
                    <div class="relative bottom-1 left-1/2 -translate-x-1/2 w-[182px] h-[129px] video-frame">
                        <svg viewBox="0 0 182 129" preserveAspectRatio="none" class="frame-border">
                            <path
                                d="M24,0 h134 a24,24 0 0 1 24,24 v81 a24,24 0 0 1 -24,24 h-134 a24,24 0 0 1 -24,-24 v-81 a24,24 0 0 1 24,-24"
                                pathLength="100" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center play-button">
                            <img src="{{ asset('app/web/home/services/play.svg') }}" alt="Play Button">
                        </div>
                        <img class="video-quality absolute top-3 right-3"
                            src="{{ asset('app/web/home/services/video-quality.svg') }}" alt="video quality">
                        <img class="video-LR absolute top-[14px] left-3"
                            src="{{ asset('app/web/home/services/video-LR.svg') }}" alt="video LR">
                        <img class="video-time absolute bottom-2 left-1/2 -translate-x-1/2"
                            src="{{ asset('app/web/home/services/video-time.svg') }}" alt="video time">
                    </div>
                    <div class="absolute left-1/2 -translate-x-1/2 mt-4 w-[250px]">
                        <div class="video-recording-card relative">
                            <img class="seeker absolute top-1/2 -translate-y-1/2 left-0 "
                                src="{{ asset('app/web/home/services/seeker.svg') }}" alt="seeker">
                            <div class="pulses-container relative">
                                <div class="pulses-overlay">
                                </div>
                                <img class="pulses w-full" src="{{ asset('app/web/home/services/pulses.svg') }}"
                                    alt="pulses">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Business Development Card -->
        <div class="service-card Business-card group col-span-2 lg:col-span-3 relative w-full h-[419px] rounded-3xl">
            <div class="relative h-full w-full">
                <img loading="lazy" class="w-full h-full object-cover rounded-3xl"
                    src="{{ asset('app/web/home/services/back7.png') }}" alt="background image">
            </div>
            <div class="card-content absolute inset-0 p-6">
                <h3 class="text-[#DCDCDC] text-lg md:text-2xl font-bold mb-4">Business Development</h3>
                <p class="text-[#DCDCDC] text-sm md:text-base font-medium">Strategic planning and growth solutions
                    for your business success</p>
                <div
                    class="absolute bottom-[29px] left-1/2 -translate-x-1/2 business-box1 w-[246px] h-[239px] rounded-2xl">
                    <svg viewBox="0 0 246 239" preserveAspectRatio="none" class="box-border">
                        <path
                            d="M16,0 h214 a16,16 0 0 1 16,16 v207 a16,16 0 0 1 -16,16 h-214 a16,16 0 0 1 -16,-16 v-207 a16,16 0 0 1 16,-16"
                            pathLength="100" />
                    </svg>
                    <div class="relative w-full h-full flex flex-col gap-3 items-center justify-start">
                        <!-- Top section -->
                        <div class="w-full flex items-center justify-center section">
                            <img src="{{ asset('app/web/home/services/s1s1.svg') }}" alt="web design top">
                        </div>
                        <!-- Middle section -->
                        <div class="w-full flex items-center justify-around">
                            <div class="section">
                                <img src="{{ asset('app/web/home/services/s1s2l.svg') }}" alt="web design middle">
                            </div>
                            <div class="section">
                                <img src="{{ asset('app/web/home/services/s1s2r.svg') }}" alt="web design middle">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="absolute bottom-[55px] container">
                <div class="md:hidden icons-swiper overflow-hidden">
                    <div class="swiper-wrapper">
                        @for ($i = 1; $i <= 5; $i++)
                            <div class="swiper-slide icon-card">
                                <img class=" {{ $i == 3 ? 'w-full h-full object-cover rounded-lg' : '' }}"
                                    src="{{ asset('app/web/home/services/b' . $i . '.svg') }}"
                                    alt="business design icons">
                            </div>
                        @endfor
                    </div>
                </div>
                <div class="hidden md:grid md:grid-cols-5 md:gap-5">
                    @for ($i = 1; $i <= 5; $i++)
                        <div class="icon-card">
                            <img class=" {{ $i == 3 ? 'w-full h-full object-cover rounded-lg' : '' }}"
                                src="{{ asset('app/web/home/services/b' . $i . '.svg') }}"
                                alt="business design icons">
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>


</section>
