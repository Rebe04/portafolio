<?php

namespace App\Http\Livewire;

use App\Models\Job;
use Livewire\Component;

class Portfolio extends Component
{
    public function render()
    {
        $jobs = Job::all();
        return view('livewire.portfolio', compact('jobs'));
    }
}
