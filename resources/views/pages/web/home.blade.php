<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.web')]
class extends Component {
    //
}; ?>

<div class="bg-gray overflow-hidden">
    <livewire:web.intro />
    <div id="about"></div>
    <livewire:web.services />
    <livewire:web.testimonials />
    <div id="pricing"></div>
    <div id="faqs"></div>
</div>
