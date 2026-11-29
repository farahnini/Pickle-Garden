<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ask us a question · Pickle Garden</title>
    <link rel="icon" href="{{ asset('assets/logo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: "Outfit", sans-serif; background: #f4efe3; color: #14201a; line-height: 1.6; }
        .join { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; }
        .join-photo { background: #0b1f14 url('{{ asset('assets/web/gallery/garden/garden-73.jpg') }}') center 30% / cover no-repeat; }
        .join-form { padding: 40px 24px 64px; width: 100%; max-width: 560px; margin: 0 auto; }
        .logo { width: 84px; height: 84px; border-radius: 50%; display: block; margin-bottom: 18px; }
        h1 { font-family: "Fraunces", serif; font-size: 2.2rem; line-height: 1.15; margin-bottom: 8px; }
        p.lede { color: #55604f; margin-bottom: 24px; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 6px; }
        input[type="text"], input[type="email"], input[type="tel"], select, textarea { width: 100%; min-height: 48px; padding: 10px 14px; border: 0; border-radius: 10px; background: #fff; font: inherit; }
        input[readonly] { background: #e9e1cf; }
        input:focus-visible, select:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid #c49a45; outline-offset: 2px; }
        .times { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .times label, .consent { display: flex; align-items: center; gap: 10px; font-weight: 400; background: #fff; border-radius: 10px; padding: 12px; margin: 0; }
        .consent { margin-bottom: 18px; align-items: flex-start; }
        .captcha-image { margin-bottom: 8px; }
        .captcha-new { display: inline-block; margin-top: 8px; font-size: .85rem; }
        .btn { display: flex; align-items: center; justify-content: center; width: 100%; min-height: 50px; border: 0; border-radius: 10px; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; }
        .btn-primary { background: #0b1f14; color: #fff; }
        .btn-whatsapp { background: #d8b26a; color: #07140d; }
        .or { font-weight: 600; margin: 22px 0 14px; }
        .btn-google { background: #fff; color: #14201a; margin-bottom: 20px; }
        .msg { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; }
        .success { background: #dcead9; }
        .error { background: #f6dcd7; }
        .back { display: inline-block; margin-top: 24px; }
        @media (max-width: 820px) { .join { grid-template-columns: 1fr; } .join-photo { height: 220px; } .times { grid-template-columns: 1fr; } }
        textarea { min-height: 130px; resize: vertical; }
    </style>
</head>
<body>
<main class="join">
    <div class="join-photo" role="img" aria-label="Friends at the Pickle Garden café"></div>
    <div class="join-form">
        <img class="logo" src="{{ asset('assets/logo.jpg') }}" alt="Pickle Garden">
        <h1>Ask us a question</h1>

        @if (session('success'))
            <div class="msg success" role="status">{{ session('success') }}</div>
        @else
            @if ($whatsappUrl)
                <p class="lede">Choose WhatsApp, or send it here and we will reply by email.</p>
                <a class="btn btn-whatsapp" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Ask on WhatsApp</a>
                <p class="or">Or by email</p>
            @else
                <p class="lede">Send it here and we will reply by email.</p>
            @endif

            @if ($errors->any())
                <div class="msg error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Your name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone / WhatsApp (optional)</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel">
                </div>
                <div class="form-group">
                    <label for="question">Your question</label>
                    <textarea id="question" name="question" maxlength="2000" required>{{ old('question') }}</textarea>
                </div>
                <label class="consent">
                    <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
                    <span>I agree that Pickle Garden may use these details to reply to me (PDPA).</span>
                </label>
                @include('partials.captcha')
                <button type="submit" class="btn btn-primary">Send by email</button>
            </form>
        @endif

        <a class="back" href="{{ url('/') }}">Back to the website</a>
    </div>
</main>
</body>
</html>
