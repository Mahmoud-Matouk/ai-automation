<?php

use Livewire\Volt\Component;
use App\Models\TestLocation;

new class extends Component {
    public $links = ['home'];
}; ?>

<!-- Footer -->
<footer class="relative home-footer bg-zinc-900">
    <img src="{{ asset('assets/app/img/footer/bg3.webp') }}" alt="footer background image"
        class="absolute top-0 left-0 object-cover w-full h-full " />
    <div class="container pt-4 relative">
        <div class="grid gap-5 pt-2 pb-10 mt-2 lg:grid-cols-3  sm:grid-cols-1  lg:gap-14  sm:gap-5">
            <div class="lg:col-start-1 lg:col-end-1">
                <div class="contain flex md:flex-col justify-between items-center">
                    <a href="{{ route('home') }}" class="flex items-center justify-start text-white">
                        <x-partials.brand />
                    </a>

                    <h2 class="hidden md:block my-4 lg:my-8 text-base text-white">
                        {{ __('web.home.footer.description') }}
                    </h2>

                    <div class="flex items-center justify-start gap-3 social">
                        <a href="{{ Config::get('site.social.facebook') }}" target="_blank"
                            class="flex items-center justify-center w-10 h-10 transition  bg-black hover:bg-primary text-white  rounded-full ">
                            <flux:icon.facebook class="size-6 " />
                        </a>
                        <a href="{{ Config::get('site.social.instagram') }}" target="_blank"
                            class="flex items-center justify-center w-10 h-10 transition  bg-black hover:bg-primary text-white  rounded-full ">
                            <flux:icon.instagram class="size-6 " />
                        </a>
                        <a href="{{ Config::get('site.social.x') }}" target="_blank"
                            class="flex items-center justify-center w-10 h-10 transition  bg-black hover:bg-primary text-white  rounded-full ">
                            <flux:icon.twitter class="size-6 " />
                        </a>


                    </div>
                </div>
            </div>

            <div class="hidden md:block lg:col-start-2 lg:col-end-2 ">
                <div class="contain">
                    <h2 class="mb-10 text-2xl font-bold text-white">
                        {{ __('web.home.footer.links') }}
                    </h2>

                    <ul class="data">
                        @foreach ($links as $nav)
                            <li class="mb-2">
                                <a href="{{ route($nav !== 'home' ? 'home.' . $nav : $nav) }}"
                                    class="relative text-sm cursor-pointer nav-link text-white hover:text-primary">
                                    {{ __("web.nav.$nav") }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="py-4 bg-[rgba(0,0,0,0.28)] relative border-t border-gray-600 backdrop-blur-sm">
        <p class="text-center text-sm text-white">
            {{ __('web.home.footer.rights') }}
        </p>
    </div>
</footer>
