<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    {{-- No defer: the theme must be set before the page is drawn, or a dark page flashes white. --}}
    <script src="{{ asset('js/theme.js') }}"></script>
</head>
<body>
    <header class="site-header">
        <div class="container container-wide">
            <a class="site-title" href="{{ route('home') }}">{{ config('app.name') }}</a>
            <nav class="site-nav" aria-label="Main">
                <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('posts.index') }}" @if (request()->routeIs('posts.*', 'search')) aria-current="page" @endif>Blog</a>
                <a href="{{ route('projects.index') }}" @if (request()->routeIs('projects.*')) aria-current="page" @endif>Projects</a>
                <a href="{{ route('about') }}" @if (request()->routeIs('about')) aria-current="page" @endif>About</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-link" type="submit">Log out</button>
                    </form>
                @endauth
                {{-- Hidden until theme.js runs: without JavaScript the button could do nothing. --}}
                <button class="theme-toggle" type="button" data-theme-toggle hidden>Dark theme</button>
            </nav>
        </div>
    </header>

    <main>
        {{-- A page picks its width: container-wide, container-narrow, or the default. --}}
        <div class="container @yield('container')">
            @if (session('status'))
                <div class="flash" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container container-wide">
            <span>{{ config('app.name') }}, built while learning Laravel.</span>
            <span class="footer-links">
                @if (config('journal.author.github_url'))
                    <a href="{{ config('journal.author.github_url') }}" rel="noopener">GitHub</a>
                @endif
                @if (config('journal.author.email'))
                    <a href="mailto:{{ config('journal.author.email') }}">{{ config('journal.author.email') }}</a>
                @endif
            </span>
        </div>
    </footer>
</body>
</html>
