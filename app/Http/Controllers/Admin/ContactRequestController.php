<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactRequest;
use Illuminate\Http\Request;

class ContactRequestController extends Controller
{

    public function index()
    {
        $contactRequests = ContactRequest::all();

        return view('admin.contact-requests.index', compact('contactRequests'));
    }


    public function show(ContactRequest $contactRequest)
    {
        return view('admin.contact-requests.show', compact('contactRequest'));
    }

    public function destroy(ContactRequest $contactRequest)
    {
        $contactRequest->delete();
        return redirect()->route('admin.contact-requests.index')->with('info', 'Solicitud de contacto eliminada con éxito');
    }
}
