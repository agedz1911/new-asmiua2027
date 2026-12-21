<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Venue;

new #[Title('Venue - ASMIUA 2027 x APSSM')]
class extends Component
{
    public function render()
    {
        $venue = Venue::with('pictures')->first();
        return view('pages.⚡venue.venue', ['venue' => $venue]);
    }
};
