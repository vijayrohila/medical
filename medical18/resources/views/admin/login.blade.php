@extends('layouts.app')
@section('title', 'Admin sign in')
@section('content')
    <form method="post" action="{{ route('login') }}" class="login">
        @csrf
        <div class="side">
            <x-shop-art/>
            <p lang="hi">अपनी दुकान की जानकारी और stock यहाँ से संभालें।</p>
        </div>
        <div class="fields">
            <h1>Admin sign in</h1>
            <p class="muted">Welcome back.</p>
            <label>Email <input type="email" name="email" maxlength="255" value="{{ old('email') }}" autocomplete="username" required autofocus></label>
            <label>Password <input type="password" name="password" autocomplete="current-password" required></label>
            <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button>Sign in</button>
        </div>
    </form>
@endsection
