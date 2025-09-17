<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use Cache;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Log;
use Mail;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact');
    }

    public function sendMail(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $cacheKey = 'email_limit_' . $data['email'];

        if (Cache::has($cacheKey)) {
            return redirect()->back()->with('error', 'Limite de envio atingido. Tente novamente em alguns minutos.');
        }

        try {
            Mail::to(env('MAIL_SECRETARY_ADDRESS'), env('MAIL_SECRETARY_NAME'))->send(new ContactMail($data));

            Cache::put($cacheKey, true, now()->addMinutes(1));

            return redirect()->back()->with('success', 'Email enviado com sucesso!');
        } catch (Exception $e) {
            Log::error("Erro ao enviar e-mail: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erro ao enviar o email. Tente novamente mais tarde.');
        }
    }
}
