<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.web')] class extends Component {

}; ?>

<div class="bg-gray overflow-hidden">
    <livewire:web.intro />
    <livewire:web.services-2 />
    <livewire:web.services />
    <livewire:web.benefits />
    <livewire:web.testimonials />
    <livewire:web.pricing />
    <livewire:web.faq />
</div>
