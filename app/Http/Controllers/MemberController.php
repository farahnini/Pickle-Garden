<?php

namespace App\Http\Controllers;

use App\Mail\NewRegistration;
use App\Models\Member;
use App\Rules\Captcha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class MemberController extends Controller
{
    /** @var list<string> */
    public const PLAY_TIMES = ['Weekday morning', 'Weekday afternoon', 'Weekday evening', 'Weekend morning', 'Weekend afternoon', 'Weekend evening'];

    public function show(): View
    {
        return view('members.register', [
            'google' => session('google_signup'),
            'playTimes' => self::PLAY_TIMES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // A Google sign-up keeps the email Google verified, whatever the form sends.
        if ($google = $request->session()->get('google_signup')) {
            $request->merge(['email' => $google['email']]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:members,email',
            'phone' => 'required|string|max:50',
            'skill_level' => 'required|in:beginner,intermediate,advanced',
            'preferred_times' => 'required|array|min:1',
            'preferred_times.*' => 'in:'.implode(',', self::PLAY_TIMES),
            'consent' => 'accepted',
            'captcha' => ['required', new Captcha],
        ], [
            'email.unique' => 'This email is already registered. Message us on WhatsApp if you need help.',
            'consent.accepted' => 'Please agree to the venue policy and the privacy notice.',
        ]);

        $member = Member::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'skill_level' => $data['skill_level'],
            'preferred_times' => $data['preferred_times'],
            'status' => 'pending',
            'consent_waiver' => true,
            'consent_pdpa' => true,
        ]);
        $member->update(['member_no' => 'PG-'.now()->format('Y').'-'.str_pad((string) $member->id, 4, '0', STR_PAD_LEFT)]);

        $request->session()->forget('google_signup');

        try {
            Mail::to(config('mail.notify_to'))->send(new NewRegistration($member));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->route('join')->with('success', 'Thank you, '.$member->name.'. Your member number is '.$member->member_no.'. Our team will confirm your membership.');
    }
}
