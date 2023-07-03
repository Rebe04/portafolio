<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{

    public function index()
    {
        $tags = Tag::all();
        return view('admin.tags.index', compact('tags'));
    }


    public function create()
    {
        return view('admin.tags.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:tags',
        ]);

        Tag::create($request->all());

        return redirect()->route('admin.tags.index')->with('info', 'Tag creada con éxito');
    }


    public function show(Tag $tag)
    {
        return view('admin.tags.show', compact('tag'));
    }


    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }


    public function update(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:tags',
        ]);

        $tag->update($request->all());
        return redirect()->route('admin.tags.index')->with('info', 'Tag actualizada con éxito');
    }


    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('info', 'Tag eliminada con éxito');
    }
}
