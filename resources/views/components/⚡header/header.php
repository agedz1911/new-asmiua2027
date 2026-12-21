<?php

use Livewire\Component;

new class extends Component
{
    public function render()
    {
        $setting = \App\Models\WebSetting::with('webDetails')->first();
        return view('components.⚡header.header', [
            'detail' => $setting?->webDetails->first(),
        ]);
    }
};
