<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     public $icons = [
        'fa-regular fa-window-restore',
        'fa-solid fa-code',
        'fa-solid fa-laptop-code',
        'fa-solid fa-database',
        'fa-solid fa-camera-retro',
        'fa-solid fa-tv',
        'fa-solid fa-mobile-screen',
        'fa-solid fa-square-poll-vertical',
        'fa-regular fa-note-sticky',
        'fa-regular fa-images',
        'fa-regular fa-message',
        'fa-solid fa-location-dot',
        'fa-regular fa-file-lines',
        'fa-solid fa-building-circle-check'
     ];

    public function index()
    {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $icons = $this->icons;
        $categories = ServiceCategory::pluck('name', 'id');
        return view('admin.services.create', compact('categories', 'icons'));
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
            'slug' => 'required|unique:services',
            'icon' => 'required',
            'content' => 'required',
            'service_category_id' => 'required',
        ]);

        Service::create($request->all());

        return redirect()->route('admin.services.index')->with('info', 'Servicio creado con éxito');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Service $service)
    {
        return view('admin.services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Service $service)
    {
        $icons = $this->icons;
        $categories = ServiceCategory::pluck('name', 'id');
        return view('admin.services.edit', compact('service', 'icons', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name' => 'required',
            'slug' => "required|unique:services,slug,$service->id",
            'icon' => 'required',
            'content' => 'required',
            'service_category_id' => 'required',
        ]);

        $service->update($request->all());

        return redirect()->route('admin.services.index')->with('info', 'Servicio actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('info', 'Servicio eliminado con éxito');
    }
}
