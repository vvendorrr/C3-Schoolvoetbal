<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function toon(): View
    {
        return view('contact');
    }

    public function verzend(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'naam' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'onderwerp' => ['required', 'string', 'max:150'],
            'bericht' => ['required', 'string', 'max:3000'],
        ]);

        Mail::raw("Van: {$data['naam']} <{$data['email']}>\n\n{$data['bericht']}", function ($mail) use ($data) {
            $mail->to(config('toernooi.contact_email'))
                ->replyTo($data['email'], $data['naam'])
                ->subject('Contactformulier: '.$data['onderwerp']);
        });

        return back()->with('status', 'Bedankt voor je bericht! We nemen zo snel mogelijk contact met je op.');
    }
}
