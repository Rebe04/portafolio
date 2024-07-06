<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.resources.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = ResourceCategory::pluck('name', 'id');
        return view('admin.resources.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required',
            'html_code' => 'required',
            'body' => 'required',
            'resource_category_id' => 'required',
        ]);
        $resource = Resource::create($request->all());

        if ($request->file('file')) {
            $url = Storage::put('resources', $request->file('file'));
            $resource->image()->create([
                'url' => $url
            ]);
        }

        return redirect()->route('admin.resources.index')->with('info', 'Recurso creado con éxito');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Resource $resource)
    {
        return view('admin.resources.show', compact('resource'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Resource $resource)
    {
        $categories = ResourceCategory::pluck('name', 'id');
        return view('admin.resources.edit', compact('resource', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Resource $resource)
    {
        $resource->update($request->all());
        $request->validate([
            'name' => 'required',
            'slug' => "required|unique:resources,slug,$resource->id",
            'html_code' => 'required',
            'body' => 'required',
            'resource_category_id' => 'required',
        ]);
        if ($request->file('file')) {
            $url = Storage::put('resources', $request->file('file'));

            if ($resource->image) {
                Storage::delete($resource->image->url);
                $resource->image->update([
                    'url' => $url
                ]);
            } else {
                $resource->image()->create([
                    'url' => $url
                ]);
            }
        }

        return redirect()->route('admin.resources.index')->with('info', 'Recurso actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Resource $resource)
    {
        $resource->delete();
        return redirect()->route('admin.resources.index')->with('info', 'Recurso Eliminado con éxito');
    }
}
