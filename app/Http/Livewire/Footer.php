<?php

namespace App\Http\Livewire;

use App\Models\ContactInfo;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        $info = ContactInfo::first();
        return view('livewire.footer', compact('info'));
    }
}
