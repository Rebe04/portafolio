<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Livewire\Component;

class BlogHome extends Component
{
    public function render()
    {
        $posts = Post::where('status', 2)->take(3)->get();
        return view('livewire.blog-home', compact('posts'));
    }
}
