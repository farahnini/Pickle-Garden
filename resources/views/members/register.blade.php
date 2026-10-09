@extends('layouts.app')

@section('title', 'Member Registration')

@section('content')
<div class="container">
    <h1>Join Pickle Garden</h1>
    <p>Register as a member and choose your preferred playing times.</p>

    @if (session('success'))
        <div class="msg success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="msg error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>

        <label>Preferred Time to Play (select all that apply)</label>
        <div class="times">
            @foreach (['Weekday Morning', 'Weekday Afternoon', 'Weekday Evening', 'Weekend Morning', 'Weekend Afternoon', 'Weekend Evening'] as $time)
                <label>
                    <input type="checkbox" name="preferred_times[]" value="{{ $time }}" {{ in_array($time, old('preferred_times', [])) ? 'checked' : '' }}>
                    {{ $time }}
                </label>
            @endforeach
        </div>

        <button type="submit">Register</button>
    </form>
    <p style="text-align:center;margin-top:20px;"><a href="{{ route('admin.login') }}" style="color:#94a3b8;">Admin Login</a></p>
</div>
@endsection
