<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $jobs = Job::all();
        return view('admin.jobs.index', compact('jobs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = ServiceCategory::pluck('name', 'id');
        return view('admin.jobs.create', compact('categories'));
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
            'client_name' => 'required',
            'project_name' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'created' => 'required',
            'budget' => 'required',
            'duration' => 'required',
            'technologies' => 'required',
            'service_category_id' => 'required',
        ]);

        $job = Job::create($request->all());

        return redirect()->route('admin.jobs.images-upload', compact('job'));
    }

    public function imagesUpload(Job $job)
    {
        return view('admin.jobs.images-upload', compact('job'));
    }

    public function files(Job $job, Request $request)
    {

        $request->validate([
            'file' => 'required|image|max:2048'
        ]);

        $url = Storage::put('jobs', $request->file('file'));

        $job->images()->create([
            'url' => $url
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Job $job)
    {
        return view('admin.jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Job $job)
    {
        $categories = ServiceCategory::pluck('name', 'id');
        return view('admin.jobs.edit', compact('job', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Job $job)
    {
        $request->validate([
            'client_name' => 'required',
            'project_name' => 'required',
            'slug' => 'required',
            'description' => 'required',
            'created' => 'required',
            'budget' => 'required',
            'duration' => 'required',
            'technologies' => 'required',
            'service_category_id' => 'required',
        ]);

        $job->update($request->all());

        return redirect()->route('admin.jobs.index')->with('info', 'Trabajo actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Job $job)
    {
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('info', 'Trabajo eliminado con éxito');
    }
}
