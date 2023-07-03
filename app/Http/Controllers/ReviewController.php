<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'comment' => 'required',
        ]);

        Review::create([
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
            'post_id' => $post->id,
        ]);

        return redirect()->back()->with('info', 'Gracias por tu review');
    }
}
