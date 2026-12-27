<!DOCTYPE html>
<html lang="az" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kitabxana') · Hər kitab yeni bir dünya açır</title>
    <link rel="preload" href="{{ asset('fonts/cormorant-garamond-latin-600-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (!t) { t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
</head>
<body class="@yield('bodyclass')">
    <div class="topbar">
        <span>Hər kitab yeni bir dünya açır.</span>
        <span class="topbar-tools">
            <button type="button" id="music-btn" class="tool" aria-pressed="false" title="Vals pianino musiqisi">♪ Musiqi</button>
            <button type="button" id="theme-btn" class="tool" title="Qaranlıq / işıqlı rejim">☾ Qaranlıq rejim</button>
        </span>
    </div>

    <header class="nav">
        <a href="{{ route('home') }}" class="brand">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 5c3-1 6-1 8 1 2-2 5-2 8-1v13c-3-1-6-1-8 1-2-2-5-2-8-1z"/><path d="M12 6v13"/></svg>
            Kitabxana
        </a>
        <button class="burger" type="button" id="burger" aria-label="Menyu">☰</button>
        <nav id="menu">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Ana səhifə</a>
            <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.index', 'books.show') ? 'on' : '' }}">Kitablar</a>
            <a href="{{ route('books.random') }}">Təsadüfi kitab</a>
            @auth
                <a href="{{ route('favorites') }}" class="{{ request()->routeIs('favorites') ? 'on' : '' }}">Sevimlilər</a>
                <a href="{{ route('library') }}" class="{{ request()->routeIs('library') ? 'on' : '' }}">Kitabxanam</a>
                <a href="{{ route('challenge') }}" class="{{ request()->routeIs('challenge') ? 'on' : '' }}">Hədəf</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.index') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">Admin</a>
                @endif
            @endauth
        </nav>
        <div class="nav-user">
            <form action="{{ route('books.index') }}" method="get" class="mini-search" role="search">
                <input type="search" name="q" placeholder="Kitab, müəllif, janr" value="{{ request('q') }}" aria-label="Axtarış">
            </form>
            @auth
                <form action="{{ route('logout') }}" method="post">@csrf
                    <button class="btn btn-ghost" type="submit">Çıx ({{ \Illuminate\Support\Str::limit(auth()->user()->name, 12) }})</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Daxil ol</a>
            @endauth
        </div>
    </header>

    <main>
        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="footer">
        <div>
            <strong>Kitabxana</strong>
            <p>Hər kitab yeni bir dünya açır.</p>
        </div>
        <div class="footer-links">
            <a href="{{ route('books.index') }}">Bütün kitablar</a>
            <a href="{{ route('books.random') }}">Təsadüfi kitab</a>
            <a href="{{ route('login') }}">Daxil ol</a>
        </div>
    </footer>

    @if(file_exists(public_path('audio/waltz.mp3')))
        <audio id="waltz-file" src="{{ asset('audio/waltz.mp3') }}" loop preload="none"></audio>
    @endif
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
