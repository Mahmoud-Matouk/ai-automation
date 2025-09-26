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


    <div class="container -mt-[100px] relative z-10">
        @livewire('web.magic-bento', [
            'textAutoHide' => true,
            'enableStars' => false,
            'enableSpotlight' => true,
            'enableBorderGlow' => true,
            'enableTilt' => true,
            'enableMagnetism' => true,
            'clickEffect' => false,
            'spotlightRadius' => 300,
            'particleCount' => 12,
            'glowColor' => '132, 0, 255',
        ])
    </div>


</section>
