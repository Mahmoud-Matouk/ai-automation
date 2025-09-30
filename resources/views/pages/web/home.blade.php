<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.web')]
class extends Component {
    //
}; ?>

<div class="bg-gray overflow-hidden">
    <livewire:web.intro />
    <livewire:web.about />
    {{-- <livewire:web.services /> --}}
    {{-- <livewire:web.projects /> --}}
    <livewire:web.projects-2 />
    <livewire:web.testimonials />
    <livewire:web.pricing />
    <livewire:web.faqs />
    <livewire:web.contact />
</div>
