<?php

use Livewire\Volt\Component;

new class extends Component {
    public $product = ['home', 'services', 'projects', 'about'];
    public $services = ['web', 'social', 'seo', 'image-video'];
    public $resources = ['contact', 'privacy', 'terms'];
    public $contacts = ['email', 'phone'];
}; ?>

<!-- Footer -->
<footer class="relative home-footer bg-dark-blue">
    {{-- <img src="{{ asset('app/web/home/footer/bg.jpg') }}" alt="footer background image"
        class="absolute top-0 left-0 object-cover w-full h-full " /> --}}

        <!-- Light Black Layer -->
    <div class="absolute inset-0 overflow-hidden bg-black/50">
    </div>

    <div class="container pt-4 relative">
        <div class="grid gap-5 pt-2 pb-10 mt-2 lg:grid-cols-5  sm:grid-cols-1  lg:gap-14  sm:gap-5">
            {{-- ! Identity --}}
            <div class="lg:col-start-1 lg:col-end-1">
                <div class="contain flex md:flex-col justify-between items-start">
                    <a href="{{ route('home') }}" class="flex items-start justify-start text-white">
                        <x-partials.brand />
                    </a>

                    <h2 class="hidden md:block my-4 lg:my-8 text-base text-white">
                        {{ __('web.footer.caption') }}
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

            {{-- ! Product --}}
            <div class="hidden md:block lg:col-start-2 lg:col-end-2 ">
                <div class="contain">
                    <h2 class="mb-10 text-2xl font-bold text-white">
                        {{ __('web.footer.heads.product') }}
                    </h2>

                    <ul class="data">
                        @foreach ($product as $p)
                            <li class="mb-2">
                                <a {{-- href="{{ route($nav !== 'home' ? 'home.' . $nav : $nav) }}" wire:navigate --}}
                                    class="relative text-sm cursor-pointer nav-link text-white hover:text-primary">
                                    {{ __("web.links.$p") }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- ! Services --}}
            <div class="hidden md:block lg:col-start-3 lg:col-end-3 ">
                <div class="contain">
                    <h2 class="mb-10 text-2xl font-bold text-white">
                        {{ __('web.footer.heads.services') }}
                    </h2>

                    <ul class="data">
                        @foreach ($services as $s)
                            <li class="mb-2">
                                <a {{-- href="{{ route($nav !== 'home' ? 'home.' . $nav : $nav) }}" wire:navigate --}}
                                    class="relative text-sm cursor-pointer nav-link text-white hover:text-primary">
                                    {{ __("web.services.$s.title") }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- ! Resources --}}
            <div class="hidden md:block lg:col-start-4 lg:col-end-4 ">
                <div class="contain">
                    <h2 class="mb-10 text-2xl font-bold text-white">
                        {{ __('web.footer.heads.resources') }}
                    </h2>

                    <ul class="data">
                        @foreach ($resources as $r)
                            <li class="mb-2">
                                <a {{-- href="{{ route($nav !== 'home' ? 'home.' . $nav : $nav) }}" wire:navigate --}}
                                    class="relative text-sm cursor-pointer nav-link text-white hover:text-primary">
                                    {{ __("web.footer.resources.$r") }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- ! Contacts --}}
            <div class="hidden md:block lg:col-start-5 lg:col-end-5 ">
                <div class="contain">
                    <h2 class="mb-10 text-2xl font-bold text-white">
                        {{ __('web.footer.heads.contacts') }}
                    </h2>

                    <ul class="data">
                        @foreach ($contacts as $c)
                            <li class="mb-2">
                                <a href="{{ Config::get("site.contacts.$c") }}"
                                    class="flex items-center gap-2 relative text-sm cursor-pointer nav-link text-white hover:text-primary">
                                    <flux:icon :name="$c === 'email' ? 'mail' : 'phone'" class="size-4 text-white" />
                                    {{ config("site.contacts.$c") }}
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
            {{ __('web.footer.rights') }}
        </p>
    </div>
</footer>
