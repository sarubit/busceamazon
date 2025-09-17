<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReserveSpaceRequest;
use App\Mail\ReserveSpaceMail;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ReserveSpaceController extends Controller
{
    public function index(): View
    {
        return view('reserve-space');
    }


    public function sendMail(ReserveSpaceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['startDate'] = Carbon::createFromFormat('Y-m-d\TH:i', $data['startDate'])->format('d/m/Y H:i');
        $data['endDate'] = Carbon::createFromFormat('Y-m-d\TH:i', $data['endDate'])->format('d/m/Y H:i');

        $cacheKey = 'email_limit_' . $data['email'];

        if (Cache::has($cacheKey)) {
            return redirect()->back()->with('error', 'Limite de envio atingido. Tente novamente em alguns minutos.');
        }

        try {
            Mail::to(env('MAIL_SECRETARY_ADDRESS'), env('MAIL_SECRETARY_NAME'))->send(new ReserveSpaceMail($data));

            Cache::put($cacheKey, true, now()->addMinutes(1));

            return redirect()->back()->with('success', 'Solicitação enviada com sucesso!');
        } catch (Exception $e) {
            Log::error("Erro ao enviar e-mail: " . $e->getMessage());
            return redirect()->back()->with('error', 'Erro ao enviar a solicitação. Tente novamente mais tarde.');
        }
    }
}
