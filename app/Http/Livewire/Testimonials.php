<?php

namespace App\Http\Livewire;

use App\Models\Testimonial;
use Livewire\Component;

class Testimonials extends Component
{
    public function render()
    {
        $testimonials = Testimonial::all();
        return view('livewire.testimonials', compact('testimonials'));
    }
}
