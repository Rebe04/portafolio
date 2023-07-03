<?php

namespace App\Http\Livewire;

use App\Models\Skill;
use Livewire\Component;

class SkillComponent extends Component
{
    public function render()
    {
        $skills = Skill::all();
        return view('livewire.skill-component', compact('skills'));
    }
}
