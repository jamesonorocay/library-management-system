<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') &middot; @endif Library System</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/library.css') }}">
</head>

<body>
    <header class="site-header">
        <div class="container bar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">&#128214;</span> Library System
            </a>

            <nav class="main-nav" aria-label="Main">
                @auth
                    <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
                @endauth
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Books</a>
                @auth
                    <a href="{{ route('loans.mine') }}" @class(['active' => request()->routeIs('loans.mine')])>My Loans</a>
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('loans.index') }}" @class(['active' => request()->routeIs('loans.index')])>All Loans</a>
                        <a href="{{ route('categories.index') }}" @class(['active' => request()->routeIs('categories.*')])>Categories</a>
                    @endif
                @endauth
            </nav>

            <div class="user-box">
                @auth
                    <span>{{ auth()->user()->name }}</span>
                    <span class="role-pill">{{ auth()->user()->roleLabel() }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="link-btn">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-ghost">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-gold">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container page">
        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif
        @if (session('error'))
            <x-alert type="error">{{ session('error') }}</x-alert>
        @endif

        @yield('content')
    </main>

    <footer class="container site-footer">
        Library System &middot; Built with Laravel
    </footer>
</body>

</html>
