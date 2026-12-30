@extends('layouts.app')
@section('title', 'Change password')
@section('content')
    <x-page-head icon="lock" title="Change password">You are signed in as {{ auth()->user()->email }}.</x-page-head>

    <form method="post" action="{{ route('admin.password') }}">
        @csrf @method('PUT')
        <input type="email" name="username" value="{{ auth()->user()->email }}" autocomplete="username" hidden>
        <label>Current password
            <input type="password" name="current_password" autocomplete="current-password" required>
        </label>
        <div class="fieldgrid">
            <label>New password (at least 10 characters)
                <input type="password" name="password" autocomplete="new-password" minlength="10" maxlength="72" required>
            </label>
            <label>New password again
                <input type="password" name="password_confirmation" autocomplete="new-password" minlength="10" maxlength="72" required>
            </label>
        </div>
        <p class="muted">Changing it signs you out on every other phone and computer.</p>
        <button>Change password</button>
    </form>
@endsection
