<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>

<section>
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

    <!-- Mobile header -->
    <flux:header class="border-b bg-zinc-50 dark:bg-zinc-900 border-zinc-200 dark:border-zinc-700 px-2! md:px-4!">
        <flux:sidebar.toggle class="lg:hidden " icon="bars-2" inset="left" />

        <a href="{{ route('home') }}" class="h-10 mx-2" wire:navigate>
            <x-partials.brand />
        </a>

        <flux:navbar class="hidden ml-4 -mb-px lg:flex">
            <flux:navbar.item href="{{ route('home') }}">
                {{ __('web.header.nav.home') }}
            </flux:navbar.item>

        </flux:navbar>

        <flux:spacer />

        <div class="flex items-center gap-2">
            @include('components.partials.language-switcher')

            @auth
                <flux:dropdown position="bottom" align="end">
                    <flux:profile :initials="auth()->user()->initials()" :avatar="auth()->user()->getFilamentAvatarUrl()"
                        icon-trailing="chevron-down" />

                    <flux:menu>
                        <flux:menu.radio.group>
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
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.item href="{{ route('dashboard') }}" icon="layout-dashboard" wire:navigate>
                            {{ __('app.dash') }}
                        </flux:menu.item>

                        {{-- <flux:menu.item href="{{ route('dashboard.settings') }}" icon="cog" wire:navigate>
                            {{ __('web.app.fields.settings') }}
                        </flux:menu.item> --}}

                        <flux:menu.separator />

                        {{-- <livewire:partials.logout /> --}}
                    </flux:menu>
                </flux:dropdown>
            @else
                <flux:button class="hidden! md:flex!" href="{{ route('login') }}" variant="outline" wire:navigate>
                    {{ __('auth.login') }}
                </flux:button>
            @endauth
        </div>
    </flux:header>
</section>
