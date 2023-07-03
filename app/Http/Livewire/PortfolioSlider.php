<?php

namespace App\Http\Livewire;

use App\Models\Job;
use Livewire\Component;

class PortfolioSlider extends Component
{
    public function render()
    {
        $jobs = Job::all();
        return view('livewire.portfolio-slider', compact('jobs'));
    }
}
