<?php

namespace App\Http\Controllers;

use App\Models\PostCategory;
use Illuminate\Http\Request;

class PostCategoryController extends Controller
{

    public function show(PostCategory $postCategory)
    {
        return view('post-categories.show', compact('postCategory'));
    }
}
