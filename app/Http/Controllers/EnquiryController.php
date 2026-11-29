<?php

namespace App\Http\Controllers;

use App\Mail\NewEnquiry;
use App\Models\Location;
use App\Rules\Captcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class EnquiryController extends Controller
{
    public function show(): View
    {
        $number = preg_replace('/\D/', '', (string) Location::where('is_primary', true)->value('whatsapp_number'));

        return view('contact', [
            'whatsappUrl' => $number ? 'https://wa.me/'.$number.'?text='.rawurlencode('Hi Pickle Garden, I have a question.') : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            // No line breaks in names: they end up in the email subject.
            'name' => ['required', 'string', 'max:100', 'not_regex:/[\r\n]/'],
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'question' => 'required|string|max:2000',
            'consent' => 'accepted',
            'captcha' => ['required', new Captcha],
        ], [
            'consent.accepted' => 'Please agree that we may use your details to reply.',
        ]);

        try {
            Mail::to(config('mail.notify_to'))->send(new NewEnquiry([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'question' => $data['question'],
            ]));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->withErrors(['mail' => 'Your question could not be sent. Please message us on WhatsApp instead.']);
        }

        return redirect()->route('contact')->with('success', 'Thank you. Your question has been sent and we will reply by email.');
    }
}
