<?php

use Livewire\Volt\Component;

new class extends Component
{
    public function logout()
    {
        auth()->logout();

        $this->dispatch('logged-out');

        $this->redirectRoute(name: 'web', navigate: false);
    }
} ?>

<flux:menu.item as="button" wire:click="logout" icon="arrow-right-start-on-rectangle" class="w-full">
    {{ __('auth.logout') }}
</flux:menu.item>

