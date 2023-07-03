<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class PostCategories extends Component
{
    public $postCategory;
    use WithPagination;

    public function render()
    {
        $posts = Post::where('post_category_id', $this->postCategory->id)->where('status', 2)->paginate(9);
        return view('livewire.post-categories', compact('posts'));
    }
}
