<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a class="site-title" href="{{ route('home') }}">{{ config('app.name') }}</a>
            <nav class="site-nav">
                <a href="{{ route('posts.index') }}">Posts</a>
                <a href="{{ route('projects.index') }}">Projects</a>
                <a href="{{ route('search') }}">Search</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-link" type="submit">Log out</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            @if (session('status'))
                <div class="flash" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">{{ config('app.name') }} — a blog and a portfolio, built while learning Laravel.</div>
    </footer>
</body>
</html>
