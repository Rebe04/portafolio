<?php

namespace App\Http\Controllers;

use App\Mail\ContactUsMailable;
use App\Models\ContactRequest;
use App\Models\EmailAccount;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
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
        'g-recaptcha-response' => ['required', function ($attribute, $value, Closure $fail) {
            $apiKey = config('services.recaptcha.api_key'); // Tu clave secreta
            $projectId = config('services.recaptcha.project_id'); // Tu ID de proyecto

            // Realizar la solicitud para evaluar el token
            $response = Http::post("https://recaptchaenterprise.googleapis.com/v1/projects/{$projectId}/assessments?key={$apiKey}", [
                'event' => [
                    'token' => $value, // Token generado en el frontend
                    'siteKey' => config('services.recaptcha.site_key'), // Clave del sitio
                    'expectedAction' => 'submit', // Acción esperada
                ],
            ]);
            // Verificar respuesta y puntaje de riesgo
            if ($response->failed() || $response->json('riskAnalysis.score') < 0.5) {
                $fail('No pudimos validar tu solicitud, por favor intenta de nuevo.');
            }
        }],
    ]);

    // Procesamiento del formulario si el reCAPTCHA fue exitoso
    ContactRequest::create($request->only('name', 'email', 'subject', 'message'));
    $correo = new ContactUsMailable($request->all());
        Mail::to('e.benitez@estebanbenitez.com')->send($correo);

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
