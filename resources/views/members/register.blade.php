<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Pickle Garden</title>
    <link rel="icon" href="{{ asset('assets/logo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Outfit", sans-serif; background: #f4efe3; color: #14201a; line-height: 1.6; }
        .join { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; }
        .join-photo { background: #0b1f14 url('{{ asset('assets/web/gallery/garden/garden-71.jpg') }}') center 30% / cover no-repeat; }
        .join-form { padding: 40px 24px 64px; width: 100%; max-width: 560px; margin: 0 auto; }
        .logo { width: 84px; height: 84px; border-radius: 50%; display: block; margin-bottom: 18px; }
        h1 { font-family: "Fraunces", serif; font-size: 2.2rem; line-height: 1.15; margin-bottom: 8px; }
        p.lede { color: #55604f; margin-bottom: 24px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 6px; }
        input[type="text"], input[type="email"], input[type="tel"], select { width: 100%; min-height: 48px; padding: 10px 14px; border: 0; border-radius: 10px; background: #fff; font: inherit; }
        input[readonly] { background: #e9e1cf; }
        input:focus-visible, select:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid #c49a45; outline-offset: 2px; }
        .times { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .times label, .consent { display: flex; align-items: center; gap: 10px; font-weight: 400; background: #fff; border-radius: 10px; padding: 12px; margin: 0; }
        .consent { margin-bottom: 18px; align-items: flex-start; }
        .captcha-image { margin-bottom: 8px; }
        .captcha-new { display: inline-block; margin-top: 8px; font-size: .85rem; }
        .btn { display: flex; align-items: center; justify-content: center; width: 100%; min-height: 50px; border: 0; border-radius: 10px; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; }
        .btn-primary { background: #0b1f14; color: #fff; }
        .btn-google { background: #fff; color: #14201a; margin-bottom: 20px; }
        .msg { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; }
        .success { background: #dcead9; }
        .error { background: #f6dcd7; }
        .back { display: inline-block; margin-top: 24px; }
        @media (max-width: 820px) { .join { grid-template-columns: 1fr; } .join-photo { height: 220px; } .times { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<main class="join">
    <div class="join-photo" role="img" aria-label="Two friends laughing over drinks at the Pickle Garden café"></div>
    <div class="join-form">
        <img class="logo" src="{{ asset('assets/logo.jpg') }}" alt="Pickle Garden">
        <h1>Join Pickle Garden</h1>

        @if (session('success'))
            <div class="msg success" role="status">{{ session('success') }}</div>
        @else
            <p class="lede">Tell us about you and when you like to play. Our team confirms each membership.</p>

            @if ($errors->any())
                <div class="msg error" role="alert">{{ $errors->first() }}</div>
            @endif

            @if ($google)
                <div class="msg success">Signed in with Google as {{ $google['email'] }}. Just finish the form below.</div>
            @elseif (config('services.google.client_id'))
                <a class="btn btn-google" href="{{ route('google.redirect') }}">Continue with Google</a>
            @endif

            <form action="{{ route('members.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $google['name'] ?? '') }}" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ $google['email'] ?? old('email') }}" autocomplete="email" @readonly($google) required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone / WhatsApp</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                </div>
                <div class="form-group">
                    <label for="skill_level">Skill level</label>
                    <select id="skill_level" name="skill_level">
                        @foreach (['beginner' => 'New to pickleball', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('skill_level') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>When do you like to play?</label>
                    <div class="times">
                        @foreach ($playTimes as $time)
                            <label><input type="checkbox" name="preferred_times[]" value="{{ $time }}" @checked(in_array($time, old('preferred_times', [])))> {{ $time }}</label>
                        @endforeach
                    </div>
                </div>
                <label class="consent">
                    <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
                    <span>I agree to the venue policy and to Pickle Garden keeping my details to manage my membership (PDPA).</span>
                </label>
                @include('partials.captcha')
                <button type="submit" class="btn btn-primary">Send my registration</button>
            </form>
        @endif

        <a class="back" href="{{ url('/') }}">Back to the website</a>
    </div>
</main>
</body>
</html>
