@extends('layouts.app')
@section('title', 'Google Authenticator')
@section('content')
    <x-page-head icon="lock" title="Google Authenticator">A code from your phone is asked after the password.</x-page-head>

    @if (session('recovery'))
        <div class="warn">
            <p><strong>Write these recovery codes down now.</strong> They are shown only once. Each works one time if your phone is lost.</p>
            <p style="font-family: monospace; font-size: 1.1rem; word-spacing: 12px">{{ implode(' ', session('recovery')) }}</p>
        </div>
    @endif

    @if ($enabled)
        <form method="post" action="{{ route('admin.security') }}" class="turn-off">
            @csrf @method('DELETE')
            <p><strong>Status: ON.</strong> Recovery codes left: {{ $left }}</p>
            <label>Your password <input type="password" name="my_password" autocomplete="current-password" required></label>
            <label>Code from the app <input name="code" autocomplete="one-time-code" maxlength="20" required></label>
            <button>Turn off</button>
        </form>
    @else
        <form method="post" action="{{ route('admin.security') }}" class="setup">
            @csrf
            <p><strong>Status: OFF.</strong></p>
            <ol>
                <li>Install Google Authenticator on your phone.</li>
                <li>In the app press + and scan this QR code.</li>
                <li>Type your password and the code the app shows.</li>
            </ol>
            <div style="max-width: 220px">{!! $svg !!}</div>
            <p class="muted">Cannot scan? Enter this key in the app:<br><code style="overflow-wrap: anywhere">{{ $secret }}</code></p>
            <label>Your password <input type="password" name="my_password" autocomplete="current-password" required></label>
            <label>6 digit code <input name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="20" required></label>
            <button>Turn on</button>
        </form>
    @endif
@endsection
