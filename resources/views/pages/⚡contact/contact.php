<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Contact;

new #[Title('Contact - ASMIUA 2027 x APSSM')]
class extends Component
{
    public function render()
    {
        $contacts = Contact::with('ContactDetails')->get();
        return view('pages.⚡contact.contact', compact('contacts'));
    }
};
