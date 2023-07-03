<?php

namespace App\Http\Livewire\Admin;

use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class UploadImages extends Component
{
    public $job;

    protected $listeners = ['refreshJob'];

    public function render()
    {
        return view('livewire.admin.upload-images');
    }

    public function deleteImage(Image $image)
    {

        Storage::delete([$image->url]);
        $image->delete();

        $this->job = $this->job->fresh();

    }

    public function refreshJob()
    {
        $this->job = $this->job->fresh();
    }
}
