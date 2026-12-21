<?php

use App\Models\GuidelineAbstract;
use App\Models\WebSetting;
use Illuminate\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

new
    #[Title('50th ASMIUA in conjunction with 21th APSSM')]
    class extends Component
    {
        public function render(): View
        {
            $setting = WebSetting::with('webDetails')->first();

            return view('pages.⚡homepage.homepage', [
                'detail' => $setting?->webDetails->first(),
                'setting' => $setting,
            ]);
        }

        // public GuidelineAbstract $guidelineAbstract;
        // public function mount()
        // {
        //     $this->guidelineAbstract =  GuidelineAbstract::latest()->first();
        // }
    };
