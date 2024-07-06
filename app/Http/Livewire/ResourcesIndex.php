<?php

namespace App\Http\Livewire;

use App\Models\Resource;
use Livewire\Component;
use Livewire\WithPagination;

class ResourcesIndex extends Component
{
    use WithPagination;

    public function render()
    {
        $resources = Resource::paginate(9);
        return view('livewire.resources-index', compact('resources'));
    }
}
