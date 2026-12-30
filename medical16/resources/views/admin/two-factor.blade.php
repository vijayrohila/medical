@extends('layouts.app')
@section('title', 'Enter code')
@section('content')
    <form method="post" action="{{ route('two-factor') }}" class="narrow card otp">
        @csrf
        <h1>Enter the code</h1>
        <p class="muted">Open Google Authenticator on your phone and type the 6 digit code.</p>
        <label>Code <input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="20" required autofocus></label>
        <button>Verify</button>
        <p class="muted">Phone not with you? Type one of your recovery codes instead.</p>
        <p><a href="{{ route('login') }}">Back to sign in</a></p>
    </form>
@endsection
