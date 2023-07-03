<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        return view('posts.index');
    }

    public function show(Post $post)
    {
        $related = Post::where('post_category_id', $post->post_category_id)
            ->where('status', 2)
            ->where('id', '!=', $post->id)
            ->latest('id')
            ->take(5)
            ->get();

        $postCategories = PostCategory::all();

        return view('posts.show', compact('post', 'related', 'postCategories'));
    }
}
