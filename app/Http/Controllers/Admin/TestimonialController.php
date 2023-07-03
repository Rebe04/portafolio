<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $testimonials = Testimonial::all();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.testimonials.create');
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
            'title' => 'required',
            'content' => 'required',
        ]);

        $testimonial = Testimonial::create($request->all());

        if ($request->file('file')) {
            $url = Storage::put('testimonials', $request->file('file'));
            $testimonial->image()->create([
                'url' => $url
            ]);
        }


        return redirect()->route('admin.testimonials.index')->with('info', 'Testimonio creado con éxito');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Testimonial $testimonial)
    {
        return view('admin.testimonials.show', compact('testimonial'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'client_name' => 'required',
            'title' => 'required',
            'content' => 'required',
        ]);

        $testimonial->update($request->all());

        if ($request->file('file')) {
            $url = Storage::put('testimonials', $request->file('file'));

            if ($testimonial->image) {
                Storage::delete($testimonial->image->url);
                $testimonial->image->update([
                    'url' => $url
                ]);
            } else {
                $testimonial->image()->create([
                    'url' => $url
                ]);
            }
        }


        return redirect()->route('admin.testimonials.index')->with('info', 'Testimonio actualizado con éxito');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        Storage::delete($testimonial->image->url);
        return redirect()->route('admin.testimonials.index')->with('info', 'Testimonio eliminado con éxito');
    }
}
