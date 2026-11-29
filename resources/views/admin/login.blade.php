@extends('admin.layout')

@section('title', 'Admin Login — Pickle Garden')

@section('body')
<div class="login-wrap">
    <div class="login-card">
        <img src="{{ asset('assets/logo.jpg') }}" alt="" style="width: 72px; height: 72px; border-radius: 50%; display: block; margin: 0 auto 14px;">
        <div class="brand" style="font-family: var(--font-display); font-size: 1.6rem; font-weight: 600; margin-bottom: 6px; text-align: center; justify-content: center;">
            Pickle <em style="color: var(--terracotta); font-style: italic; font-weight: 400;">Garden</em>
        </div>
        <p class="tagline" style="color: var(--ink-soft); font-size: 0.85rem; margin-bottom: 32px; text-align: center; font-style: italic; font-family: var(--font-display);">Admin Portal</p>

        <h1 style="text-align: center; font-size: 1.6rem; margin-bottom: 24px;">Sign In</h1>

        @if ($errors->any())
            <div class="msg error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" placeholder="Enter username or email" required autocomplete="username">
            </div>
            <div class="form-group" style="margin-bottom: 28px;">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter password" required autocomplete="current-password">
            </div>
            @include('partials.captcha')
            <button class="btn btn-primary" type="submit" style="width: 100%;">Sign In</button>
        </form>
    </div>
</div>
@endsection
