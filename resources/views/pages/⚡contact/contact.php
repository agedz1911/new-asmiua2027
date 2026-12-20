<?php

use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Contact;

new #[Title('Contact - 19th ASPS')]
class extends Component
{
    public function render()
    {
        $contacts = Contact::with('ContactDetails')->get();
        return view('pages.⚡contact.contact', compact('contacts'));
    }
};
