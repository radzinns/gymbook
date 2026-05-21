<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'GymBook') }} — @yield('title', __('messages.home'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="{{ route('classes.index') }}" class="navbar-brand">💪 GymBook</a>

        <ul class="nav-links">
            <li><a href="{{ route('classes.index') }}">{{ __('messages.classes') }}</a></li>

            @auth
                <li><a href="{{ route('bookings.index') }}">{{ __('messages.my_bookings') }}</a></li>

                @if(Auth::user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}">{{ __('messages.admin') }}</a></li>
                @endif

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-link">{{ __('messages.logout') }}</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">{{ __('messages.login') }}</a></li>
                <li><a href="{{ route('register') }}">{{ __('messages.register') }}</a></li>
            @endauth

            <li class="locale-switcher">
                <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                |
                <a href="{{ route('locale.switch', 'lv') }}" class="{{ app()->getLocale() === 'lv' ? 'active' : '' }}">LV</a>
            </li>
        </ul>
    </div>
</nav>

<main class="container main-content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <p>&copy; {{ date('Y') }} GymBook. {{ __('messages.all_rights_reserved') }}</p>
    </div>
</footer>

</body>
</html>