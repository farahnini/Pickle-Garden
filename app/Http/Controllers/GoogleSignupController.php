<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * "Continue with Google" for member sign-up. Google only confirms the name and email;
 * the person still completes the form, and staff still approve the membership.
 * It never signs anyone in to the admin.
 */
class GoogleSignupController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        abort_unless(config('services.google.client_id'), 404);

        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => route('google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(config('services.google.client_id'), 404);

        $failed = redirect()->route('join')->withErrors(['google' => 'Google sign-up did not complete. Please try again or fill in the form.']);
        $state = $request->session()->pull('google_state');

        if (! $state || ! hash_equals($state, (string) $request->query('state')) || ! $request->filled('code')) {
            return $failed;
        }

        $token = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'code' => $request->query('code'),
            'grant_type' => 'authorization_code',
            'redirect_uri' => route('google.callback'),
        ]);

        if ($token->failed()) {
            return $failed;
        }

        $profile = Http::withToken((string) $token->json('access_token'))->get('https://openidconnect.googleapis.com/v1/userinfo');

        if ($profile->failed() || ! $profile->json('email') || ! $profile->json('email_verified')) {
            return $failed;
        }

        $request->session()->put('google_signup', [
            'name' => (string) $profile->json('name'),
            'email' => (string) $profile->json('email'),
        ]);

        return redirect()->route('join');
    }
}
