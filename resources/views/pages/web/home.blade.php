<?php

use Illuminate\View\View;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.web')] class extends Component {
    public function rendering(View $view): void
    {
        // $view->title(__('app.title'));
    }

}; ?>

<div class="bg-gray overflow-hidden">
    {{-- <livewire:web.home.intro /> --}}
</div>
