<?php

namespace App\Http\Controllers;

use App\Mail\ContactUsMailable;
use App\Models\ContactRequest;
use App\Models\EmailAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'g-recaptcha-response' => 'required|captcha',
        ]);

        ContactRequest::create($request->all());
        $correo = new ContactUsMailable($request->all());
        // Mail::to('e.benitez@estebanbenitez.com')->send($correo);

        return redirect()->route('inicio')->with('info', 'Mensaje Enviado con éxito');
    }

    public function newsLetter(Request $request)
    {
        $request->validate([
            'email_account' => 'required|email'
        ]);

        EmailAccount::create($request->all());

        return redirect()->back()->with('info-news', 'Gracias por suscribirte');
    }
}
