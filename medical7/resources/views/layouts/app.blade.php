<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4a2c13">
    <title>@yield('title', 'Medical Store')</title>
    <link rel="icon" href="{{ asset('icon.svg') }}?v={{ filemtime(public_path('icon.svg')) }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}?v={{ filemtime(public_path('favicon.ico')) }}" sizes="32x32">
    {{-- Admin screens use app.css tinted by theme.css; the public page has its own design in site.css and movement in motion.css. --}}
    @php($office = request()->is('admin*'))
    @foreach ($office ? ['app', 'theme'] : ['site', 'motion'] as $css)
        <link rel="stylesheet" href="{{ asset("css/$css.css") }}?v={{ filemtime(public_path("css/$css.css")) }}">
    @endforeach
</head>
<body @class(['backoffice' => $office && auth()->check(), 'site' => ! $office])>
    @auth
        <nav class="admin">
            <a href="{{ route('admin.store') }}" @class(['active' => request()->routeIs('admin.store')])>Store details</a>
            <a href="{{ route('admin.stock') }}" @class(['active' => request()->routeIs('admin.stock')])>Stock</a>
            <a href="{{ route('admin.poster') }}" @class(['active' => request()->routeIs('admin.poster')])>QR poster</a>
            <a href="{{ route('admin.password') }}" @class(['active' => request()->routeIs('admin.password')])>Password</a>
            @if (config('pharmacy.two_factor'))
                <a href="{{ route('admin.security') }}" @class(['active' => request()->routeIs('admin.security')])>2-Step Login</a>
            @endif
            <a href="{{ route('home') }}">View public page</a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Log out</button></form>
        </nav>
    @endauth
    @yield('hero')
    <main @class(['wrap' => ! $office])>
        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
    @yield('footer')
    <script src="{{ asset('js/reveal.js') }}?v={{ filemtime(public_path('js/reveal.js')) }}"></script>
    @if (request()->is('admin*'))
        <script src="{{ asset('js/eye.js') }}?v={{ filemtime(public_path('js/eye.js')) }}"></script>
        <script src="{{ asset('js/lib/jquery.min.js') }}?v={{ filemtime(public_path('js/lib/jquery.min.js')) }}"></script>
        <script src="{{ asset('js/lib/jquery.validate.min.js') }}?v={{ filemtime(public_path('js/lib/jquery.validate.min.js')) }}"></script>
        <script src="{{ asset('js/validate.js') }}?v={{ filemtime(public_path('js/validate.js')) }}"></script>
    @endif
</body>
</html>
