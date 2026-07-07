<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    
    <body>
        <header>
            <div class="navbar">

                <!-- KIRI -->
                <div class="logo">
                    LSP Widyatama
                </div>

                <!-- TENGAH -->
                <ul class="menu">
                    <li><a href="/">Home</a></li>
                    <li><a href="/profil">Profil</a></li>
                    <li><a href="/skema">Skema</a></li>
                    <li><a href="/pendaftaran">Pendaftaran</a></li>
                    <li><a href="/jadwal_uji">Jadwal Uji</a></li>
                </ul>

                <!-- KANAN -->
                <div class="menu-kanan">
                    @auth
                        <span>{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    @else
                            <a href="{{ route('login') }}" class="btn-logout">Login</a>
                    @endauth

                </div>

            </div>
        </header>

    @yield('content')
    </body>
</html>
