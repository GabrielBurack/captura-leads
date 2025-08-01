<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LeadController extends Controller
{
    public function store(Request $request)
    {

        $dadosValidados = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:leads,email',
            'phone' => 'required|string|max:20',
            'g-recaptcha-response' => 'required',
        ]);

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $body = $response->json();

        if (!$body['success']) {
            return back()->withErrors(['captcha' => 'Falha na verificação do reCAPTCHA.']);
        }

        Lead::create($dadosValidados);

        return redirect()->route('lead.success');
    }

    public function success()
    {
        return view('lead-success');
    }
}
