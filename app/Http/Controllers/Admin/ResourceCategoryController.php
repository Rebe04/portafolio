<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResourceCategory;
use Illuminate\Http\Request;

class ResourceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $resourceCategories = ResourceCategory::all();
        return view('admin.resource-categories.index', compact('resourceCategories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.resource-categories.create');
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
            'slug' => 'required|unique:resource_categories',
        ]);

        ResourceCategory::create($request->all());

        return redirect()->route('admin.resource-categories.index')->with('info', 'Categoría Creada con éxito');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(ResourceCategory $resourceCategory)
    {
        return view('admin.resource-categories.show', compact('resourceCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ResourceCategory $resourceCategory)
    {
        return view('admin.resource-categories.edit', compact('resourceCategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ResourceCategory $resourceCategory)
    {
        $request->validate([
            'name' => 'required',
            'slug' => "required|unique:resource_categories,slug,$resourceCategory->id",
        ]);

        $resourceCategory->update($request->all());

        return redirect()->route('admin.resource-categories.index')->with('info', 'Categoría actualizada con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ResourceCategory $resourceCategory)
    {
        $resourceCategory->delete();
        return redirect()->route('admin.resource-categories.index')->with('info', 'Categoría eliminada con éxito');
    }
}
