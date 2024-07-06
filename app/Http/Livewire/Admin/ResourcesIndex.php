<?php

namespace App\Http\Livewire\Admin;

use App\Models\Resource;
use Livewire\Component;
use Livewire\WithPagination;

class ResourcesIndex extends Component
{
   use WithPagination;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $resources = Resource::where('name', 'LIKE', '%' . $this->search . '%')
            ->latest('id')
            ->paginate(8);

        return view('livewire.admin.resources-index', compact('resources'));
    }
}
