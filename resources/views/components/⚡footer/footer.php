<?php

use App\Models\WebSetting;
use Livewire\Component;

new class extends Component
{
    public function render()
    {
        $settings = WebSetting::with('webDetails')->first();
        return view('components.⚡footer.footer', [
            'settings' => $settings
        ]);
    }
};