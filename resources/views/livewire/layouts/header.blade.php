<?php

use Livewire\Volt\Component;

new class extends Component {
    public $links = ['home', 'services', 'benefits', 'pricing', 'faqs', 'about', 'contact'];
}; ?>

<section>
    {{-- Mobile Sidebar --}}
    <flux:sidebar sticky stashable
        class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />
        <div class="flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="h-10" wire:navigate>
                <x-partials.brand />
            </a>
        </div>
        <flux:navlist variant="outline" class="overflow-y-auto">
            <flux:navbar.item href="{{ route('home') }}">
                {{ __('web.header.nav.home') }}
            </flux:navbar.item>
        </flux:navlist>
        <flux:spacer />
        <div class="flex flex-col gap-2 px-2">
            @auth
                <flux:button href="{{ route('dashboard') }}" variant="outline" wire:navigate class="w-full">
                    {{ __('web.app.dashboard') }}
                </flux:button>
            @else
                <flux:button href="{{ route('login') }}" variant="outline" wire:navigate class="w-full">
                    {{ __('web.auth.login') }}
                </flux:button>
            @endauth
        </div>
    </flux:sidebar>

    {{-- Header Outer Container --}}
    <header x-data="{ scrolled: false }" x-on:scroll.window="scrolled = (window.scrollY > 50)"
        class="fixed top-4 left-0 z-50 w-full px-4 transition-all duration-500 ease-in-out">

        {{-- Inner Visible Header with Border --}}
        <div class="mx-auto flex h-16 items-center justify-between w-full rounded-2xl border border-white/10 bg-white/5 px-4 lg:px-6 shadow-2xl shadow-black/20 backdrop-blur-xl transition-all duration-500 ease-in-out"
             :class="scrolled ? 'max-w-6xl' : 'max-w-7xl'">

            <div class="flex items-center">
                <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
                <a href="{{ route('home') }}" class="h-10 mx-2" wire:navigate>
                    <x-partials.brand />
                </a>
            </div>

            <flux:navbar class="hidden flex-1 -mb-px lg:flex justify-center items-center h-full">
                @foreach ($links as $nav)
                    <flux:navbar.item class="nav-item relative px-3 py-2 text-zinc-300 hover:text-white transition-colors duration-300">
                        @if ($nav === 'services' || $nav === 'benefits' || $nav === 'pricing' || $nav === 'faqs')
                            <a href="#{{ $nav }}" x-on:click.prevent="document.getElementById('{{ $nav }}').scrollIntoView({ behavior: 'smooth' })">
                                {{ __("web.links.$nav") }}
                            </a>
                        @elseif ($nav === 'home')
                             <a href="{{ route('home') }}" wire:navigate>
                                {{ __("web.links.$nav") }}
                            </a>
                        @else
                            {{ __("web.links.$nav") }}
                        @endif
                    </flux:navbar.item>
                @endforeach
            </flux:navbar>

            <flux:spacer class="lg:hidden" />

            <div class="flex items-center gap-2">
                @auth
                    <flux:dropdown position="bottom" align="end">
                        <flux:profile :initials="auth()->user()->initials()" :avatar="auth()->user()->getFilamentAvatarUrl()"
                            icon-trailing="chevron-down" />
                        <flux:menu>
                            <div class="p-0 text-sm font-normal max-w-72">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <flux:avatar :src="auth()->user()->getFilamentAvatarUrl()"
                                        :fallback="auth()->user()->initials()" alt="{{ auth()->user()->name }}" />
                                    <div class="grid flex-1 text-sm leading-tight text-start">
                                        <flux:heading as="h6" size="xs" class="font-semibold truncate">
                                            {{ auth()->user()->name }}
                                        </flux:heading>
                                        <flux:text class="text-xs truncate">
                                            {{ auth()->user()->email ?? auth()->user()->phone }}
                                        </flux:text>
                                    </div>
                                </div>
                            </div>
                            <flux:menu.separator />
                            <flux:menu.item href="{{ route('dashboard') }}" icon="layout-dashboard" wire:navigate>
                                {{ __('app.dash') }}
                            </flux:menu.item>
                            <flux:menu.separator />
                        </flux:menu>
                    </flux:dropdown>
                @else
                    <x-ui.call-action />
                @endauth
            </div>
        </div>
    </header>
</section>
